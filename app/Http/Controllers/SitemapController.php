<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\InterventionDomain;
use App\Models\JobPost;
use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * sitemap.xml dynamique (sans paquet externe).
 *
 * Contenu : pages statiques du site, articles publiés, projets, domaines, pages statiques actives,
 * offres d'emploi ouvertes. Les événements n'ont pas de page de détail : seule la liste est indexée.
 * Mis en cache 30 minutes ; les URL sont construites sur APP_URL (donc toujours en https canonique).
 */
class SitemapController extends Controller
{
    private const CACHE_KEY = 'seo.sitemap.xml';
    private const CACHE_SECONDS = 1800;

    public function index(): Response
    {
        $xml = Cache::remember(self::CACHE_KEY, self::CACHE_SECONDS, fn (): string => $this->build());

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    private function build(): string
    {
        $base = rtrim((string) config('app.url'), '/');
        $urls = [];

        $add = function (string $routeName, array $params, mixed $lastmod, string $freq, string $priority) use (&$urls, $base): void {
            $urls[] = [
                'loc' => $base . route($routeName, $params, false),
                'lastmod' => $lastmod ? Carbon::parse($lastmod)->toDateString() : null,
                'changefreq' => $freq,
                'priority' => $priority,
            ];
        };

        // Pages statiques du site
        $static = [
            ['front.home', 'weekly', '1.0'],
            ['front.about', 'monthly', '0.8'],
            ['front.team', 'monthly', '0.6'],
            ['front.objectives', 'monthly', '0.7'],
            ['front.domains.index', 'monthly', '0.8'],
            ['front.projects.index', 'weekly', '0.8'],
            ['front.blog.index', 'daily', '0.8'],
            ['front.events.index', 'weekly', '0.6'],
            ['front.gallery', 'monthly', '0.5'],
            ['front.testimonials', 'monthly', '0.5'],
            ['front.partners', 'monthly', '0.6'],
            ['front.reports', 'monthly', '0.5'],
            ['front.legal', 'yearly', '0.3'],
            ['front.jobs.index', 'weekly', '0.6'],
            ['front.faq', 'monthly', '0.5'],
            ['front.donations', 'monthly', '0.7'],
            ['front.contact', 'yearly', '0.6'],
        ];
        foreach ($static as [$name, $freq, $prio]) {
            $add($name, [], null, $freq, $prio);
        }

        // Domaines d'intervention
        InterventionDomain::orderBy('order')->get(['slug', 'updated_at'])
            ->each(fn ($d) => $add('front.domains.show', ['slug' => $d->slug], $d->updated_at, 'monthly', '0.7'));

        // Projets (même règle que la liste publique : hors « Plannifié »)
        Project::where('status', '!=', 'Plannifié')->get()
            ->each(fn ($p) => $add('front.projects.show', ['slug' => $p->public_slug], $p->updated_at, 'monthly', '0.7'));

        // Articles publiés
        Post::where('is_published', true)->orderByDesc('published_at')->get(['slug', 'updated_at'])
            ->each(fn ($p) => $add('front.blog.show', ['slug' => $p->slug], $p->updated_at, 'monthly', '0.7'));

        // Pages statiques actives
        Page::where('is_active', true)->get(['slug', 'updated_at'])
            ->each(fn ($p) => $add('front.page.show', ['slug' => $p->slug], $p->updated_at, 'yearly', '0.3'));

        // Offres d'emploi ouvertes (publiées, date limite non dépassée)
        JobPost::where('status', 'published')->where('deadline', '>=', now()->toDateString())->get()
            ->each(fn ($j) => $add('front.jobs.show', ['slug' => $j->public_slug], $j->updated_at, 'weekly', '0.5'));

        $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $out .= "  <url>\n";
            $out .= '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            if ($u['lastmod']) {
                $out .= '    <lastmod>' . $u['lastmod'] . "</lastmod>\n";
            }
            $out .= '    <changefreq>' . $u['changefreq'] . "</changefreq>\n";
            $out .= '    <priority>' . $u['priority'] . "</priority>\n";
            $out .= "  </url>\n";
        }
        $out .= '</urlset>' . "\n";

        return $out;
    }
}
