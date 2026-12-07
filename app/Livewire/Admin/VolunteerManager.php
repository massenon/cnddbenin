<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\Volunteer;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Layout;

#[Title('Gestion des Volontaires - CNDD ONG')]
#[Layout('layouts.admin')]
class VolunteerManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'volunteerId';

    /** Colonnes triables (liste blanche utilisee par sortBy()). */
    protected array $sortableFields = ['full_name', 'joined_at', 'created_at'];

    protected $paginationTheme = 'bootstrap';

    // DataTables States
    #[Url] public string $search = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'created_at';
    #[Locked] public string $sortDirection = 'desc';

    // Propriétés du Formulaire
    public ?int $volunteerId = null;
    public string $full_name = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public string $skills = '';
    public string $status = 'en_attente';
    public string $joined_at = '';

    public bool $isEdit = false;

    protected function rules(): array
    {
        return [
            'full_name' => 'required|string|min:3|max:100',
            'email' => 'required|email|unique:volunteers,email,' . $this->volunteerId,
            'phone' => 'required|string|min:8',
            'address' => 'nullable|string|max:255',
            'skills' => 'nullable|string|max:500',
            'status' => 'required|in:en_attente,actif,inactif',
            'joined_at' => 'required|date',
        ];
    }


    public function resetFields(): void
    {
        $this->reset(['full_name', 'email', 'phone', 'address', 'skills', 'status', 'joined_at', 'volunteerId', 'isEdit']);
        $this->resetErrorBag();
    }

    public function openModal(): void
    {
        $this->resetFields();
        $this->joined_at = date('Y-m-d');
        $this->dispatch('openVolunteerModal');
    }

    public function edit(int $id): void
    {
        $this->resetErrorBag();
        $v = Volunteer::findOrFail($id);
        $this->volunteerId = $v->id;
        $this->full_name = $v->full_name;
        $this->email = $v->email;
        $this->phone = $v->phone;
        $this->address = $v->address ?? '';
        $this->skills = $v->skills ?? '';
        $this->status = $v->status;
        $this->joined_at = Carbon::parse($v->joined_at)->format('Y-m-d');
        $this->isEdit = true;

        $this->dispatch('openVolunteerModal');
    }

    public function save(): void
    {
        $this->validate();

        Volunteer::updateOrCreate(['id' => $this->volunteerId], [
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'skills' => $this->skills,
            'status' => $this->status,
            'joined_at' => $this->joined_at,
        ]);

        $this->dispatch('closeVolunteerModal');
        $this->notify('success', $this->isEdit ? 'Profil mis à jour.' : 'Nouveau volontaire enregistré.');
        $this->resetFields();
    }


    public function delete(): void
    {
        Volunteer::findOrFail($this->volunteerId)->delete();
        $this->dispatch('hideDeleteModal');
        $this->notify('success', 'Volontaire supprimé avec succès.');
        $this->resetFields();
    }

    public function render()
    {
        return view('livewire.admin.volunteer-manager', [
            'volunteers' => Volunteer::where(fn ($q) => $q
                ->where('full_name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%"))
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage)
        ])->layout('layouts.admin');
    }
}