<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\{NotifiesAdmin, WithAdminTable, WithDeleteConfirmation};
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Comptes de l'espace admin et attribution des rôles (réservé aux administrateurs : route « role:admin »).
 */
#[Title('Utilisateurs et rôles - CNDD ONG')]
#[Layout('layouts.admin')]
class UserManager extends Component
{
    use WithPagination;
    use WithAdminTable, NotifiesAdmin, WithDeleteConfirmation;

    protected const DELETE_PROPERTY = 'userId';

    protected $paginationTheme = 'bootstrap';

    /** Colonnes triables (liste blanche utilisée par sortBy()). */
    protected array $sortableFields = ['name', 'email', 'role', 'last_login_at', 'created_at'];

    #[Url] public string $search = '';
    #[Url] public string $filter = '';
    public int $perPage = 10;
    #[Locked] public string $sortField = 'created_at';
    #[Locked] public string $sortDirection = 'desc';

    // Formulaire
    #[Locked] public ?int $userId = null;
    public string $name = '';
    public string $email = '';
    public string $role = 'staff';
    public bool $status = true;
    public ?int $team_member_id = null;
    public string $password = '';
    public bool $isEdit = false;

    public function boot(): void
    {
        // Défense en profondeur : même si la route est mal protégée, aucune action sans rôle admin.
        abort_unless(auth()->user()?->hasRole('admin'), 403);
    }

    protected function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:100',
            'email' => ['required', 'email:rfc', 'max:150', Rule::unique('users', 'email')->ignore($this->userId)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'status' => 'boolean',
            'team_member_id' => 'nullable|exists:team_members,id',
            'password' => [
                $this->isEdit ? 'nullable' : 'required',
                Password::min(10)->letters()->numbers(),
            ],
        ];
    }

    protected function messages(): array
    {
        return [
            'email.unique' => 'Cette adresse est déjà utilisée par un autre compte.',
            'password.required' => 'Définissez un mot de passe pour ce nouveau compte.',
        ];
    }

    public function resetFields(): void
    {
        $this->reset(['userId', 'name', 'email', 'role', 'status', 'team_member_id', 'password', 'isEdit']);
        $this->resetErrorBag();
    }

    public function edit(int $id): void
    {
        $this->resetFields();
        $user = User::findOrFail($id);
        $this->userId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->status = (bool) $user->status;
        $this->team_member_id = $user->team_member_id;
        $this->isEdit = true;
    }

    public function save(): void
    {
        $data = $this->validate();

        if ($this->isEdit) {
            $user = User::findOrFail($this->userId);

            // On ne peut ni se rétrograder ni se suspendre soi-même (risque de se verrouiller hors de l'admin).
            if ($user->id === auth()->id() && ($data['role'] !== $user->role || !$data['status'])) {
                $this->addError('role', 'Vous ne pouvez pas modifier votre propre rôle ni suspendre votre propre compte.');
                return;
            }

            // Toujours conserver au moins un administrateur actif.
            if ($user->isAdmin() && $user->status && ($data['role'] !== 'admin' || !$data['status']) && $this->activeAdmins($user->id) === 0) {
                $this->addError('role', 'Il doit rester au moins un administrateur actif.');
                return;
            }
        } else {
            $user = new User();
        }

        $user->fill([
            'name' => trim($data['name']),
            'email' => mb_strtolower(trim($data['email'])),
            'role' => $data['role'],
            'status' => $data['status'],
            'team_member_id' => $data['team_member_id'] ?: null,
        ]);

        if ($data['password'] !== '') {
            $user->password = $data['password']; // haché par le cast « hashed »
        }

        $user->save();

        $this->notifySuccess($this->isEdit ? 'Compte mis à jour.' : 'Compte créé.');
        $this->resetFields();
    }

    public function toggleStatus(int $id): void
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            $this->notifyError('Vous ne pouvez pas suspendre votre propre compte.');
            return;
        }
        if ($user->isAdmin() && $user->status && $this->activeAdmins($user->id) === 0) {
            $this->notifyError('Il doit rester au moins un administrateur actif.');
            return;
        }

        $user->update(['status' => !$user->status]);
        $this->notifySuccess($user->status ? 'Compte réactivé.' : 'Compte suspendu.');
    }

    public function delete(): void
    {
        $user = User::findOrFail($this->userId);

        if ($user->id === auth()->id()) {
            $this->notifyError('Vous ne pouvez pas supprimer votre propre compte.');
        } elseif ($user->isAdmin() && $user->status && $this->activeAdmins($user->id) === 0) {
            $this->notifyError('Il doit rester au moins un administrateur actif.');
        } else {
            try {
                $user->delete();
                $this->notifySuccess('Compte supprimé.');
            } catch (QueryException $e) {
                report($e);
                $this->notifyError('Ce compte est référencé ailleurs : suspendez-le plutôt que de le supprimer.');
            }
        }

        $this->dispatch('hideDeleteModal');
        $this->resetFields();
    }

    /** Nombre d'administrateurs actifs, hors le compte indiqué. */
    protected function activeAdmins(int $exceptId): int
    {
        return User::where('role', 'admin')->where('status', true)->where('id', '!=', $exceptId)->count();
    }

    public function render()
    {
        $term = trim($this->search);

        return view('livewire.admin.user-manager', [
            'users' => User::with('teamMember')
                ->when($term !== '', fn ($q) => $q->where(fn ($w) => $w
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")))
                ->when(array_key_exists($this->filter, User::ROLES), fn ($q) => $q->where('role', $this->filter))
                ->orderBy($this->sortField, $this->sortDirection)
                ->paginate($this->perPage),
            'members' => TeamMember::orderBy('full_name')->get(['id', 'full_name']),
            'roles' => User::ROLES,
        ])->layout('layouts.admin');
    }
}
