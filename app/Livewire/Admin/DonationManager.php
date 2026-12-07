<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Donation;
use App\Models\Project;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;

#[Title('Gestion des donations - CNDD ONG')]
#[Layout('layouts.admin')]
class DonationManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'donationId';

    /** Colonnes triables (liste blanche utilisee par sortBy()). */
    protected array $sortableFields = ['created_at'];

    protected $paginationTheme = 'bootstrap';

    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'created_at';
    #[Locked] public string $sortDirection = 'desc';

    // Propriétés pour la vue détaillée / modification
    public ?int $donationId = null;
    public string $status = 'en_attente';


    public function updateStatus(int $id, string $newStatus): void
    {
        Donation::findOrFail($id)->update(['status' => $newStatus]);
        $this->notify('success', 'Le statut de la donation a été mis à jour.');
    }


    public function delete(): void
    {
        Donation::findOrFail($this->donationId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Enregistrement supprimé.');
    }

    public function render()
    {
        $donations = Donation::with('project')
            ->where(fn($q) => 
                $q->where('donor_name', 'like', "%{$this->search}%")
                  ->orWhere('donor_email', 'like', "%{$this->search}%")
                  ->orWhere('transaction_id', 'like', "%{$this->search}%")
            )
            ->orderBy($this->sortField, $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.admin.donation-manager', [
            'donations' => $donations,
            'totalCollected' => Donation::where('status', 'valide')->sum('amount'),
        ])->layout('layouts.admin');
    }
}