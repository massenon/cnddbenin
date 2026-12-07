<div>
    @section('page-title', 'Domaines d\'Intervention')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Site Web</li>
        <li class="breadcrumb-item active">Domaines</li>
    @endsection

    <div class="row">
        <!-- Formulaire (Gauche) col-md-4 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">
                        {{ $isEdit ? 'Modifier le domaine' : 'Ajouter un nouveau domaine' }}
                    </h6>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="mb-3">
                            <label class="form-label">Titre du domaine <span class="text-danger">*</span></label>
                            <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror" placeholder="Ex: Agriculture Durable">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Classe d'icône (Flaticon) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="{{ $icon }}"></i></span>
                                <input type="text" wire:model.live="icon" class="form-control @error('icon') is-invalid @enderror" placeholder="fi-rr-leaf">
                            </div>
                            @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ordre d'affichage</label>
                            <input type="number" wire:model="order" class="form-control @error('order') is-invalid @enderror">
                            @error('order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description <span class="text-danger">*</span></label>
                            <textarea wire:model="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Résumé de l'axe d'intervention..."></textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Image illustrative (Banner) <span class="text-danger">*</span></label>
                            <div class="text-center bg-light p-2 rounded-4 border border-dashed mb-2">
                                @if ($image)
                                    <img src="{{ $image->temporaryUrl() }}" style="max-height: 120px;" class="img-fluid rounded-3">
                                @elseif($existingImage)
                                    <img src="{{ asset('storage/'.$existingImage) }}" style="max-height: 120px;" class="img-fluid rounded-3">
                                @else
                                    <div class="text-muted small p-3"><i class="fi fi-rr-picture fs-1 d-block"></i> Aucun visuel</div>
                                @endif
                            </div>
                            <input type="file" wire:model="image" class="form-control @error('image') is-invalid @enderror">
                            @error('image') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100 shadow" wire:loading.attr="disabled">
                                <span wire:loading.remove><i class="fi fi-rr-disk me-1"></i> Enregistrer et Publier</span>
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
                    <!-- DataTables Headers -->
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
                            <div class="input-group input-group-sm border shadow-none">
                                <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                                <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher un domaine...">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th style="width: 50px;">Ordre</th>
                                    <th>Image</th>
                                    <th>Domaine</th>
                                    <th>Icône</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($domains as $index => $d)
                                    <tr>
                                        <td>#{{ $d->order }}</td>
                                        <td>
                                            <img src="{{ asset('storage/'.$d->image) }}" class="rounded shadow-xs" style="width: 60px; height: 35px; object-fit: cover;">
                                        </td>
                                        <td class="fw-bold text-dark">{{ $d->title }}</td>
                                        <td><i class="{{ $d->icon }} fs-4 text-success"></i></td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button wire:click="edit({{ $d->id }})" class="btn btn-sm btn-icon btn-subtle-primary waves-effect rounded-circle me-1">
                                                    <i class="fi fi-rr-edit"></i>
                                                </button>
                                                <button wire:click="confirmDelete({{ $d->id }})" class="btn btn-sm btn-icon btn-subtle-danger waves-effect rounded-circle">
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

                    <!-- DataTables Footer -->
                    <div class="row align-items-center mt-4">
                        <div class="col-md-6">
                            <p class="text-muted small mb-0">Affichage de {{ $domains->firstItem() ?? 0 }} à {{ $domains->lastItem() ?? 0 }} sur {{ $domains->total() }} domaines</p>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end">
                            {{ $domains->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DE CONFIRMATION DE SUPPRESSION -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle">
                        <i class="fi fi-rr-warning fs-1"></i>
                    </div>
                    <h5>Supprimer ce domaine ?</h5>
                    <p class="text-muted small">Cette action supprimera également le visuel associé.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
