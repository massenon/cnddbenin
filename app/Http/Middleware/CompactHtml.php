<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Allège le HTML des pages publiques : les retours à la ligne et l'indentation entre deux balises (environ
 * 10 % du poids de la page) sont ramenés à un seul espace. Rendu identique : le HTML réduit déjà toute suite
 * d'espaces à un seul. Les blocs <script>, <style>, <pre>, <textarea>, les commentaires et l'intérieur des
 * balises (attributs, données JSON) ne sont jamais modifiés.
 */
class CompactHtml
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || $request->is('admin', 'admin/*', 'livewire/*', 'livewire-*')) {
            return $response;
        }

        $type = (string) $response->headers->get('Content-Type', '');
        $content = $response->getContent();

        if (! str_contains($type, 'text/html') || ! is_string($content) || $content === '' || ! str_contains($content, '<body')) {
            return $response;
        }

        $response->setContent(self::compact($content));

        return $response;
    }

    public static function compact(string $html): string
    {
        $parts = preg_split(
            '#(<script\b.*?</script>|<style\b.*?</style>|<pre\b.*?</pre>|<textarea\b.*?</textarea>|<!--.*?-->|<[^>]*>)#is',
            $html,
            -1,
            PREG_SPLIT_DELIM_CAPTURE
        );

        if ($parts === false) {
            return $html;
        }

        foreach ($parts as $i => $part) {
            // Les indices pairs sont du texte entre balises ; les impairs, les balises et blocs protégés.
            if ($i % 2 === 0 && $part !== '') {
                $parts[$i] = preg_replace('/\s*[\r\n]\s*/', ' ', $part) ?? $part;
            }
        }

        return implode('', $parts);
    }
}
