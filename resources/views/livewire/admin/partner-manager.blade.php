<div>
    @section('page-title', 'Gestion des Partenaires')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Réseau CNDD</li>
        <li class="breadcrumb-item active">Partenaires</li>
    @endsection

    <div class="row">
        <!-- Formulaire (Gauche) col-md-4 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom">
                    <h6 class="card-title mb-0">{{ $isEditMode ? 'Modifier le partenaire' : 'Ajouter un partenaire' }}</h6>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="mb-3">
                            <label class="form-label">Nom de l'organisation <span class="text-danger">*</span></label>
                            <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="Ex: PNUD, USAID...">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Type de partenariat <span class="text-danger">*</span></label>
                            <select wire:model="type" class="form-select @error('type') is-invalid @enderror">
                                <option value="technique">Partenaire Technique</option>
                                <option value="financier">Partenaire Financier (Bailleur)</option>
                            </select>
                            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">URL du site web</label>
                            <input type="url" wire:model="link" class="form-control @error('link') is-invalid @enderror" placeholder="https://...">
                            @error('link') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Logo de l'organisation <span class="text-danger">*</span></label>
                            <div class="text-center bg-light p-3 rounded-4 border border-dashed mb-2">
                                @if ($logo)
                                    <img src="{{ $logo->temporaryUrl() }}" style="max-height: 80px;" class="img-fluid">
                                @elseif($existingLogo)
                                    <img src="{{ asset('storage/'.$existingLogo) }}" style="max-height: 80px;" class="img-fluid">
                                @else
                                    <div class="text-muted small"><i class="fi fi-rr-picture fs-24 d-block"></i> Aucun logo</div>
                                @endif
                            </div>
                            <input type="file" wire:model="logo" class="form-control @error('logo') is-invalid @enderror">
                            @error('logo') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            
                            <div wire:loading wire:target="logo" class="text-primary small mt-1">
                                <i class="fa fa-spinner fa-spin me-1"></i> Chargement...
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary waves-effect" wire:loading.attr="disabled">
                                <i class="fi fi-rr-disk me-1"></i> Enregistrer
                            </button>
                            @if($isEditMode)
                                <button type="button" wire:click="resetFields" class="btn btn-light waves-effect">Annuler</button>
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
                            </select>
                            <label class="text-muted">entrées</label>
                        </div>
                        <div class="col-md-8">
                            <div class="input-group input-group-sm rounded-5 shadow-none border">
                                <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                                <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher un partenaire...">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th>Logo</th>
                                    <th>Organisation</th>
                                    <th>Type</th>
                                    <th>Site Web</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($partners as $p)
                                    <tr wire:key="partners-{{ $p->id }}">
                                        <td>
                                            <div class="bg-white p-1 rounded-3 border d-inline-block shadow-xs">
                                                <img src="{{ asset('storage/'.$p->logo) }}" alt="{{ $p->name }}" style="height: 35px; width: 60px; object-fit: contain;">
                                            </div>
                                        </td>
                                        <td class="fw-bold text-dark">{{ $p->name }}</td>
                                        <td>
                                            <span class="badge {{ $p->type === 'financier' ? 'bg-soft-success text-success' : 'bg-soft-info text-info' }} rounded-pill px-3">
                                                {{ strtoupper($p->type) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($p->link)
                                                <a href="{{ $p->link }}" target="_blank" class="text-primary small fw-medium"><i class="fi fi-rr-external-link me-1"></i> Visiter</a>
                                            @else
                                                <span class="text-muted small italic">N/A</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button wire:click="edit({{ $p->id }})" class="btn btn-sm btn-icon btn-subtle-primary waves-effect rounded-circle me-1">
                                                    <i class="fi fi-rr-edit"></i>
                                                </button>
                                                <button wire:click="confirmDelete({{ $p->id }})" class="btn btn-sm btn-icon btn-subtle-danger waves-effect rounded-circle">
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
                            <p class="text-muted small mb-0">Affichage de {{ $partners->firstItem() ?? 0 }} à {{ $partners->lastItem() ?? 0 }} sur {{ $partners->total() }} partenaires</p>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end">
                            {{ $partners->links() }}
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
                    <i class="fi fi-rr-warning text-danger fs-1"></i>
                    <h5 class="mt-3">Supprimer ?</h5>
                    <p class="text-muted small">Cette action est irréversible et supprimera également le logo.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
