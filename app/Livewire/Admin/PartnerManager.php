<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Partner;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Gestion des Partenaires - CNDD ONG')]
#[Layout('layouts.admin')]
class PartnerManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'partnerId';

    protected $paginationTheme = 'bootstrap';

    // Filtres & Table
    #[Url] public string $search = '';
    public int $perPage = 10;

    // Propriétés Formulaire
    public ?int $partnerId = null;
    public string $name = '';
    public string $type = 'technique';
    public ?string $link = '';
    public $logo;
    public ?string $existingLogo = null;

    public bool $isEditMode = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100',
            'type' => 'required|in:technique,financier',
            'link' => 'nullable|url',
            'logo' => $this->isEditMode ? 'nullable|image|max:1024' : 'required|image|max:1024',
        ];
    }

    public function save(): void
    {
        $this->validate();

        $logoPath = $this->existingLogo;
        if ($this->logo) {
            if ($this->existingLogo) Storage::disk('public')->delete($this->existingLogo);
            $logoPath = app(\App\Support\ImageOptimizer::class)->store($this->logo, 'partners', 600);
        }

        Partner::updateOrCreate(['id' => $this->partnerId], [
            'name' => $this->name,
            'type' => $this->type,
            'link' => $this->link,
            'logo' => $logoPath,
        ]);

        $this->notify('success', $this->isEditMode ? 'Partenaire mis à jour.' : 'Partenaire ajouté avec succès.');

        $this->resetFields();
    }

    public function edit(int $id): void
    {
        $this->isEditMode = true;
        $partner = Partner::findOrFail($id);
        $this->partnerId = $partner->id;
        $this->name = $partner->name;
        $this->type = $partner->type;
        $this->link = $partner->link;
        $this->existingLogo = $partner->logo;
    }

    public function resetFields(): void
    {
        $this->reset(['name', 'type', 'link', 'logo', 'existingLogo', 'partnerId', 'isEditMode']);
        $this->resetErrorBag();
    }


    public function delete(): void
    {
        $partner = Partner::findOrFail($this->partnerId);
        if ($partner->logo) Storage::disk('public')->delete($partner->logo);
        $partner->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Partenaire supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.partner-manager', [
            'partners' => Partner::where('name', 'like', "%{$this->search}%")
                ->latest()
                ->paginate($this->perPage)
        ])->layout('layouts.admin');
    }
}