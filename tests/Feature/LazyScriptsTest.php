<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Garde-fous du chargement à la demande du JavaScript (performance mobile) :
 * si l'un d'eux casse, le site marche toujours mais le score mobile retombe.
 */
class LazyScriptsTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_loads_only_the_light_bundle_with_the_page(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        preg_match_all('/<script\b[^>]*\bsrc="([^"]+)"[^>]*>/i', $html, $m);
        $sources = implode("\n", $m[1]);

        $this->assertStringContainsString('assets/js/app.min.js', $sources);
        $this->assertStringNotContainsString('plugins.js', $sources);
        $this->assertStringNotContainsString('googletagmanager.com', $sources, 'Google Analytics ne doit pas bloquer le rendu');
        $this->assertStringNotContainsString('livewire.min.js', $sources, 'Livewire est chargé au premier geste, pas avec la page');
        $this->assertMatchesRegularExpression('/<script[^>]*\bsrc="[^"]*app\.min\.js[^"]*"[^>]*\bdefer\b/i', $html);
    }

    public function test_livewire_loader_is_present_and_configured(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('window.livewireScriptConfig', $html);
        $this->assertMatchesRegularExpression('/var SRC = "[^"]*livewire[^"]*livewire\.min\.js/', str_replace('\/', '/', $html));
        $this->assertStringContainsString('window.Livewire.start()', $html, 'Livewire doit être démarré à la main après un chargement tardif');
        // Les envois et clics arrivés trop tôt sont mis en attente puis rejoués.
        $this->assertStringContainsString("addEventListener('submit'", $html);
        $this->assertStringContainsString('requestSubmit', $html);
    }

    public function test_vendor_bundles_exist_and_are_split(): void
    {
        $page = file_get_contents(public_path('assets/js/app.min.js'));

        foreach (['bootstrap', 'carousel', 'lightbox'] as $name) {
            $file = public_path("assets/js/vendor/{$name}.min.js");
            $this->assertFileExists($file);
            $this->assertGreaterThan(2_000, filesize($file));
            $this->assertFileExists(public_path("assets/js/vendor-src/{$name}.js"));
        }
        foreach (['jquery', 'slick', 'magnific'] as $removed) {
            $this->assertFileDoesNotExist(public_path("assets/js/vendor/{$removed}.min.js"));
        }
        $this->assertStringContainsString('vendor/', $page, 'main.js doit savoir charger les bibliothèques à la demande');
        $this->assertStringNotContainsString('jquery-nice-select', strtolower($page));
        $this->assertStringNotContainsString('jQuery', $page, 'plus aucun jQuery : carrousels et galerie sont natifs');
        $this->assertStringContainsString('cnddInitCarousel', (string) file_get_contents(public_path('assets/js/vendor/carousel.min.js')));
        $this->assertStringContainsString('cnddLightbox', (string) file_get_contents(public_path('assets/js/vendor/lightbox.min.js')));
        $this->assertLessThan(30_000, filesize(public_path('assets/js/app.min.js')), 'le bundle chargé avec la page doit rester léger');
        $this->assertFileDoesNotExist(public_path('assets/js/plugins.js'));
    }

    public function test_critical_fonts_are_preloaded_and_below_fold_sections_are_deferred(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        foreach (['FiraSans-500', 'FiraSans-700', 'Roboto-var'] as $font) {
            $this->assertStringContainsString("assets/fonts/web/{$font}.woff2", $html);
        }
        $this->assertStringContainsString('content-visibility:auto', str_replace(' ', '', (string) file_get_contents(public_path('assets/css/app.min.css'))));
    }

    public function test_llms_txt_is_a_valid_markdown_site_guide(): void
    {
        $response = $this->get('/llms.txt')->assertOk();
        $this->assertStringStartsWith('text/plain', (string) $response->headers->get('Content-Type'));

        $text = $response->getContent();
        $this->assertMatchesRegularExpression('/\A# \S/', $text, 'llmstxt.org : le fichier commence par un titre H1');
        $this->assertMatchesRegularExpression('/^> \S/m', $text, 'résumé en citation');
        $this->assertGreaterThanOrEqual(3, preg_match_all('/^## \S/m', $text), 'au moins trois sections');
        $this->assertGreaterThanOrEqual(10, preg_match_all('/^- \[[^\]]+\]\(https?:\/\/[^)\s]+\)/m', $text), 'liens Markdown absolus');
        $this->assertStringContainsString('/sitemap.xml', $text);
        $this->assertStringNotContainsString('<', $text, 'Markdown pur, sans HTML');
    }

    public function test_fonts_are_trimmed_and_icon_font_is_split(): void
    {
        $this->assertFileExists(public_path('assets/fonts/web/Roboto-var.woff2'));
        $this->assertFileDoesNotExist(public_path('assets/fonts/web/Roboto-400.woff2'), 'Roboto 400 et 700 étaient le même fichier de 43 Ko');
        $this->assertLessThan(30_000, filesize(public_path('assets/fonts/web/Roboto-var.woff2')));

        $this->assertFileExists(public_path('assets/fonts/icomoon-core.woff2'));
        $this->assertLessThan(10_000, filesize(public_path('assets/fonts/icomoon-core.woff2')), 'le noyau des icônes doit rester léger');
        $this->assertFileExists(public_path('assets/fonts/icomoon.woff2'), 'la police complète reste disponible pour les icônes saisies en administration');

        $css = (string) file_get_contents(public_path('assets/css/icons.css'));
        $this->assertSame(2, preg_match_all('/@font-face\{font-family:icomoon;[^}]*unicode-range:/', $css), 'deux @font-face complémentaires');
    }

    public function test_header_logo_is_light_and_not_lazy(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<a class="navbar-brand"[^>]*>\s*<img[^>]*logo-180\.webp[^>]*>/s', $html);
        preg_match('/<a class="navbar-brand"[^>]*>\s*(<img[^>]*>)/s', $html, $m);
        $this->assertStringNotContainsString('loading="lazy"', $m[1], 'le logo est au-dessus de la ligne de flottaison');
        $this->assertLessThan(20_000, filesize(public_path('assets/images/logo/logo-180.webp')));
    }
}
