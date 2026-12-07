<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Interview;
use App\Models\Candidate;
use App\Models\TeamMember;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion des Entretiens - CNDD ONG')]
#[Layout('layouts.admin')]
class InterviewManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'interviewId';

    /** Colonnes triables (liste blanche utilisee par sortBy()). */
    protected array $sortableFields = ['scheduled_at'];

    protected $paginationTheme = 'bootstrap';

    // State Table
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'scheduled_at';
    #[Locked] public string $sortDirection = 'desc';

    // Propriétés Formulaire
    public ?int $interviewId = null;
    public ?int $candidate_id = null;
    public ?int $interviewer_id = null;
    public string $scheduled_at = '';
    public string $round_name = 'Technique';
    public string $status = 'scheduled';
    public string $feedback = '';
    public int $score = 0;

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'candidate_id' => 'required|exists:candidates,id',
            'interviewer_id' => 'required|exists:team_members,id',
            'scheduled_at' => 'required|date|after:today',
            'round_name' => 'required|string|max:100',
            'status' => 'required|in:scheduled,completed,cancelled',
            'feedback' => 'nullable|string|max:1000',
            'score' => 'nullable|integer|min:0|max:100',
        ];
    }


    public function resetFields(): void
    {
        $this->reset(['candidate_id', 'interviewer_id', 'scheduled_at', 'round_name', 'status', 'feedback', 'score', 'interviewId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->dispatch('openInterviewModal');
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $interview = Interview::findOrFail($id);
        $this->interviewId = $interview->id;
        $this->candidate_id = $interview->candidate_id;
        $this->interviewer_id = $interview->interviewer_id;
        $this->scheduled_at = $interview->scheduled_at->format('Y-m-d\TH:i');
        $this->round_name = $interview->round_name;
        $this->status = $interview->status;
        $this->feedback = $interview->feedback ?? '';
        $this->score = (int) $interview->score;
        $this->isEdit = true;

        $this->dispatch('openInterviewModal');
    }

    public function save(): void
    {
        $this->validate();

        Interview::updateOrCreate(['id' => $this->interviewId], [
            'candidate_id' => $this->candidate_id,
            'interviewer_id' => $this->interviewer_id,
            'scheduled_at' => $this->scheduled_at,
            'round_name' => $this->round_name,
            'status' => $this->status,
            'feedback' => $this->feedback,
            'score' => $this->score,
        ]);

        $this->dispatch('closeInterviewModal');
        $this->notify('success', $this->isEdit ? 'Entretien mis à jour.' : 'Entretien planifié avec succès.');
        $this->resetFields();
    }


    public function delete(): void
    {
        Interview::findOrFail($this->interviewId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Entretien annulé et supprimé.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.interview-manager', [
            'interviews' => Interview::with(['candidate', 'interviewer'])
                ->whereHas('candidate', fn($q) => $q->where('full_name', 'like', "%{$this->search}%"))
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage),
            'candidates' => Candidate::whereIn('status', ['applied', 'screening', 'interview'])->get(),
            'staff' => TeamMember::where('status', 'Active')->get()
        ])->layout('layouts.admin');
    }
}