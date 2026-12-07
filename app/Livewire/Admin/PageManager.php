<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Page;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Gestion des Pages - CNDD ONG')]
#[Layout('layouts.admin')]
class PageManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'pageId';

    protected $paginationTheme = 'bootstrap';

    // Table State
    #[Url] public string $search = '';
    public int $perPage = 10;

    // Form Properties
    public ?int $pageId = null;
    public string $title = '';
    public string $content = '';
    public bool $is_active = true;
    public string $meta_title = '';
    public string $meta_description = '';
    public $banner_image;
    public ?string $existingBanner = null;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:200',
            'content' => 'required|string|min:10',
            'is_active' => 'boolean',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
            'banner_image' => $this->isEdit ? 'nullable|image|max:2048' : 'nullable|image|max:2048',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['title', 'content', 'is_active', 'meta_title', 'meta_description', 'banner_image', 'existingBanner', 'pageId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->dispatch('openPageModal', content: '');
    }

    public function edit(int $id): void
    {
        $this->resetFields();
        $page = Page::findOrFail($id);
        $this->pageId = $page->id;
        $this->title = $page->title;
        $this->content = $page->content;
        $this->is_active = (bool)$page->is_active;
        $this->meta_title = $page->seo['meta_title'] ?? '';
        $this->meta_description = $page->seo['meta_description'] ?? '';
        $this->existingBanner = $page->banner_image;
        $this->isEdit = true;

        $this->dispatch('openPageModal', content: $this->content);
    }

    public function save(): void
    {
        $this->validate();

        $path = $this->existingBanner;
        if ($this->banner_image) {
            if ($this->existingBanner) Storage::disk('public')->delete($this->existingBanner);
            $path = app(\App\Support\ImageOptimizer::class)->store($this->banner_image, 'pages', 1920);
        }

        Page::updateOrCreate(['id' => $this->pageId], [
            'title' => $this->title,
            'slug' => \App\Support\Slug::stable(Page::class, $this->pageId ?: null, $this->title),
            'content' => $this->content,
            'banner_image' => $path,
            'is_active' => $this->is_active,
            'seo' => [
                'meta_title' => $this->meta_title,
                'meta_description' => $this->meta_description,
            ],
        ]);

        $this->dispatch('closePageModal');
        $this->notify('success', $this->isEdit ? 'La page a été mise à jour.' : 'La page a été créée avec succès.');
        $this->resetFields();
    }


    public function delete(): void
    {
        $page = Page::findOrFail($this->pageId);
        if ($page->banner_image) Storage::disk('public')->delete($page->banner_image);
        $page->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Page supprimée définitivement.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.page-manager', [
            'pages' => Page::where('title', 'like', "%{$this->search}%")
                ->latest()
                ->paginate($this->perPage)
        ])->layout('layouts.admin');
    }
}