<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Resignation;
use App\Models\TeamMember;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class ResignationManager extends Component
{
    use WithPagination, WithFileUploads;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'resignationId';

    protected $paginationTheme = 'bootstrap';

    // State Table
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'resignation_date';
    #[Locked] public string $sortDirection = 'desc';

    // Propriétés Formulaire
    public ?int $resignationId = null;
    public ?int $team_member_id = null;
    public string $resignation_date = '';
    public string $last_working_day = '';
    public string $notice_period = '';
    public string $reason = '';
    public $document;
    public ?string $existingDocument = null;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'team_member_id' => 'required|exists:team_members,id',
            'resignation_date' => 'required|date',
            'last_working_day' => 'required|date|after_or_equal:resignation_date',
            'notice_period' => 'nullable|string|max:100',
            'reason' => 'required|string|min:10',
            'document' => $this->isEdit ? 'nullable|mimes:pdf,jpg,png|max:2048' : 'nullable|mimes:pdf,jpg,png|max:2048',
        ];
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->dispatch('openResignationModal');
    }

    public function resetFields(): void
    {
        $this->reset(['team_member_id', 'resignation_date', 'last_working_day', 'notice_period', 'reason', 'document', 'existingDocument', 'resignationId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $res = Resignation::findOrFail($id);
        $this->resignationId = $res->id;
        $this->team_member_id = $res->team_member_id;
        $this->resignation_date = $res->resignation_date->format('Y-m-d');
        $this->last_working_day = $res->last_working_day->format('Y-m-d');
        $this->notice_period = $res->notice_period ?? '';
        $this->reason = $res->reason ?? '';
        $this->existingDocument = $res->document;
        $this->isEdit = true;

        $this->dispatch('openResignationModal');
    }

    public function save(): void
    {
        $this->validate();

        $path = $this->existingDocument;
        if ($this->document) {
            if ($this->existingDocument) \App\Services\PrivateFileStorage::delete($this->existingDocument);
            $path = \App\Services\PrivateFileStorage::store($this->document, 'hr/resignations');
        }

        $resignation = Resignation::updateOrCreate(['id' => $this->resignationId], [
            'team_member_id' => $this->team_member_id,
            'resignation_date' => $this->resignation_date,
            'last_working_day' => $this->last_working_day,
            'notice_period' => $this->notice_period,
            'reason' => $this->reason,
            'document' => $path,
        ]);

        // Optionnel : Désactiver l'employé si la date de fin est passée ou aujourd'tui
        if (strtotime($this->last_working_day) <= time()) {
            TeamMember::where('id', $this->team_member_id)->update(['status' => 'Inactive']);
        }

        $this->dispatch('closeResignationModal');
        $this->notify('success', $this->isEdit ? 'Dossier de départ mis à jour.' : 'Départ enregistré. Le statut de l\'employé sera mis à jour.');
        $this->resetFields();
    }


    public function delete(): void
    {
        $res = Resignation::findOrFail($this->resignationId);
        if ($res->document) \App\Services\PrivateFileStorage::delete($res->document);
        $res->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Enregistrement supprimé.');
    }

    public function render()
    {
        return view('livewire.admin.resignation-manager', [
            'resignations' => Resignation::with('member.designation')
                ->whereHas('member', fn($q) => $q->where('full_name', 'like', "%{$this->search}%"))
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage),
            'employees' => TeamMember::where('status', '!=', 'Inactive')->orderBy('full_name')->get()
        ])->layout('layouts.admin');
    }
}