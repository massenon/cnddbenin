<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Feuilles de style « sur mesure » par page (scripts/build-critical-css.mjs) : insérées en ligne par le layout, avec repli
 * sur app.min.css pour les pages non couvertes ou affichées avec un message de validation.
 * Si l'un de ces garde-fous casse, le site s'affiche encore correctement mais le score mobile retombe.
 */
class CriticalCssTest extends TestCase
{
    use RefreshDatabase;

    /** Routes publiques qui doivent avoir leur feuille (le script en génère aussi pour les pages de détail). */
    private const ROUTES = [
        'front.home' => '/',
        'front.about' => '/notre-ong',
        'front.team' => '/notre-equipe',
        'front.objectives' => '/nos-objectifs',
        'front.domains.index' => '/nos-domaines',
        'front.projects.index' => '/nos-projets',
        'front.blog.index' => '/actualites',
        'front.gallery' => '/mediatheque',
        'front.testimonials' => '/avis-communautaires',
        'front.contact' => '/contactez-nous',
        'front.donations' => '/nous-soutenir',
        'front.events.index' => '/evenements',
        'front.reports' => '/rapports-activites',
        'front.legal' => '/documents-legaux',
        'front.partners' => '/nos-partenaires',
        'front.jobs.index' => '/recrutement',
        'front.faq' => '/foire-aux-questions',
        'front.sitemap' => '/plan-du-site',
    ];

    private function sheet(string $route): string
    {
        return (string) file_get_contents(public_path("assets/css/pages/{$route}.css"));
    }

    public function test_every_public_page_has_its_own_sheet_much_smaller_than_the_full_one(): void
    {
        $full = filesize(public_path('assets/css/app.min.css'));
        foreach (array_keys(self::ROUTES) as $route) {
            $file = public_path("assets/css/pages/{$route}.css");
            $this->assertFileExists($file, "Feuille manquante pour {$route} : relancer scripts/build-critical-css.mjs");
            $this->assertLessThan($full * 0.5, filesize($file), "La feuille de {$route} doit rester bien plus légère que app.min.css");
        }
        foreach (['front.blog.show', 'front.projects.show', 'front.domains.show', 'front.page.show'] as $route) {
            $this->assertFileExists(public_path("assets/css/pages/{$route}.css"), "Feuille de détail manquante : {$route}");
        }
    }

    public function test_sheets_were_generated_from_the_current_full_stylesheet(): void
    {
        $hash = substr(sha1((string) file_get_contents(public_path('assets/css/app.min.css'))), 0, 12);
        foreach (glob(public_path('assets/css/pages/*.css')) as $file) {
            $this->assertStringStartsWith("/*h:{$hash}*/", (string) file_get_contents($file), basename($file) . ' est périmée : après `npm run build`, relancer scripts/build-critical-css.mjs');
        }
    }

    public function test_pages_inline_their_sheet_instead_of_loading_the_full_one(): void
    {
        foreach (self::ROUTES as $route => $uri) {
            $html = $this->get($uri)->assertOk()->getContent();

            $this->assertMatchesRegularExpression('/<style>\/\*h:[0-9a-f]{12}\*\//', $html, "{$uri} doit insérer sa feuille en ligne");
            $this->assertStringNotContainsString('app.min.css', $html, "{$uri} ne doit pas charger la feuille complète");
            $this->assertStringNotContainsString('rel="stylesheet"', $html, "{$uri} ne doit avoir aucune feuille de style bloquante");
        }
    }

    public function test_font_urls_in_inline_sheet_are_absolute_to_the_site(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringNotContainsString('url(../fonts', $html);
        $this->assertStringNotContainsString('url(/assets/', $html, "Les adresses doivent passer par asset() (sous-dossier, CDN)");
        $this->assertStringContainsString('url(' . asset('assets') . '/fonts/', $html);
    }

    public function test_unknown_page_and_validation_errors_keep_the_full_sheet(): void
    {
        $this->get('/page-inexistante')->assertNotFound();
        $notFound = $this->get('/page-inexistante')->getContent();
        $this->assertStringContainsString('app.min.css', $notFound, 'Les pages d\'erreur gardent la feuille complète');

        // Page affichée avec d'anciennes saisies (échec de validation) : feuille complète.
        $html = $this->withSession(['_old_input' => ['name' => 'x']])->get('/contactez-nous')->assertOk()->getContent();
        $this->assertStringContainsString('app.min.css', $html);
        $this->assertStringNotContainsString('<style>/*h:', $html);
    }

    public function test_sheets_keep_rules_of_components_initialised_after_load(): void
    {
        // Carrousel Slick (accueil) : sans ses règles la piste déborde et la page défile horizontalement.
        $home = $this->sheet('front.home');
        $this->assertStringContainsString('.slick-track', $home);
        $this->assertStringContainsString('.slick-slide', $home);

        foreach (array_keys(self::ROUTES) as $route) {
            $css = $this->sheet($route);
            // Menu mobile, sous-menus, barre collante, champs en erreur (affichés après un envoi Livewire) : états posés par les scripts.
            $this->assertStringContainsString('.menu-opened', $css, $route);
            $this->assertStringContainsString('.navbar-collapse', $css, $route);
            $this->assertStringContainsString('.dropdown-menu', $css, $route);
            $this->assertStringContainsString('.is-invalid', $css, $route);
            // Polices et icônes du site.
            $this->assertStringContainsString('@font-face', $css, $route);
        }

        // Fenêtre d'images (Magnific Popup) : seulement sur les pages qui ont une galerie.
        $this->assertStringContainsString('.mfp-', $this->sheet('front.gallery'));
    }

    public function test_contact_sheet_keeps_form_feedback_styles(): void
    {
        $css = $this->sheet('front.contact');

        $this->assertStringContainsString('.invalid-feedback', $css);
        $this->assertStringContainsString('.alert', $css);
        $this->assertStringContainsString('.form-control', $css);
    }

    public function test_layout_preloads_fonts_actually_used_at_first_paint(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        foreach (['FiraSans-500.woff2', 'FiraSans-700.woff2', 'Roboto-var.woff2'] as $font) {
            $this->assertStringContainsString($font, $html);
            $this->assertMatchesRegularExpression('/<link rel="preload" href="[^"]*' . preg_quote($font, '/') . '"[^>]*as="font"/', $html);
            // Polices préchargées : pas de remplacement tardif (une mise en page de moins) ; voir PRELOADED_FONTS du script.
            $this->assertMatchesRegularExpression('/font-display:optional;src:url\([^)]*' . preg_quote($font, '/') . '/', $html);
        }
    }
}
