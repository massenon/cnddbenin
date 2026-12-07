<?php

declare(strict_types=1);

namespace App\Livewire\Front\Blog;

use App\Models\Post;
use App\Models\Category;
use App\Support\Seo;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;

#[Layout('layouts.app')]
#[Title('Actualités et médias')]
class BlogIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    #[Url] public string $category = '';

    /** Un nouveau filtre ramène toujours à la première page. */
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'category']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Post::with('category')->where('is_published', true);

        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }

        if ($this->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $this->category));

            // Titre et description propres à la rubrique filtrée (le canonical reste la liste complète).
            if ($current = Category::where('slug', $this->category)->first()) {
                app(Seo::class)->set([
                    'title' => 'Actualités ' . $current->name,
                    'description' => 'Les actualités de CNDD Bénin dans la rubrique « ' . $current->name . ' » : articles, reportages et comptes rendus de terrain.',
                ]);
            }
        }

        return view('livewire.front.blog.index', [
            'posts' => $query->latest('published_at')->paginate(6),
            'categories' => Category::where('type', 'blog')->get()
        ]);
    }
}