<div>
    @section('page-title', 'Bibliothèque Administrative')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Administration</li>
        <li class="breadcrumb-item active">Documents</li>
    @endsection

    <!-- GXON Style Stats -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card bg-info bg-opacity-05 border-0 shadow-none rounded-4">
                <div class="card-body text-center">
                    <i class="fi fi-rr-file-pdf fs-2 text-info mb-2 d-block"></i>
                    <h3 class="mb-0">{{ \App\Models\Document::count() }}</h3>
                    <small class="text-muted">Total Documents</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-success bg-opacity-05 border-0 shadow-none rounded-4">
                <div class="card-body text-center">
                    <i class="fi fi-rr-eye fs-2 text-success mb-2 d-block"></i>
                    <h3 class="mb-0">{{ \App\Models\Document::where('is_public', true)->count() }}</h3>
                    <small class="text-muted">Documents Publics</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Documents & Rapports Officiels</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 px-3 shadow-sm">
                <i class="fi fi-rr-upload me-1"></i> Nouveau Document
            </button>
        </div>
        <div class="card-body">
            <!-- DataTables Header UI -->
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
                <div class="col-md-8">
                    <div class="input-group input-group-sm rounded-5 border shadow-none">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher par titre ou type...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th>Format</th>
                            <th class="sortable" wire:click="sortBy('title')">Titre du document @include('partials.admin.sort-icon', ['field' => 'title'])</th>
                            <th>Catégorie</th>
                            <th>Visibilité</th>
                            <th class="sortable" wire:click="sortBy('created_at')">Date Ajout @include('partials.admin.sort-icon', ['field' => 'created_at'])</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $doc)
                            <tr wire:key="documents-{{ $doc->id }}">
                                <td class="text-center">
                                    @php $ext = pathinfo($doc->file_path, PATHINFO_EXTENSION); @endphp
                                    @if($ext == 'pdf')
                                        <i class="fi fi-rr-file-pdf text-danger fs-3"></i>
                                    @elseif(in_array($ext, ['jpg', 'png']))
                                        <i class="fi fi-rr-picture text-info fs-3"></i>
                                    @else
                                        <i class="fi fi-rr-document text-primary fs-3"></i>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark small">{{ $doc->title }}</div>
                                    <small class="text-muted">{{ basename($doc->file_path) }}</small>
                                </td>
                                <td><span class="badge badge-subtle-secondary">{{ $doc->type }}</span></td>
                                <td>
                                    @if($doc->is_public)
                                        <span class="badge bg-soft-success text-success rounded-pill px-3"><i class="fi fi-rr-world me-1"></i> PUBLIC</span>
                                    @else
                                        <span class="badge bg-soft-dark text-dark rounded-pill px-3"><i class="fi fi-rr-lock me-1"></i> INTERNE</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $doc->created_at->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.files.private', ['path' => $doc->file_path]) }}" target="_blank" class="btn btn-sm btn-icon btn-subtle-info rounded-circle me-1">
                                            <i class="fi fi-rr-download"></i>
                                        </a>
                                        <button wire:click="edit({{ $doc->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1">
                                            <i class="fi fi-rr-edit"></i>
                                        </button>
                                        <button wire:click="confirmDelete({{ $doc->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle">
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

            <!-- DataTables Footer UI -->
            <div class="row align-items-center mt-4">
                <div class="col-md-6">
                    <p class="text-muted small mb-0">Affichage de {{ $documents->firstItem() ?? 0 }} à {{ $documents->lastItem() ?? 0 }} sur {{ $documents->total() }} entrées</p>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    {{ $documents->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD DOCUMENT -->
    <div wire:ignore.self class="modal fade" id="documentModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title"><i class="fi fi-rr-file-add me-2"></i> {{ $isEdit ? 'Modifier le document' : 'Archiver un document' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Nom / Titre du document <span class="text-danger">*</span></label>
                            <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror" placeholder="Ex: Plan Stratégique 2024-2026">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Catégorie <span class="text-danger">*</span></label>
                            <select wire:model="type" class="form-select @error('type') is-invalid @enderror">
                                <option value="Rapport Annuel">Rapport Annuel</option>
                                <option value="Note de Service">Note de Service</option>
                                <option value="Bilan Financier">Bilan Financier</option>
                                <option value="Statuts & Règlement">Statuts & Règlement</option>
                                <option value="Convention">Convention / Partenariat</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Fichier (PDF, JPG, PNG) <span class="text-danger">*</span></label>
                            @if($existingFile)
                                <div class="alert alert-soft-info py-2 small mb-2"><i class="fi fi-rr-check-circle"></i> Fichier actuel : {{ basename($existingFile) }}</div>
                            @endif
                            <input type="file" wire:model="file" class="form-control @error('file') is-invalid @enderror">
                            <small class="text-muted">Max 10Mo.</small>
                            @error('file') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch card-radio">
                                <input class="form-check-input" type="checkbox" wire:model="is_public" id="isPublic">
                                <label class="form-check-label" for="isPublic">
                                    <strong>Rendre ce document public</strong><br>
                                    <small class="text-muted">Il sera visible par les visiteurs sur le site vitrine.</small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove>Enregistrer et Publier</span>
                        <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Traitement...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- SMALL MODAL DELETE -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle">
                        <i class="fi fi-rr-warning fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Supprimer ?</h5>
                    <p class="text-muted small">Cette action effacera définitivement le fichier du serveur.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Non</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
