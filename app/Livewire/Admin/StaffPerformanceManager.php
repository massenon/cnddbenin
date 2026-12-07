<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\StaffPerformance;
use App\Models\TeamMember;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion du Staff Performance- CNDD ONG')]
#[Layout('layouts.admin')]
class StaffPerformanceManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'performanceId';

    protected $paginationTheme = 'bootstrap';

    // State Table
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'review_date';
    #[Locked] public string $sortDirection = 'desc';

    // Propriétés Formulaire
    public ?int $performanceId = null;
    public ?int $team_member_id = null;
    public string $goal_title = '';
    public string $description = '';
    public int $progress = 0;
    public int $rating = 3;
    public string $status = 'En cours';
    public string $review_date = '';

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'team_member_id' => 'required|exists:team_members,id',
            'goal_title' => 'required|string|min:5|max:150',
            'description' => 'nullable|string',
            'progress' => 'required|integer|min:0|max:100',
            'rating' => 'required|integer|min:1|max:5',
            'status' => 'required|in:En cours,Atteint,Non atteint,Reporté',
            'review_date' => 'required|date',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['team_member_id', 'goal_title', 'description', 'progress', 'rating', 'status', 'review_date', 'performanceId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->review_date = date('Y-m-d');
        $this->dispatch('openPerfModal');
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $perf = StaffPerformance::findOrFail($id);
        $this->performanceId = $perf->id;
        $this->team_member_id = $perf->team_member_id;
        $this->goal_title = $perf->goal_title;
        $this->description = $perf->description ?? '';
        $this->progress = $perf->progress;
        $this->rating = $perf->rating;
        $this->status = $perf->status;
        $this->review_date = $perf->review_date->format('Y-m-d');
        $this->isEdit = true;

        $this->dispatch('openPerfModal');
    }

    public function save(): void
    {
        $this->validate();

        StaffPerformance::updateOrCreate(['id' => $this->performanceId], [
            'team_member_id' => $this->team_member_id,
            'goal_title' => $this->goal_title,
            'description' => $this->description,
            'progress' => $this->progress,
            'rating' => $this->rating,
            'status' => $this->status,
            'review_date' => $this->review_date,
        ]);

        $this->dispatch('closePerfModal');
        $this->notify('success', $this->isEdit ? 'Évaluation mise à jour.' : 'Objectif de performance enregistré.');
        $this->resetFields();
    }


    public function delete(): void
    {
        StaffPerformance::findOrFail($this->performanceId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Entrée supprimée.');
    }

    public function render()
    {
        return view('livewire.admin.staff-performance-manager', [
            'performances' => StaffPerformance::with('member')
                ->where(fn ($q) => $q
                    ->whereHas('member', fn($q) => $q->where('full_name', 'like', "%{$this->search}%"))
                    ->orWhere('goal_title', 'like', "%{$this->search}%"))
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage),
            'staff' => TeamMember::orderBy('full_name')->get()
        ])->layout('layouts.admin');
    }
}