<div>
    @section('page-title', 'Départements')
    @section('breadcrumb')
        <li class="breadcrumb-item active">RH</li>
        <li class="breadcrumb-item active">Départements</li>
    @endsection
<div class="row">
    <!-- Formulaire (Gauche) col-md-4 -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-transparent border-bottom py-3">
                <h6 class="card-title mb-0">{{ $isEdit ? 'Modifier le département' : 'Ajouter un département' }}</h6>
            </div>
            <div class="card-body">
                <form wire:submit.prevent="save">
                    <div class="mb-3">
                        <label class="form-label">Nom du département <span class="text-danger">*</span></label>
                        <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="Ex: Programmes & Impact">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Branche / Site <span class="text-danger">*</span></label>
                        <select wire:model="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                            <option value="">Choisir un site...</option>
                            @foreach($branches as $b) <option value="{{ $b->id }}">{{ $b->name }}</option> @endforeach
                        </select>
                        @error('branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea wire:model="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" wire:model="status" id="deptStatus">
                        <label class="form-check-label" for="deptStatus">Département actif</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 shadow" wire:loading.attr="disabled">
                            <span wire:loading.remove><i class="fi fi-rr-disk me-1"></i> Enregistrer</span>
                            <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Traitement...</span>
                        </button>
                        @if($isEdit)
                            <button type="button" wire:click="resetFields" class="btn btn-soft-secondary w-100">Annuler</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Table (Droite) col-md-8 -->
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="row mb-3 align-items-center">
                    <div class="col-md-4 d-flex align-items-center gap-2">
                        <label class="mb-0 text-muted small">Afficher</label>
                        <select wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                        <label class="text-muted">entrées</label>
                    </div>
                    <div class="col-md-8 text-end">
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control form-control-sm d-inline-block w-50 rounded-5" placeholder="Chercher un département...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle border-top">
                        <thead class="bg-light bg-opacity-50">
                            <tr>
                                <th>Département</th>
                                <th>Branche</th>
                                <th>Statut</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($departments as $d)
                                <tr wire:key="departments-{{ $d->id }}">
                                    <td class="fw-bold text-dark">{{ $d->name }}</td>
                                    <td><span class="badge badge-subtle-primary">{{ $d->branch->name }}</span></td>
                                    <td><span class="badge {{ $d->status ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">{{ $d->status ? 'Actif' : 'Inactif' }}</span></td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button wire:click="edit({{ $d->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                            <button wire:click="confirmDelete({{ $d->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                <div class="mt-4">{{ $departments->links() }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Delete -->
<div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1" data-reset="resetFields"><div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content text-center p-4"><div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle"><i class="fi fi-rr-warning fs-1"></i></div><h5>Supprimer ?</h5><p class="small text-muted">Cette action est irréversible.</p><div class="d-flex gap-2 mt-4"><button class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button><button wire:click="delete" class="btn btn-danger btn-sm w-100">Confirmer</button></div></div></div></div>
</div>
