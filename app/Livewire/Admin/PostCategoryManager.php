<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion des catégories d\'actualité - CNDD ONG')]
#[Layout('layouts.admin')]
class PostCategoryManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'categoryId';

    protected $paginationTheme = 'bootstrap';

    // State DataTables
    #[Url] public string $search = '';
    public int $perPage = 10;

    // Propriétés Formulaire
    public ?int $categoryId = null;
    public string $name = '';
    public string $description = '';
    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100|unique:categories,name,' . $this->categoryId,
            'description' => 'nullable|string|max:255',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['name', 'description', 'categoryId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $category = Category::findOrFail($id);
        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->description = $category->description ?? '';
        $this->isEdit = true;
    }

    public function save(): void
    {
        $this->validate();

        Category::updateOrCreate(['id' => $this->categoryId], [
            'name' => $this->name,
            'slug' => \App\Support\Slug::stable(Category::class, $this->categoryId ?: null, $this->name),
            'type' => 'blog', // On spécifie le type blog
            'description' => $this->description,
        ]);

        $this->notify('success', $this->isEdit ? 'Catégorie actualisée avec succès.' : 'Nouvelle catégorie d\'actualité créée.');

        $this->resetFields();
    }


    public function delete(): void
    {
        Category::findOrFail($this->categoryId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Catégorie supprimée.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.post-category-manager', [
            'categories' => Category::where('type', 'blog')
                ->where('name', 'like', "%{$this->search}%")
                ->latest()
                ->paginate($this->perPage)
        ])->layout('layouts.admin');
    }
}