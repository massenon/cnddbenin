<?php

declare(strict_types=1);

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Assainisseur HTML à liste blanche, sans dépendance externe (extensions dom et libxml de PHP).
 *
 * Destiné au HTML produit par l'éditeur Quill (articles, pages statiques, offres d'emploi, newsletter).
 * Supprime scripts, iframes, formulaires, attributs on*, styles en ligne et URLs javascript:/data: dangereuses.
 *
 * Usage Blade : {!! \App\Support\HtmlSanitizer::clean($post->content) !!}
 */
class HtmlSanitizer
{
    /** Balises conservées. Toute autre balise est « dépliée » (son contenu texte est gardé). */
    private const ALLOWED_TAGS = [
        'p', 'br', 'hr', 'div', 'span', 'strong', 'b', 'em', 'i', 'u', 's', 'strike', 'sub', 'sup',
        'ul', 'ol', 'li', 'blockquote', 'pre', 'code',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'a', 'img', 'figure', 'figcaption',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'td', 'th',
    ];

    /** Balises supprimées avec tout leur contenu. */
    private const DROP_WITH_CONTENT = [
        'script', 'style', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet', 'form', 'input',
        'button', 'select', 'textarea', 'option', 'svg', 'math', 'link', 'meta', 'base', 'noscript',
        'template', 'audio', 'video', 'source', 'canvas', 'head', 'title',
    ];

    /** Attributs autorisés par balise (en plus de « class », filtré). */
    private const ALLOWED_ATTRS = [
        'a' => ['href', 'title', 'target'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'td' => ['colspan', 'rowspan'],
        'th' => ['colspan', 'rowspan'],
    ];

    /**
     * Décale les niveaux de titres d'un contenu éditorial pour que le plus haut devienne $topLevel
     * (ex. h3 -> h2 quand le gabarit fournit déjà le h1) : pas de saut de niveau (WCAG 1.3.1 / 2.4.6)
     * quel que soit l'éditeur qui a produit le HTML. À appliquer après clean().
     */
    public static function normalizeHeadings(string $html, int $topLevel = 2): string
    {
        if (! preg_match_all('/<h([1-6])\b/i', $html, $matches)) {
            return $html;
        }

        $shift = $topLevel - min(array_map('intval', $matches[1]));

        if ($shift === 0) {
            return $html;
        }

        return (string) preg_replace_callback(
            '/<(\/?)h([1-6])\b/i',
            fn (array $m) => '<' . $m[1] . 'h' . max(1, min(6, (int) $m[2] + $shift)),
            $html
        );
    }

    /**
     * @param int|null $topHeading si renseigné, décale les titres du contenu pour que le plus haut
     *                             devienne ce niveau (voir normalizeHeadings()).
     */
    public static function clean(?string $html, ?int $topHeading = null): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $previous = libxml_use_internal_errors(true);

        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->loadHTML(
            '<?xml encoding="utf-8" ?><div id="sanitizer-root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementById('sanitizer-root');
        if ($root === null) {
            return e(strip_tags($html));
        }

        self::sanitizeChildren($root);

        $output = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $output .= $doc->saveHTML($child);
        }

        return $topHeading !== null ? self::normalizeHeadings($output, $topHeading) : $output;
    }

    private static function sanitizeChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node->nodeType === XML_COMMENT_NODE || $node->nodeType === XML_PI_NODE || $node->nodeType === XML_CDATA_SECTION_NODE) {
                $parent->removeChild($node);
                continue;
            }

            if (!$node instanceof DOMElement) {
                continue; // nœud texte : conservé tel quel (échappé à la sérialisation)
            }

            $tag = strtolower($node->nodeName);

            if (in_array($tag, self::DROP_WITH_CONTENT, true)) {
                $parent->removeChild($node);
                continue;
            }

            if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                // Balise inconnue : on garde son contenu après l'avoir nettoyé, sans la balise.
                self::sanitizeChildren($node);
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);
                continue;
            }

            self::sanitizeAttributes($node, $tag);
            self::sanitizeChildren($node);
        }
    }

    private static function sanitizeAttributes(DOMElement $el, string $tag): void
    {
        $allowed = self::ALLOWED_ATTRS[$tag] ?? [];

        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->nodeName);
            $value = $attr->nodeValue ?? '';

            if ($name === 'class') {
                $classes = preg_split('/\s+/', trim($value)) ?: [];
                $classes = array_filter($classes, fn ($c) => $c !== '' && preg_match('/^[A-Za-z0-9_-]+$/', $c) === 1);
                if ($classes) {
                    $el->setAttribute('class', implode(' ', $classes));
                } else {
                    $el->removeAttribute($attr->nodeName);
                }
                continue;
            }

            if (!in_array($name, $allowed, true)) {
                $el->removeAttribute($attr->nodeName);
                continue;
            }

            if ($name === 'href' && !self::isSafeUrl($value, false)) {
                $el->removeAttribute($attr->nodeName);
            } elseif ($name === 'src' && !self::isSafeUrl($value, true)) {
                $el->removeAttribute($attr->nodeName);
            } elseif (in_array($name, ['width', 'height', 'colspan', 'rowspan'], true) && preg_match('/^\d{1,4}$/', $value) !== 1) {
                $el->removeAttribute($attr->nodeName);
            } elseif ($name === 'target' && $value !== '_blank') {
                $el->removeAttribute($attr->nodeName);
            }
        }

        if ($tag === 'a') {
            if ($el->hasAttribute('target')) {
                $el->setAttribute('rel', 'noopener noreferrer nofollow');
            } elseif ($el->hasAttribute('href') && preg_match('#^https?://#i', $el->getAttribute('href')) === 1) {
                $el->setAttribute('rel', 'noopener nofollow');
            }
        }

        if ($tag === 'img') {
            if (!$el->hasAttribute('src')) {
                $el->parentNode?->removeChild($el);
                return;
            }
            $el->setAttribute('loading', 'lazy');
            if (!$el->hasAttribute('alt')) {
                $el->setAttribute('alt', '');
            }
        }
    }

    /** Autorise http(s), mailto, tel, ancres et chemins relatifs ; pour les images, data:image base64 courants. */
    private static function isSafeUrl(string $url, bool $isImage): bool
    {
        // Retire espaces et caractères de contrôle qu'utilisent les contournements (« java\tscript: »).
        $clean = preg_replace('/[\x00-\x20\x7f]+/', '', $url) ?? '';

        if ($clean === '') {
            return false;
        }

        if ($isImage && preg_match('#^data:image/(png|jpe?g|gif|webp);base64,[A-Za-z0-9+/=]+$#i', $clean) === 1) {
            return true;
        }

        if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $clean) === 1) {
            return preg_match('#^(https?|mailto|tel):#i', $clean) === 1 && !($isImage && !preg_match('#^https?:#i', $clean));
        }

        return true; // URL relative, ancre (#...), chemin (/...)
    }
}
