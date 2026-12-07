<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\MaterialResource;
use App\Models\TeamMember;
use App\Models\Volunteer;
use App\Models\Project;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion du Ressources matérielles - CNDD ONG')]
#[Layout('layouts.admin')]
class ResourceManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'resourceId';

    protected $paginationTheme = 'bootstrap';

    // State DataTables
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'created_at';
    #[Locked] public string $sortDirection = 'desc';

    // Propriétés Formulaire
    public ?int $resourceId = null;
    public string $name = '';
    public string $reference = '';
    public string $category = 'Informatique';
    public string $source = 'propre';
    public ?string $project_name = null;
    public int $quantity = 1;
    public string $condition = 'neuf';
    
    // Affectation Polymorphique
    public ?string $assignee_type = null;
    public ?int $assignee_id = null;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:150',
            'reference' => 'required|string|unique:material_resources,reference,' . $this->resourceId,
            'category' => 'required|string',
            'source' => 'required|in:propre,donation_projet',
            'project_name' => 'required_if:source,donation_projet',
            'quantity' => 'required|integer|min:0',
            'condition' => 'required|in:neuf,bon,reparation,hors_service',
            'assignee_type' => 'nullable|string',
            'assignee_id' => 'nullable|integer',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['name', 'reference', 'category', 'source', 'project_name', 'quantity', 'condition', 'assignee_type', 'assignee_id', 'resourceId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->reference = 'CNDD-INV-' . strtoupper(Str::random(5));
        $this->dispatch('openResourceModal');
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $res = MaterialResource::findOrFail($id);
        $this->resourceId = $res->id;
        $this->name = $res->name;
        $this->reference = $res->reference;
        $this->category = $res->category;
        $this->source = $res->source;
        $this->project_name = $res->project_name;
        $this->quantity = (int)$res->quantity;
        $this->condition = $res->condition;
        $this->assignee_type = $res->assignee_type;
        $this->assignee_id = $res->assignee_id;
        $this->isEdit = true;

        $this->dispatch('openResourceModal');
    }

    public function save(): void
    {
        $this->validate();

        MaterialResource::updateOrCreate(['id' => $this->resourceId], [
            'name' => $this->name,
            'reference' => $this->reference,
            'category' => $this->category,
            'source' => $this->source,
            'project_name' => $this->source === 'donation_projet' ? $this->project_name : null,
            'quantity' => $this->quantity,
            'condition' => $this->condition,
            'assignee_type' => $this->assignee_type ?: null,
            'assignee_id' => $this->assignee_id ?: null,
            'assigned_at' => $this->assignee_id ? now() : null,
        ]);

        $this->dispatch('closeResourceModal');
        $this->notify('success', $this->isEdit ? 'Inventaire mis à jour.' : 'Nouveau matériel enregistré.');
        $this->resetFields();
    }


    public function delete(): void
    {
        MaterialResource::findOrFail($this->resourceId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Ressource supprimée de l\'inventaire.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.resource-manager', [
            'resources' => MaterialResource::where(fn ($q) => $q
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('reference', 'like', "%{$this->search}%"))
                ->latest()
                ->paginate($this->perPage),
            'staff' => TeamMember::orderBy('full_name')->get(),
            'volunteers' => Volunteer::where('status', 'actif')->get(),
            'projects' => Project::where('status', 'En cours')->get(),
        ])->layout('layouts.admin');
    }
}