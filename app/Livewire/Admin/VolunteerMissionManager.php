<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\MissionOrder;
use App\Models\Volunteer;
use App\Models\Project;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;

#[Title('Gestion des Missions assignées - CNDD ONG')]
#[Layout('layouts.admin')]
class VolunteerMissionManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'missionId';

    /** Colonnes triables (liste blanche utilisee par sortBy()). */
    protected array $sortableFields = ['purpose', 'start_date'];

    protected $paginationTheme = 'bootstrap';

    // State DataTables
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'start_date';
    #[Locked] public string $sortDirection = 'desc';

    // Propriétés Formulaire
    public ?int $missionId = null;
    public ?int $volunteer_id = null;
    public ?int $project_id = null;
    public string $purpose = '';
    public string $description = '';
    public string $destination = '';
    public string $start_date = '';
    public string $end_date = '';
    public string $status = 'pending';

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'volunteer_id' => 'required|exists:volunteers,id',
            'project_id' => 'nullable|exists:projects,id',
            'purpose' => 'required|string|min:5|max:200',
            'description' => 'required|string',
            'destination' => 'required|string|max:150',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:pending,ongoing,completed,cancelled',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['volunteer_id', 'project_id', 'purpose', 'description', 'destination', 'start_date', 'end_date', 'status', 'missionId', 'isEdit']);
        $this->resetErrorBag();
    }


    public function openModal(): void
    {
        $this->resetFields();
        $this->dispatch('openMissionModal');
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $mission = MissionOrder::findOrFail($id);
        $this->missionId = $mission->id;
        $this->volunteer_id = $mission->volunteer_id;
        $this->project_id = $mission->project_id;
        $this->purpose = $mission->purpose;
        $this->description = $mission->description ?? '';
        $this->destination = $mission->destination;
        $this->start_date = $mission->start_date->format('Y-m-d');
        $this->end_date = $mission->end_date->format('Y-m-d');
        $this->status = $mission->status;
        $this->isEdit = true;

        $this->dispatch('openMissionModal');
    }

    public function save(): void
    {
        $this->validate();

        MissionOrder::updateOrCreate(['id' => $this->missionId], [
            'volunteer_id' => $this->volunteer_id,
            'project_id' => $this->project_id,
            'purpose' => $this->purpose,
            'description' => $this->description,
            'destination' => $this->destination,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'status' => $this->status,
        ]);

        $this->dispatch('closeMissionModal');
        $this->notify('success', $this->isEdit ? 'Mission mise à jour.' : 'Mission assignée avec succès.');
        $this->resetFields();
    }


    public function delete(): void
    {
        MissionOrder::findOrFail($this->missionId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Mission supprimée.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.volunteer-mission-manager', [
            'missions' => MissionOrder::with(['volunteer', 'project'])
                ->whereNotNull('volunteer_id')
                ->where(fn($q) => $q->where('purpose', 'like', "%{$this->search}%")->orWhere('destination', 'like', "%{$this->search}%"))
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage),
            'volunteers' => Volunteer::where('status', 'actif')->get(),
            'projects' => Project::whereIn('status', ['Plannifié', 'En cours'])->get(),
        ])->layout('layouts.admin');
    }
}