<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\InterventionDomain;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Maillage interne contextuel : propose, sous un article, un projet ou un domaine, des liens vers
 * des contenus réellement liés (même rubrique, domaine ou projet cité dans le texte), avec des
 * ancres descriptives. Chaque lien est un vrai <a href> exploré par les moteurs de recherche.
 *
 * @phpstan-type Link array{label: string, url: string, kind: string}
 */
class InternalLinks
{
    /** @return Collection<int, array{label: string, url: string, kind: string}> */
    public static function forPost(Post $post, int $max = 6): Collection
    {
        $links = collect();
        $text = self::plain($post->title . ' ' . $post->content);

        if ($post->category) {
            $links->push(['label' => 'Toutes les actualités « ' . $post->category->name . ' »', 'url' => route('front.blog.index', ['category' => $post->category->slug]), 'kind' => 'Rubrique']);
        }
        Post::where('is_published', true)->where('id', '!=', $post->id)
            ->when($post->category_id, fn ($q) => $q->where('category_id', $post->category_id))
            ->latest('published_at')->limit(2)->get()
            ->each(fn (Post $p) => $links->push(['label' => $p->title, 'url' => route('front.blog.show', $p->slug), 'kind' => 'Article']));

        return $links->merge(self::mentionedDomains($text))->merge(self::mentionedProjects($text))->unique('url')->take($max)->values();
    }

    /** @return Collection<int, array{label: string, url: string, kind: string}> */
    public static function forProject(Project $project, int $max = 6): Collection
    {
        $text = self::plain($project->title . ' ' . $project->description . ' ' . $project->objectives);
        $links = collect();
        Project::where('id', '!=', $project->id)->latest()->limit(2)->get()
            ->each(fn (Project $p) => $links->push(['label' => $p->title, 'url' => route('front.projects.show', $p->public_slug), 'kind' => 'Projet']));
        Post::where('is_published', true)->latest('published_at')->limit(2)->get()
            ->each(fn (Post $p) => $links->push(['label' => $p->title, 'url' => route('front.blog.show', $p->slug), 'kind' => 'Article']));

        return self::mentionedDomains($text)->merge($links)->unique('url')->take($max)->values();
    }

    /** @return Collection<int, array{label: string, url: string, kind: string}> */
    public static function forDomain(InterventionDomain $domain, int $max = 6): Collection
    {
        $needle = Str::lower(Str::ascii($domain->title));
        $links = collect();
        Project::latest()->limit(40)->get()
            ->filter(fn (Project $p) => str_contains(Str::lower(Str::ascii($p->title . ' ' . $p->description)), Str::before($needle, ' ')))
            ->take(2)->each(fn (Project $p) => $links->push(['label' => $p->title, 'url' => route('front.projects.show', $p->public_slug), 'kind' => 'Projet']));
        Post::where('is_published', true)->latest('published_at')->limit(2)->get()
            ->each(fn (Post $p) => $links->push(['label' => $p->title, 'url' => route('front.blog.show', $p->slug), 'kind' => 'Article']));
        InterventionDomain::where('id', '!=', $domain->id)->orderBy('order')->limit(2)->get()
            ->each(fn (InterventionDomain $d) => $links->push(['label' => $d->title, 'url' => route('front.domains.show', $d->slug), 'kind' => 'Domaine']));

        return $links->unique('url')->take($max)->values();
    }

    /** Domaines d'intervention dont le nom apparaît dans le texte. */
    private static function mentionedDomains(string $text): Collection
    {
        $haystack = Str::lower(Str::ascii($text));

        return InterventionDomain::orderBy('order')->get()
            ->filter(fn (InterventionDomain $d) => str_contains($haystack, Str::lower(Str::ascii($d->title))))
            ->take(2)
            ->map(fn (InterventionDomain $d) => ['label' => $d->title, 'url' => route('front.domains.show', $d->slug), 'kind' => 'Domaine'])
            ->toBase()
            ->values();
    }

    /** Projets dont le titre (ou son début) est cité dans le texte. */
    private static function mentionedProjects(string $text): Collection
    {
        $haystack = Str::lower(Str::ascii($text));

        return Project::latest()->limit(30)->get()
            ->filter(fn (Project $p) => str_contains($haystack, Str::lower(Str::ascii(Str::limit($p->title, 30, '')))))
            ->take(2)
            ->map(fn (Project $p) => ['label' => $p->title, 'url' => route('front.projects.show', $p->public_slug), 'kind' => 'Projet'])
            ->toBase()
            ->values();
    }

    private static function plain(?string $html): string
    {
        return trim(preg_replace('/\s+/', ' ', strip_tags((string) $html)));
    }
}
