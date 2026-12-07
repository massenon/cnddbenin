<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Candidate;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion des Candidats - CNDD ONG')]
#[Layout('layouts.admin')]
class CandidateList extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'selectedCandidateId';

    /** Colonnes triables (liste blanche utilisee par sortBy()). */
    protected array $sortableFields = ['created_at', 'full_name'];

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'created_at';
    #[Locked] public string $sortDirection = 'desc';

    public ?int $selectedCandidateId = null;
    public $selectedCandidate = null; // Pour la vue modale


    public function showCandidate(int $id): void
    {
        // On charge le candidat avec toutes ses relations (éducations, expériences)
        $this->selectedCandidate = Candidate::with(['jobPost', 'educations', 'experiences'])->findOrFail($id);
        $this->selectedCandidateId = $id;
        $this->dispatch('openViewModal');
    }

    public function updateStatus(int $id, string $status): void
    {
        Candidate::findOrFail($id)->update(['status' => $status]);
        $this->notify('success', 'Statut de candidature mis à jour.');
        
        // Si la modale est ouverte, on rafraîchit l'objet sélectionné
        if($this->selectedCandidate && $this->selectedCandidate->id === $id){
            $this->selectedCandidate = Candidate::findOrFail($id);
        }
    }


    public function delete(): void
    {
        $candidate = Candidate::findOrFail($this->selectedCandidateId);
        // Suppression des fichiers physiques si nécessaire ici
        $candidate->delete();

        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Candidature supprimée.');
    }

    public function render()
    {
        $candidates = Candidate::with('jobPost')
            ->where(fn($q) => 
                $q->where('full_name', 'like', "%{$this->search}%")
                  ->orWhere('email', 'like', "%{$this->search}%")
                  ->orWhereHas('jobPost', fn($sub) => $sub->where('title', 'like', "%{$this->search}%"))
            )
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.candidate-list', [
            'candidates' => $candidates
        ])->layout('layouts.admin');
    }
}