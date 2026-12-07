<?php

declare(strict_types=1);

namespace App\Livewire\Front\Blog;

use App\Models\Post;
use App\Models\Category;
use App\Support\Seo;
use Illuminate\Support\Str;
use Livewire\Component;
use App\Traits\TrackTraffic;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class BlogShow extends Component
{
    use TrackTraffic;

    public Post $post;

    public function mount(string $slug)
    {
        $this->post = Post::with(['category', 'comments' => function($q) {
            $q->where('status', 'approved')->whereNull('parent_id')->with('replies');
        }])->where('slug', $slug)->where('is_published', true)->firstOrFail();

        // Enregistre la vue pour les statistiques
        $this->trackView(source: 'Blog');
    }

    public function render()
    {
        $seoData = $this->post->seo ?? [];
        $title = ! empty($seoData['meta_title']) ? $seoData['meta_title'] : $this->post->title;
        $description = ! empty($seoData['meta_description']) ? $seoData['meta_description'] : Seo::excerpt($this->post->content, 155);
        $published = $this->post->published_at ?? $this->post->created_at;
        $siteUrl = rtrim((string) config('app.url'), '/');

        app(Seo::class)
            ->set([
                'title' => $title,
                'description' => $description,
                'image' => $this->post->image,
                'type' => 'article',
                'published_time' => $published,
                'modified_time' => $this->post->updated_at,
            ])
            ->schema(array_filter([
                '@type' => 'Article',
                'headline' => Str::limit((string) $this->post->title, 110, ''),
                'description' => $description,
                'image' => $this->post->image ? asset('storage/' . ltrim((string) $this->post->image, '/')) : null,
                'datePublished' => $published?->toIso8601String(),
                'dateModified' => $this->post->updated_at?->toIso8601String(),
                'articleSection' => $this->post->category?->name,
                'inLanguage' => 'fr',
                'mainEntityOfPage' => $siteUrl . route('front.blog.show', $this->post->slug, false),
                'author' => Seo::organizationReference(),
                'publisher' => Seo::organizationReference(),
            ]));

        return view('livewire.front.blog.show', [
            // On récupère les articles récents
            'recentPosts' => Post::where('is_published', true)
                ->where('id', '!=', $this->post->id)
                ->latest()
                ->take(3)
                ->get(),
            
            // CORRECTIF : On récupère les catégories de type 'blog' avec le compte d'articles
            'categories' => Category::where('type', 'blog')
                ->withCount(['posts' => function($q) {
                    $q->where('is_published', true);
                }])
                ->get()
        ]);
    }
}