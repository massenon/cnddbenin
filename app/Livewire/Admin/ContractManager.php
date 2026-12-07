<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\EmployeeContract;
use App\Models\TeamMember;
use App\Models\Project;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Title('Gestion des Contrats - CNDD ONG')]
#[Layout('layouts.admin')]
class ContractManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'contractId';

    protected $paginationTheme = 'bootstrap';

    // State Table
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'start_date';
    #[Locked] public string $sortDirection = 'desc';

    // Propriétés Formulaire
    public ?int $contractId = null;
    public ?int $team_member_id = null;
    public ?int $project_id = null;
    public string $contract_type = 'CDI';
    public string $start_date = '';
    public ?string $end_date = null;
    public float $base_salary = 0;
    public string $status = 'Active';
    public $file;
    public ?string $existingFile = null;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'team_member_id' => 'required|exists:team_members,id',
            'project_id' => 'nullable|exists:projects,id',
            'contract_type' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'base_salary' => 'required|numeric|min:0',
            'status' => 'required|in:Active,Expired,Terminated',
            'file' => $this->isEdit ? 'nullable|mimes:pdf|max:5120' : 'required|mimes:pdf|max:5120',
        ];
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->dispatch('openContractModal');
    }

    public function resetFields(): void
    {
        $this->reset(['team_member_id', 'project_id', 'contract_type', 'start_date', 'end_date', 'base_salary', 'status', 'file', 'existingFile', 'contractId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $contract = EmployeeContract::findOrFail($id);
        $this->contractId = $contract->id;
        $this->team_member_id = $contract->team_member_id;
        $this->project_id = $contract->project_id;
        $this->contract_type = $contract->contract_type;
        $this->start_date = $contract->start_date->format('Y-m-d');
        $this->end_date = $contract->end_date ? $contract->end_date->format('Y-m-d') : null;
        $this->base_salary = (float) $contract->base_salary;
        $this->status = $contract->status;
        $this->existingFile = $contract->file_path;
        $this->isEdit = true;

        $this->dispatch('openContractModal');
    }

    public function save(): void
    {
        $this->validate();

        $path = $this->existingFile;
        if ($this->file) {
            if ($this->existingFile) \App\Services\PrivateFileStorage::delete($this->existingFile);
            $path = \App\Services\PrivateFileStorage::store($this->file, 'contracts');
        }

        EmployeeContract::updateOrCreate(['id' => $this->contractId], [
            'team_member_id' => $this->team_member_id,
            'project_id' => $this->project_id,
            'contract_type' => $this->contract_type,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'base_salary' => $this->base_salary,
            'status' => $this->status,
            'file_path' => $path,
        ]);

        $this->dispatch('closeContractModal');
        $this->notify('success', $this->isEdit ? 'Contrat mis à jour.' : 'Nouveau contrat enregistré.');
        $this->resetFields();
    }


    public function delete(): void
    {
        $contract = EmployeeContract::findOrFail($this->contractId);
        if ($contract->file_path) \App\Services\PrivateFileStorage::delete($contract->file_path);
        $contract->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Contrat supprimé.');
    }

    public function render()
    {
        return view('livewire.admin.contract-manager', [
            'contracts' => EmployeeContract::with(['member', 'project'])
                ->whereHas('member', fn($q) => $q->where('full_name', 'like', "%{$this->search}%"))
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage),
            'staff' => TeamMember::orderBy('full_name')->get(),
            'projects' => Project::where('status', '!=', 'Terminé')->get()
        ])->layout('layouts.admin');
    }
}