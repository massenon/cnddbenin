<div>
    @section('page-title', 'Ateliers & Missions de Terrain')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Opérations</li>
        <li class="breadcrumb-item active">Ateliers</li>
    @endsection

    @push('styles')
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.6/quill.snow.css">
    <style>
        .ql-container { height: 250px !important; }
        .gallery-preview { width: 100px; height: 70px; object-fit: cover; border-radius: 8px; }
    </style>
    @endpush

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Historique des activités communautaires</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3">
                <i class="fi fi-rr-add me-1"></i> Nouvel Atelier
            </button>
        </div>
        <div class="card-body">
            <!-- DataTables UI -->
            <div class="row mb-3 align-items-center">
                <div class="col-md-4 d-flex align-items-center gap-2">
                    <label class="small text-muted">Voir</label>
                    <select wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                        <option value="10">10</option>
                        <option value="25">25</option>
                    </select>
                </div>
                <div class="col-md-8">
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
                            <th>Date</th>
                            <th>Titre de l'Atelier</th>
                            <th>Domaine</th>
                            <th>Lieu</th>
                            <th>Photos</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($workshops as $w)
                            <tr wire:key="workshops-{{ $w->id }}">
                                <td><span class="text-dark fw-medium">{{ $w->date_start->format('d/m/Y') }}</span></td>
                                <td class="fw-bold">{{ Str::limit($w->title, 50) }}</td>
                                <td><span class="badge badge-soft-success">{{ $w->domain->title }}</span></td>
                                <td><i class="fi fi-rr-marker text-muted me-1"></i>{{ $w->location }}</td>
                                <td><span class="badge bg-soft-info text-info">{{ count($w->gallery ?? []) }}</span></td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="edit({{ $w->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                        <button wire:click="confirmDelete({{ $w->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
            <div class="mt-3">{{ $workshops->links() }}</div>
        </div>
    </div>

    <!-- MODAL CRUD -->
    <div wire:ignore.self class="modal fade" id="workshopModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fi fi-rr-diploma me-2"></i>
                        {{ $isEdit ? 'Modifier l\'atelier' : 'Enregistrer une nouvelle activité' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Titre de l'Atelier <span class="text-danger">*</span></label>
                                    <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror">
                                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Domaine lié <span class="text-danger">*</span></label>
                                    <select wire:model="intervention_domain_id" class="form-select @error('intervention_domain_id') is-invalid @enderror">
                                        <option value="">Choisir un domaine...</option>
                                        @foreach($domains as $d) <option value="{{ $d->id }}">{{ $d->title }}</option> @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Lieu / Commune <span class="text-danger">*</span></label>
                                    <input type="text" wire:model="location" class="form-control @error('location') is-invalid @enderror">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Date & Heure début <span class="text-danger">*</span></label>
                                    <input type="datetime-local" wire:model="date_start" class="form-control @error('date_start') is-invalid @enderror">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Compte-rendu détaillé</label>
                                    <div wire:ignore><div id="quill-editor"></div></div>
                                    @error('description') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Gallery Column -->
                        <div class="col-lg-4 border-start">
                            <h6 class="fw-bold mb-3"><i class="fi fi-rr-gallery me-2"></i>Galerie Photos</h6>
                            
                            <div class="mb-3">
                                <label class="btn btn-subtle-primary w-100 rounded-3">
                                    <i class="fi fi-rr-upload me-1"></i> Ajouter des photos
                                    <input type="file" wire:model="new_photos" multiple class="d-none">
                                </label>
                                <div wire:loading wire:target="new_photos" class="text-primary small mt-1">
                                    <i class="fi fi-rr-spinner animate-spin"></i> Téléchargement...
                                </div>
                            </div>

                            <!-- Preview Gallery -->
                            <div class="row g-2" style="max-height: 400px; overflow-y: auto;">
                                @foreach($existing_gallery as $index => $path)
                                    <div class="col-4 position-relative">
                                        <img src="{{ asset('storage/'.$path) }}" class="gallery-preview border">
                                        <button type="button" wire:click="removeExistingPhoto({{ $index }})" class="btn btn-danger btn-xs position-absolute top-0 end-0 rounded-circle p-0" style="width:20px; height:20px;">×</button>
                                    </div>
                                @endforeach
                                @foreach($new_photos as $photo)
                                    <div class="col-4">
                                        <img src="{{ $photo->temporaryUrl() }}" class="gallery-preview border-primary border-2 opacity-75">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove>Enregistrer et Publier</span>
                        <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Enregistrement...</span>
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
                    <h5>Supprimer l'activité ?</h5>
                    <p class="text-muted small">Toutes les photos du terrain seront effacées.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100">Confirmer</button>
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
            prop: 'description',
            placeholder: 'Décrivez le déroulement, les participants...',
            toolbar: [['bold', 'italic'], [{ 'list': 'bullet' }], ['link']]
        });
        // L'ouverture de la modale elle-même est gérée par partials/admin/scripts.blade.php.
        Livewire.on('openWorkshopModal', (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            quill.setHtml(payload.content || '');
        });
    });
</script>
@endpush
