<div>
    @section('page-title', 'Pages Statiques')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Contenu Web</li>
        <li class="breadcrumb-item active">Pages</li>
    @endsection

    @push('styles')
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.6/quill.snow.css">
    <style>
        .ql-container { height: 350px !important; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px; }
        .ql-toolbar { border-top-left-radius: 8px; border-top-right-radius: 8px; background: #f9f9f9; }
    </style>
    @endpush

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Gestion du contenu institutionnel</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 px-3">
                <i class="fi fi-rr-add me-1"></i> Créer une Page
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
                    </select>
                    <label class="text-muted">entrées</label>
                </div>
                <div class="col-md-7">
                    <div class="input-group input-group-sm rounded-5 border shadow-none">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher par titre...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th>Image</th>
                            <th>Titre de la Page</th>
                            <th>Lien (Slug)</th>
                            <th>Date de création</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pages as $page)
                            <tr wire:key="pages-{{ $page->id }}">
                                <td>
                                    @if($page->banner_image)
                                        <img src="{{ asset('storage/'.$page->banner_image) }}" class="rounded shadow-xs" style="width: 50px; height: 35px; object-fit: cover;">
                                    @else
                                        <div class="bg-soft-secondary text-muted rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 35px;">
                                            <i class="fi fi-rr-picture"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="fw-bold text-dark">{{ $page->title }}</td>
                                <td><code class="text-primary">/{{ $page->slug }}</code></td>
                                <td>{{ $page->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <span class="badge {{ $page->is_active ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }} rounded-pill">
                                        {{ $page->is_active ? 'Publiée' : 'Hors-ligne' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="edit({{ $page->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                        <button wire:click="confirmDelete({{ $page->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                <div class="col-md-6 small text-muted">
                    Affichage de {{ $pages->firstItem() ?? 0 }} à {{ $pages->lastItem() ?? 0 }} sur {{ $pages->total() }} pages
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    {{ $pages->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD PAGE -->
    <div wire:ignore.self class="modal fade" id="pageModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fi fi-rr-document-signed me-2"></i>
                        {{ $isEdit ? 'Modifier la page' : 'Créer une nouvelle page' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <!-- Left Column -->
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Titre de la page <span class="text-danger">*</span></label>
                                <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror" placeholder="Ex: Notre Vision">
                                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Contenu de la page <span class="text-danger">*</span></label>
                                <div wire:ignore>
                                    <div id="quill-editor"></div>
                                </div>
                                @error('content') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="col-lg-4 border-start">
                            <div class="mb-4">
                                <label class="form-label fw-bold">Image de couverture</label>
                                <div class="text-center bg-light p-2 rounded-4 border border-dashed mb-3">
                                    @if ($banner_image)
                                        <img src="{{ $banner_image->temporaryUrl() }}" class="img-fluid rounded-3" style="max-height: 150px">
                                    @elseif($existingBanner)
                                        <img src="{{ asset('storage/'.$existingBanner) }}" class="img-fluid rounded-3" style="max-height: 150px">
                                    @else
                                        <div class="py-4 text-muted small"><i class="fi fi-rr-picture fs-1 d-block mb-2"></i> Format paysage</div>
                                    @endif
                                </div>
                                <input type="file" wire:model="banner_image" class="form-control @error('banner_image') is-invalid @enderror">
                                @error('banner_image') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>

                            <div class="p-3 bg-light rounded-4 mb-3">
                                <h6 class="small fw-bold text-primary mb-2"><i class="fi fi-rr-search-alt me-1"></i> Optimisation SEO</h6>
                                <div class="mb-2">
                                    <label class="form-label small" for="pageMetaTitle">Meta titre</label>
                                    <input type="text" id="pageMetaTitle" wire:model="meta_title" maxlength="70" class="form-control form-control-sm @error('meta_title') is-invalid @enderror" placeholder="Titre affiché sur Google (laisser vide = titre de la page)">
                                    @error('meta_title') <div class="text-danger small">{{ $message }}</div> @enderror
                                </div>
                                <div>
                                    <label class="form-label small" for="pageMetaDescription">Meta description</label>
                                    <textarea id="pageMetaDescription" wire:model="meta_description" maxlength="160" class="form-control form-control-sm @error('meta_description') is-invalid @enderror" rows="2" placeholder="Résumé pour Google et les réseaux sociaux (160 caractères max.)"></textarea>
                                    @error('meta_description') <div class="text-danger small">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="form-check form-switch card-radio">
                                    <input class="form-check-input" type="checkbox" wire:model="is_active" id="activeStatus">
                                    <label class="form-check-label" for="activeStatus">
                                        <strong>Rendre la page publique</strong><br>
                                        <small class="text-muted">Si inactif, la page sera masquée du site.</small>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="alert alert-soft-info border-0 rounded-4">
                                <small><i class="fi fi-rr-info me-1"></i> Le lien (slug) sera généré automatiquement à partir du titre.</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 rounded-3 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove>Enregistrer et Publier</span>
                        <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Traitement...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- DELETE MODAL -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle">
                        <i class="fi fi-rr-warning fs-1"></i>
                    </div>
                    <h5>Supprimer ?</h5>
                    <p class="text-muted small">Voulez-vous vraiment supprimer cette page ?</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Non</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100">Oui, Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    document.addEventListener('livewire:init', () => {
        const quill = adminQuill('#quill-editor', {
            prop: 'content',
            placeholder: 'Rédigez le contenu de la page...',
            toolbar: [ ['bold', 'italic', 'underline', 'strike'], [{ 'header': [1, 2, 3, false] }], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'image'], ['clean'] ]
        });
        // L'ouverture de la modale elle-même est gérée par partials/admin/scripts.blade.php.
        Livewire.on('openPageModal', (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            quill.setHtml(payload.content || '');
        });
    });
</script>
@endpush
