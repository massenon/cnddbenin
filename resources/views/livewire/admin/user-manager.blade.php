<div>
    @section('page-title', 'Utilisateurs et rôles')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Administration</li>
        <li class="breadcrumb-item active">Utilisateurs</li>
    @endsection

    <div class="row">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">{{ $isEdit ? 'Modifier le compte' : 'Nouveau compte' }}</h6>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="save" novalidate autocomplete="off">
                        <div class="mb-3">
                            <label class="form-label" for="uName">Nom complet <span class="text-danger">*</span></label>
                            <input id="uName" type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" autocomplete="off">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="uEmail">Adresse e-mail <span class="text-danger">*</span></label>
                            <input id="uEmail" type="email" wire:model="email" class="form-control @error('email') is-invalid @enderror" autocomplete="off">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="uRole">Rôle <span class="text-danger">*</span></label>
                            <select id="uRole" wire:model="role" class="form-select @error('role') is-invalid @enderror">
                                @foreach($roles as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Administrateur : tout. Responsable : RH, recrutement, communication. Équipe / coordinateur : contenu et terrain.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="uMember">Fiche du personnel liée</label>
                            <select id="uMember" wire:model="team_member_id" class="form-select @error('team_member_id') is-invalid @enderror">
                                <option value="">— Aucune —</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->full_name }}</option>
                                @endforeach
                            </select>
                            @error('team_member_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="uPassword">{{ $isEdit ? 'Nouveau mot de passe' : 'Mot de passe' }} @unless($isEdit)<span class="text-danger">*</span>@endunless</label>
                            <input id="uPassword" type="password" wire:model="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                            <div class="form-text">{{ $isEdit ? 'Laissez vide pour conserver le mot de passe actuel. ' : '' }}10 caractères minimum, avec lettres et chiffres.</div>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" wire:model="status" id="uStatus">
                            <label class="form-check-label" for="uStatus">Compte actif</label>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled" wire:target="save">
                                <span wire:loading.remove wire:target="save"><i class="fi fi-rr-disk me-1"></i> Enregistrer</span>
                                <span wire:loading wire:target="save"><i class="fi fi-rr-spinner animate-spin me-1"></i> Enregistrement…</span>
                            </button>
                            @if($isEdit)
                                <button type="button" wire:click="resetFields" class="btn btn-soft-secondary w-100">Annuler</button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="row g-2 mb-3 align-items-center">
                        <div class="col-md-3 d-flex align-items-center gap-2">
                            <label class="mb-0 text-muted small" for="uPerPage">Afficher</label>
                            <select id="uPerPage" wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                                <option value="10">10</option><option value="25">25</option><option value="50">50</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select wire:model.live="filter" class="form-select form-select-sm" aria-label="Filtrer par rôle">
                                <option value="">Tous les rôles</option>
                                @foreach($roles as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <div class="input-group input-group-sm rounded-5 border">
                                <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted" aria-hidden="true"></i></span>
                                <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Nom ou e-mail…" aria-label="Rechercher un utilisateur">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th class="sortable" wire:click="sortBy('name')">Utilisateur @include('partials.admin.sort-icon', ['field' => 'name'])</th>
                                    <th class="sortable" wire:click="sortBy('role')">Rôle @include('partials.admin.sort-icon', ['field' => 'role'])</th>
                                    <th>Statut</th>
                                    <th class="sortable" wire:click="sortBy('last_login_at')">Dernière connexion @include('partials.admin.sort-icon', ['field' => 'last_login_at'])</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                    <tr wire:key="user-{{ $user->id }}">
                                        <td>
                                            <div class="fw-semibold">{{ $user->name }} @if($user->id === auth()->id())<span class="badge bg-soft-primary text-primary">vous</span>@endif</div>
                                            <div class="text-muted small">{{ $user->email }}</div>
                                        </td>
                                        <td><span class="badge badge-subtle-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'manager' ? 'primary' : 'secondary') }}">{{ $roles[$user->role] ?? $user->role }}</span></td>
                                        <td>
                                            <button type="button" wire:click="toggleStatus({{ $user->id }})" class="btn btn-sm border-0 p-0" aria-label="Activer ou suspendre le compte" @disabled($user->id === auth()->id())>
                                                <span class="badge rounded-pill px-3 {{ $user->status ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">{{ $user->status ? 'Actif' : 'Suspendu' }}</span>
                                            </button>
                                        </td>
                                        <td class="small text-muted">{{ $user->last_login_at?->format('d/m/Y H:i') ?? 'Jamais' }}</td>
                                        <td class="text-center">
                                            <button wire:click="edit({{ $user->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1" aria-label="Modifier"><i class="fi fi-rr-edit"></i></button>
                                            @if($user->id !== auth()->id())
                                                <button wire:click="confirmDelete({{ $user->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle" aria-label="Supprimer"><i class="fi fi-rr-trash"></i></button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center py-5 text-muted">Aucun utilisateur trouvé.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="row align-items-center mt-4">
                        <div class="col-md-6"><p class="text-muted small mb-0">Affichage de {{ $users->firstItem() ?? 0 }} à {{ $users->lastItem() ?? 0 }} sur {{ $users->total() }} comptes</p></div>
                        <div class="col-md-6 d-flex justify-content-end">{{ $users->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.admin.delete-modal', ['text' => 'Le compte sera supprimé définitivement. Pour garder l\'historique, préférez le suspendre.'])
</div>
