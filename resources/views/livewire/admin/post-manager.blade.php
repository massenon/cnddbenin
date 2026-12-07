<div>
    @section('page-title', 'Actualités & Blog')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Communication</li>
        <li class="breadcrumb-item active">Actualités</li>
    @endsection

    @push('styles')
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.6/quill.snow.css">
    <style>
        .ql-container { height: 300px !important; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px; }
        .ql-toolbar { border-top-left-radius: 8px; border-top-right-radius: 8px; background: #f8f9fa; }
    </style>
    @endpush

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Liste des articles publiés</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 px-3 shadow-sm">
                <i class="fi fi-rr-edit me-1"></i> Rédiger un article
            </button>
        </div>
        <div class="card-body">
            <!-- DataTables Header UI -->
            <div class="row mb-3 align-items-center">
                <div class="col-md-4 d-flex align-items-center gap-2">
                    <label class="mb-0 text-muted small">Voir</label>
                    <select wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                        <option value="10">10</option>
                        <option value="25">25</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <div class="input-group input-group-sm rounded-5 border shadow-none">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher un article...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th>Image</th>
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($posts as $p)
                            <tr wire:key="posts-{{ $p->id }}">
                                <td>
                                    <img src="{{ asset('storage/'.$p->image) }}" class="rounded shadow-xs" style="width: 50px; height: 35px; object-fit: cover;">
                                </td>
                                <td><div class="fw-bold text-dark small">{{ Str::limit($p->title, 45) }}</div></td>
                                <td><span class="badge badge-subtle-primary">{{ $p->category->name }}</span></td>
                                <td>
                                    @php $color = $p->is_published ? 'success' : 'warning'; @endphp
                                    <span class="badge bg-soft-{{ $color }} text-{{ $color }} px-3 rounded-pill text-uppercase" style="font-size: 10px;">
                                        {{ $p->is_published ? 'Publié' : 'Brouillon' }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ $p->created_at->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="edit({{ $p->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                        <button wire:click="confirmDelete({{ $p->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                    Affichage de {{ $posts->firstItem() ?? 0 }} à {{ $posts->lastItem() ?? 0 }} sur {{ $posts->total() }} articles
                </div>
                <div class="col-md-6 d-flex justify-content-end">{{ $posts->links() }}</div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD POST (QUILL) -->
    <div wire:ignore.self class="modal fade" id="postModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title"><i class="fi fi-rr-document me-2"></i> {{ $isEdit ? 'Modifier l\'article' : 'Rédiger une actualité' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <!-- Colonne Gauche : Contenu -->
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Titre de l'actualité <span class="text-danger">*</span></label>
                                <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror" placeholder="Saisir un titre accrocheur...">
                                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Contenu de l'article <span class="text-danger">*</span></label>
                                <div wire:ignore>
                                    <div id="quill-editor"></div>
                                </div>
                                @error('content') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Colonne Droite : Paramètres & SEO -->
                        <div class="col-lg-4 border-start">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Catégorie <span class="text-danger">*</span></label>
                                <select wire:model="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                    <option value="">Choisir...</option>
                                    @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Image de couverture <span class="text-danger">*</span></label>
                                <div class="text-center bg-light p-2 rounded-4 border border-dashed mb-2">
                                    @if ($image)
                                        <img src="{{ $image->temporaryUrl() }}" class="img-fluid rounded-3" style="max-height: 120px">
                                    @elseif($existingImage)
                                        <img src="{{ asset('storage/'.$existingImage) }}" class="img-fluid rounded-3" style="max-height: 120px">
                                    @else
                                        <div class="py-3 text-muted small"><i class="fi fi-rr-picture fs-2 d-block"></i> Format paysage (1200x800)</div>
                                    @endif
                                </div>
                                <input type="file" wire:model="image" class="form-control form-control-sm @error('image') is-invalid @enderror">
                            </div>

                            <div class="p-3 bg-light rounded-4 mb-3">
                                <h6 class="small fw-bold text-primary mb-2"><i class="fi fi-rr-search-alt me-1"></i> Optimisation SEO</h6>
                                <div class="mb-2">
                                    <label class="form-label small">Meta Titre</label>
                                    <input type="text" wire:model="meta_title" class="form-control form-control-sm" placeholder="Titre pour Google">
                                </div>
                                <div>
                                    <label class="form-label small">Meta Description</label>
                                    <textarea wire:model="meta_description" class="form-control form-control-sm" rows="2" placeholder="Résumé pour les réseaux sociaux"></textarea>
                                </div>
                            </div>

                            <div class="form-check form-switch card-radio">
                                <input class="form-check-input" type="checkbox" wire:model="is_published" id="isPub">
                                <label class="form-check-label" for="isPub">
                                    <strong>Publier immédiatement</strong><br>
                                    <small class="text-muted">Si décoché, l'article reste en brouillon.</small>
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

    <!-- DELETE MODAL -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle"><i class="fi fi-rr-warning fs-1"></i></div>
                    <h5 class="fw-bold">Supprimer l'article ?</h5>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Non</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Supprimer</button>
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
            placeholder: 'Rédigez le contenu de votre article ici...',
            toolbar: [ ['bold', 'italic', 'underline'], [{ 'header': [2, 3, false] }], [{ 'list': 'ordered'}, { 'list': 'bullet' }], ['link', 'image', 'video'], ['clean'] ]
        });
        // L'ouverture de la modale elle-même est gérée par partials/admin/scripts.blade.php.
        Livewire.on('openPostModal', (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            quill.setHtml(payload.content || '');
        });
    });
</script>
@endpush
