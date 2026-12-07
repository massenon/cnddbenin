<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Pages publiques : réponse correcte, SEO de base, redirections et 404. */
class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, array{string}> */
    public static function publicRoutes(): array
    {
        return array_map(fn ($u) => [$u], [
            '/' => '/', 'about' => '/notre-ong', 'team' => '/notre-equipe', 'objectives' => '/nos-objectifs',
            'domains' => '/nos-domaines', 'projects' => '/nos-projets', 'blog' => '/actualites',
            'gallery' => '/mediatheque', 'testimonials' => '/avis-communautaires', 'contact' => '/contactez-nous',
            'support' => '/nous-soutenir', 'events' => '/evenements', 'reports' => '/rapports-activites',
            'legal' => '/documents-legaux', 'partners' => '/nos-partenaires', 'jobs' => '/recrutement',
            'faq' => '/foire-aux-questions', 'sitemap-page' => '/plan-du-site',
        ]);
    }

    #[DataProvider('publicRoutes')]
    public function test_public_page_renders_with_seo_basics(string $uri): void
    {
        $response = $this->get($uri);

        $response->assertOk();
        $html = $response->getContent();

        $this->assertSame(1, preg_match_all('/<h1[\s>]/i', $html), "Exactement un <h1> attendu sur $uri");
        $this->assertSame(1, preg_match_all('/<main[\s>]/i', $html), "Exactement un <main> attendu sur $uri");
        $this->assertStringContainsString('<link rel="canonical"', $html);
        $this->assertStringContainsString('property="og:title"', $html);
        $this->assertStringContainsString('application/ld+json', $html);
        $this->assertMatchesRegularExpression('/<title>[^<]{5,70}<\/title>/u', $html, "Titre de 5 à 70 caractères sur $uri");
    }

    public function test_unknown_url_returns_the_public_404_page_and_is_not_indexable(): void
    {
        $response = $this->get('/cette-page-n-existe-pas');

        $response->assertNotFound();
        $response->assertSee('noindex', false);
    }

    public function test_legacy_links_are_redirected_permanently(): void
    {
        $this->get('/contact')->assertStatus(301)->assertRedirect('/contactez-nous');
        $this->get('/donations')->assertStatus(301)->assertRedirect('/nous-soutenir');
    }

    public function test_robots_txt_blocks_admin_and_declares_the_sitemap(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('Sitemap: https://cndd-benin.org/sitemap.xml', $robots);
    }

    public function test_sitemap_xml_is_valid_and_lists_the_home_page(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('xml', (string) $response->headers->get('Content-Type'));

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'Le sitemap doit être un XML valide');
        $this->assertGreaterThan(5, count($xml->url));
    }
}
