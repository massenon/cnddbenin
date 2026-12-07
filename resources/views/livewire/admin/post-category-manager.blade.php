<div>
    @section('page-title', 'Catégories d\'Actualités')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Communication</li>
        <li class="breadcrumb-item active">Catégories Blog</li>
    @endsection

    <div class="row">
        <!-- Formulaire (Gauche) col-md-4 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">
                        {{ $isEdit ? 'Modifier la catégorie' : 'Ajouter une nouvelle catégorie' }}
                    </h6>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nom de la catégorie <span class="text-danger">*</span></label>
                            <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="Ex: Communiqués de presse">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Description courte</label>
                            <textarea wire:model="description" class="form-control @error('description') is-invalid @enderror" rows="4" placeholder="À quoi sert cette catégorie ?"></textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex flex-column gap-2">
                            <button type="submit" class="btn btn-primary w-100 shadow" wire:loading.attr="disabled">
                                <span wire:loading.remove><i class="fi fi-rr-disk me-1"></i> Enregistrer et Publier</span>
                                <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Traitement...</span>
                            </button>
                            
                            @if($isEdit)
                                <button type="button" wire:click="resetFields" class="btn btn-soft-secondary w-100">
                                    <i class="fi fi-rr-cross-circle me-1"></i> Annuler l'édition
                                </button>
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
                    <!-- DataTables Headers (Show entries & Search) -->
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label class="mb-0 text-muted small">Afficher</label>
                            <select wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <div class="input-group input-group-sm rounded-5 border shadow-none">
                                <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                                <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Chercher une catégorie...">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Nom de la catégorie</th>
                                    <th>Description</th>
                                    <th>Slug</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $index => $cat)
                                    <tr>
                                        <td>{{ $categories->firstItem() + $index }}</td>
                                        <td><div class="fw-bold text-dark">{{ $cat->name }}</div></td>
                                        <td class="text-muted small">{{ Str::limit($cat->description, 50) ?: 'Aucune description' }}</td>
                                        <td><code class="text-primary small">{{ $cat->slug }}</code></td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button wire:click="edit({{ $cat->id }})" class="btn btn-sm btn-icon btn-subtle-primary waves-effect rounded-circle me-1" title="Modifier">
                                                    <i class="fi fi-rr-edit"></i>
                                                </button>
                                                <button wire:click="confirmDelete({{ $cat->id }})" class="btn btn-sm btn-icon btn-subtle-danger waves-effect rounded-circle" title="Supprimer">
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
                            <p class="text-muted small mb-0">Affichage de {{ $categories->firstItem() ?? 0 }} à {{ $categories->lastItem() ?? 0 }} sur {{ $categories->total() }} catégories</p>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end">
                            {{ $categories->links() }}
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
                    <h5 class="fw-bold">Supprimer ?</h5>
                    <p class="text-muted small">Les articles liés ne seront plus catégorisés.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
