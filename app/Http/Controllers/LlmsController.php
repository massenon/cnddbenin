<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\InterventionDomain;
use App\Models\Post;
use App\Models\Project;
use App\Support\SiteSettings;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * /llms.txt : présentation du site en Markdown pour les assistants IA (format llmstxt.org :
 * un titre H1, un résumé en citation, puis des sections de liens). Construit à partir des contenus publiés,
 * sur APP_URL, mis en cache 30 minutes comme le plan du site.
 */
class LlmsController extends Controller
{
    private const CACHE_KEY = 'seo.llms.txt';
    private const CACHE_SECONDS = 1800;

    public function index(): Response
    {
        $text = Cache::remember(self::CACHE_KEY, self::CACHE_SECONDS, fn (): string => $this->build());

        return response($text, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    private function build(): string
    {
        $base = rtrim((string) config('app.url'), '/');
        $settings = SiteSettings::all();
        $link = fn (string $label, string $route, array $params = [], string $note = ''): string => '- [' . $label . '](' . $base . route($route, $params, false) . ')' . ($note !== '' ? ': ' . $note : '');

        $name = $settings['website_name'] ?? 'CNDD Bénin';
        $mission = Str::of(strip_tags((string) ($settings['mission'] ?? 'ONG béninoise pour la protection de la nature et l\'amélioration des conditions de vie des communautés.')))
            ->squish()->limit(300)->toString();

        $lines = ['# ' . $name, '', '> ' . $mission, '',
            'Site officiel de l\'ONG Communautés Nature et Développement Durable (CNDD Bénin), basée à Cotonou. Contenu en français.', '',
            '## Présentation',
            $link('Accueil', 'front.home', [], 'protéger la nature, améliorer la vie'),
            $link('À propos', 'front.about', [], 'mission, vision et valeurs'),
            $link('Objectifs spécifiques', 'front.objectives'),
            $link('Équipe dirigeante', 'front.team'),
            $link('Partenaires', 'front.partners'),
            '',
            '## Domaines d\'intervention',
            $link('Tous les domaines', 'front.domains.index'),
        ];
        foreach (InterventionDomain::orderBy('order')->get(['title', 'slug']) as $domain) {
            $lines[] = $link($domain->title, 'front.domains.show', ['slug' => $domain->slug]);
        }

        $lines[] = '';
        $lines[] = '## Projets';
        $lines[] = $link('Tous les projets', 'front.projects.index');
        foreach (Project::where('status', '!=', 'Plannifié')->orderByDesc('updated_at')->limit(10)->get() as $project) {
            $lines[] = $link((string) $project->title, 'front.projects.show', ['slug' => $project->public_slug]);
        }

        $lines[] = '';
        $lines[] = '## Actualités';
        $lines[] = $link('Blog et actualités', 'front.blog.index');
        foreach (Post::where('is_published', true)->orderByDesc('published_at')->limit(10)->get(['title', 'slug']) as $post) {
            $lines[] = $link($post->title, 'front.blog.show', ['slug' => $post->slug]);
        }

        $lines[] = '';
        $lines[] = '## Participer';
        $lines[] = $link('Faire un don', 'front.donations');
        $lines[] = $link('Offres d\'emploi et volontariat', 'front.jobs.index');
        $lines[] = $link('Contact', 'front.contact');
        $lines[] = $link('Questions fréquentes', 'front.faq');

        $lines[] = '';
        $lines[] = '## Optional';
        $lines[] = '- [Plan du site (XML)](' . $base . '/sitemap.xml)';
        $lines[] = $link('Plan du site', 'front.sitemap');
        $lines[] = $link('Mentions légales', 'front.legal');

        return implode("\n", $lines) . "\n";
    }
}
