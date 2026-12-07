<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\InterventionDomain;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Gestion des domaines d\'intervention - CNDD ONG')]
#[Layout('layouts.admin')]
class DomainManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'domainId';

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;

    // Propriétés Formulaire
    public ?int $domainId = null;
    public string $title = '';
    public string $description = '';
    public string $icon = 'fi-rr-leaf';
    public int $order = 0;
    public $image;
    public ?string $existingImage = null;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:3|max:100',
            'description' => 'required|string|max:500',
            'icon' => 'required|string',
            'order' => 'required|integer|min:0',
            'image' => $this->isEdit ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['title', 'description', 'icon', 'order', 'image', 'existingImage', 'domainId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $domain = InterventionDomain::findOrFail($id);
        $this->domainId = $domain->id;
        $this->title = $domain->title;
        $this->description = $domain->description;
        $this->icon = $domain->icon;
        $this->order = $domain->order;
        $this->existingImage = $domain->image;
        $this->isEdit = true;
    }

    public function save(): void
    {
        $this->validate();

        $imagePath = $this->existingImage;
        if ($this->image) {
            if ($this->existingImage) Storage::disk('public')->delete($this->existingImage);
            $imagePath = app(\App\Support\ImageOptimizer::class)->store($this->image, 'domains', 1200);
        }

        InterventionDomain::updateOrCreate(['id' => $this->domainId], [
            'title' => $this->title,
            'slug' => \App\Support\Slug::stable(InterventionDomain::class, $this->domainId ?: null, $this->title),
            'description' => $this->description,
            'icon' => $this->icon,
            'order' => $this->order,
            'image' => $imagePath,
        ]);

        $this->notify('success', $this->isEdit ? 'Domaine mis à jour avec succès.' : 'Nouveau domaine publié avec succès.');

        $this->resetFields();
    }


    public function delete(): void
    {
        $domain = InterventionDomain::findOrFail($this->domainId);
        if ($domain->image) Storage::disk('public')->delete($domain->image);
        $domain->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Le domaine a été supprimé définitivement.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.domain-manager', [
            'domains' => InterventionDomain::where('title', 'like', "%{$this->search}%")
                ->orderBy('order', 'asc')
                ->paginate($this->perPage)
        ])->layout('layouts.admin');
    }
}