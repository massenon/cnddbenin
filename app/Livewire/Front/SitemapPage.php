<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Models\{InterventionDomain, JobPost, Page, Post, Project};
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Plan du site')]
class SitemapPage extends Component
{
    public function render()
    {
        return view('livewire.front.sitemap-page', [
            'domains' => InterventionDomain::orderBy('order')->get(['title', 'slug']),
            // Même règle que la liste publique des projets : hors « Plannifié »
            'projects' => Project::where('status', '!=', 'Plannifié')->latest()->take(100)->get(),
            'posts' => Post::where('is_published', true)->latest('published_at')->take(15)->get(['title', 'slug']),
            'pages' => Page::where('is_active', true)->orderBy('title')->get(['title', 'slug']),
            'jobs' => JobPost::where('status', 'published')->where('deadline', '>=', now()->toDateString())->latest()->get(),
        ]);
    }
}
