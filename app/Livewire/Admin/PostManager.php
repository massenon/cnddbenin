<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Post;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Gestion des Articles - CNDD ONG')]
#[Layout('layouts.admin')]
class PostManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'postId';

    protected $paginationTheme = 'bootstrap';

    // State DataTables
    #[Url] public string $search = '';
    public int $perPage = 10;

    // Propriétés Formulaire
    public ?int $postId = null;
    public string $title = '';
    public ?int $category_id = null;
    public string $content = '';
    public bool $is_published = true;
    
    // Meta Data (SEO)
    public string $meta_title = '';
    public string $meta_description = '';

    // Média
    public $image;
    public ?string $existingImage = null;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:10|max:255',
            'category_id' => 'required|exists:categories,id',
            'content' => 'required|string|min:20',
            'is_published' => 'boolean',
            'image' => $this->isEdit ? 'nullable|image|max:2048' : 'required|image|max:2048',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['title', 'category_id', 'content', 'is_published', 'meta_title', 'meta_description', 'image', 'existingImage', 'postId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function openModal(): void
    {
        $this->resetFields();
        // On envoie un signal pour vider Quill
        $this->dispatch('openPostModal', content: '');
    }

    public function edit(int $id): void
    {
        $this->resetFields();
        $post = Post::findOrFail($id);
        $this->postId = $post->id;
        $this->title = $post->title;
        $this->category_id = $post->category_id;
        $this->content = $post->content;
        $this->is_published = (bool)$post->is_published;
        $this->existingImage = $post->image;
        
        // Meta Data décodée depuis le JSON du modèle
        $this->meta_title = $post->seo['meta_title'] ?? '';
        $this->meta_description = $post->seo['meta_description'] ?? '';

        $this->isEdit = true;
        // On envoie le contenu à Quill via JS
        $this->dispatch('openPostModal', content: $this->content);
    }

    public function save(): void
    {
        $this->validate();

        $path = $this->existingImage;
        if ($this->image) {
            if ($this->existingImage) Storage::disk('public')->delete($this->existingImage);
            $path = app(\App\Support\ImageOptimizer::class)->store($this->image, 'blog', 1400);
        }

        // La date de publication n'est fixée qu'au premier passage à « publié » (elle ne bouge plus ensuite).
        $existingPost = $this->postId ? Post::find($this->postId) : null;

        Post::updateOrCreate(['id' => $this->postId], [
            'title' => $this->title,
            'slug' => \App\Support\Slug::stable(Post::class, $this->postId ?: null, $this->title),
            'category_id' => $this->category_id,
            'content' => $this->content,
            'image' => $path,
            'is_published' => $this->is_published,
            'published_at' => $this->is_published ? ($existingPost?->published_at ?? now()) : null,
            'seo' => [
                'meta_title' => $this->meta_title,
                'meta_description' => $this->meta_description
            ]
        ]);

        $this->dispatch('closePostModal');
        $this->notify('success', $this->isEdit ? 'Article mis à jour.' : 'Article publié avec succès.');
        $this->resetFields();
    }


    public function delete(): void
    {
        $post = Post::findOrFail($this->postId);
        if ($post->image) Storage::disk('public')->delete($post->image);
        $post->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Article supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.post-manager', [
            'posts' => Post::with('category')
                ->where('title', 'like', "%{$this->search}%")
                ->latest()
                ->paginate($this->perPage),
            'categories' => Category::where('type', 'blog')->get()
        ])->layout('layouts.admin');
    }
}