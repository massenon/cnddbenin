<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Training;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;

#[Title('Gestion des formations - CNDD ONG')]
#[Layout('layouts.admin')]
class VolunteerTrainingManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'trainingId';

    /** Colonnes triables (liste blanche utilisee par sortBy()). */
    protected array $sortableFields = ['title', 'start_date'];

    protected $paginationTheme = 'bootstrap';

    // State DataTables
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'start_date';
    #[Locked] public string $sortDirection = 'desc';

    // Propriétés Formulaire
    public ?int $trainingId = null;
    public string $title = '';
    public string $trainer_name = '';
    public string $description = '';
    public string $location = '';
    public string $start_date = '';
    public string $end_date = '';
    public ?int $max_participants = null;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'title' => 'required|string|min:5|max:200',
            'trainer_name' => 'required|string|max:100',
            'description' => 'required|string',
            'location' => 'required|string|max:150',
            'start_date' => 'required|date|after:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'max_participants' => 'nullable|integer|min:1',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['title', 'trainer_name', 'description', 'location', 'start_date', 'end_date', 'max_participants', 'trainingId', 'isEdit']);
        $this->resetErrorBag();
    }


    public function openModal(): void
    {
        $this->resetFields();
        $this->dispatch('openTrainingModal');
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $training = Training::findOrFail($id);
        $this->trainingId = $training->id;
        $this->title = $training->title;
        $this->trainer_name = $training->trainer_name;
        $this->description = $training->description;
        $this->location = $training->location;
        $this->start_date = $training->start_date->format('Y-m-d\TH:i');
        $this->end_date = $training->end_date->format('Y-m-d\TH:i');
        $this->max_participants = $training->max_participants;
        $this->isEdit = true;

        $this->dispatch('openTrainingModal');
    }

    public function save(): void
    {
        $this->validate();

        Training::updateOrCreate(['id' => $this->trainingId], [
            'title' => $this->title,
            'trainer_name' => $this->trainer_name,
            'description' => $this->description,
            'location' => $this->location,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'max_participants' => $this->max_participants,
        ]);

        $this->dispatch('closeTrainingModal');
        $this->notify('success', $this->isEdit ? 'Formation mise à jour.' : 'Nouvelle formation publiée.');
        $this->resetFields();
    }


    public function delete(): void
    {
        Training::findOrFail($this->trainingId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'La formation a été annulée et supprimée.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.volunteer-training-manager', [
            'trainings' => Training::where(fn ($q) => $q
                ->where('title', 'like', "%{$this->search}%")
                ->orWhere('trainer_name', 'like', "%{$this->search}%"))
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage)
        ])->layout('layouts.admin');
    }
}