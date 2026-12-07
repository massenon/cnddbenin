<div>
    @section('page-title', 'Gestion des Branches')
    @section('breadcrumb')
        <li class="breadcrumb-item active">RH</li>
        <li class="breadcrumb-item active">Branches</li>
    @endsection
<div class="row">
    <!-- Formulaire (Gauche) -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-bottom py-3">
                <h6 class="card-title mb-0">{{ $isEdit ? 'Modifier la branche' : 'Ajouter une nouvelle branche' }}</h6>
            </div>
            <div class="card-body">
                <form wire:submit.prevent="save">
                    <div class="mb-3">
                        <label class="form-label">Nom du site <span class="text-danger">*</span></label>
                        <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="Ex: Bureau National Cotonou">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email de contact</label>
                        <input type="email" wire:model="email" class="form-control @error('email') is-invalid @enderror">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Téléphone</label>
                        <input type="text" wire:model="phone" class="form-control @error('phone') is-invalid @enderror">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ville</label>
                        <input type="text" wire:model="city" class="form-control @error('city') is-invalid @enderror">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Adresse physique</label>
                        <textarea wire:model="address" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" wire:model="status" id="bStatus">
                        <label class="form-check-label" for="bStatus">Branche active</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 shadow" wire:loading.attr="disabled">
                            <span wire:loading.remove><i class="fi fi-rr-disk me-1"></i> Enregistrer</span>
                            <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>...</span>
                        </button>
                        @if($isEdit)
                            <button type="button" wire:click="resetFields" class="btn btn-soft-secondary w-100">Annuler</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                        <div class="row mb-3 align-items-center">
                                <div class="col-md-4 d-flex align-items-center gap-2">
                            <label class="mb-0 text-muted small">Afficher</label>
                            <select wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                                <option value="10">10</option>
                                <option value="25">25</option>
                            </select>
                            <label class="text-muted">entrées</label>
                        </div>

                        <div class="col-md-8 text-end">
                            <input type="search" wire:model.live.debounce.300ms="search" class="form-control form-control-sm d-inline-block w-50 rounded-5" placeholder="Chercher une branche...">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th>Nom du Site</th>
                                    <th>Contact</th>
                                    <th>Localisation</th>
                                    <th>Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($branches as $b)
                                    <tr wire:key="branches-{{ $b->id }}">
                                        <td class="fw-bold text-dark">{{ $b->name }}</td>
                                        <td class="small">{{ $b->email }}<br>{{ $b->phone }}</td>
                                        <td>{{ $b->city }}</td>
                                        <td>
                                            <span class="badge {{ $b->status ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">
                                                {{ $b->status ? 'Actif' : 'Inactif' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button wire:click="edit({{ $b->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1">
                                                    <i class="fi fi-rr-edit"></i>
                                                </button>
                                                <button wire:click="confirmDelete({{ $b->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle">
                                                    <i class="fi fi-rr-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <i class="fi fi-rr-search mx-auto mb-2 d-block text-muted" style="font-size: 2rem;"></i>
                                            <span class="text-muted">Aucune donnée enregistrée.</span>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- DataTables Footer (Info & Pagination) -->
                    <div class="row align-items-center mt-4">
                        <div class="col-md-6">
                            <p class="text-muted small mb-0">
                                Affichage de {{ $branches->firstItem() ?? 0 }} à {{ $branches->lastItem() ?? 0 }} sur {{ $branches->total() }} branches
                            </p>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end">
                            {{ $branches->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Delete -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4">
                <h5>Supprimer ?</h5>
                <p class="small text-muted">Cette action est irréversible.</p>
                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-light w-100" data-bs-dismiss="modal">Non</button>
                    <button wire:click="delete" class="btn btn-danger w-100">Oui</button>
                </div>
            </div>
        </div>
    </div>
</div>
