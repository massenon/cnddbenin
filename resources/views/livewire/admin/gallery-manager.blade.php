<div>
    @section('page-title', 'Photothèque CNDD')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Missions & Ateliers</li>
        <li class="breadcrumb-item active">Galeries</li>
    @endsection

    <div class="row">
        <!-- Formulaire (Gauche) col-md-4 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">{{ $isEdit ? 'Modifier l\'Album' : 'Créer un nouvel Album' }}</h6>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="mb-3">
                            <label class="form-label">Titre de l'album <span class="text-danger">*</span></label>
                            <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror" placeholder="Ex: Campagne Reboisement 2024">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lier à une activité (Optionnel)</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="fi fi-rr-link"></i></span>
                                <select wire:model.live="galleryable_type" class="form-select">
                                    <option value="">Type d'activité...</option>
                                    <option value="App\Models\Workshop">Atelier / Formation</option>
                                    <option value="App\Models\MissionOrder">Mission de terrain</option>
                                </select>
                            </div>
                            
                            @if($galleryable_type)
                                <select wire:model="galleryable_id" class="form-select">
                                    <option value="">Sélectionner l'élément...</option>
                                    @if($galleryable_type == 'App\Models\Workshop')
                                        @foreach($workshops as $w) <option value="{{ $w->id }}">{{ $w->title }}</option> @endforeach
                                    @else
                                        @foreach($missions as $m) <option value="{{ $m->id }}">{{ $m->destination }} ({{ $m->member->full_name }})</option> @endforeach
                                    @endif
                                </select>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ajouter des photos <span class="text-danger">*</span></label>
                            <div class="text-center bg-light p-3 rounded-4 border border-dashed mb-2">
                                <i class="fi fi-rr-cloud-upload fs-1 text-primary mb-2 d-block"></i>
                                <input type="file" wire:model="new_images" multiple class="form-control form-control-sm">
                                <small class="text-muted mt-2 d-block">Sélection multiple autorisée (Max 3Mo/image)</small>
                            </div>
                            <div wire:loading wire:target="new_images" class="text-primary small">
                                <i class="fi fi-rr-spinner animate-spin"></i> Téléchargement en cours...
                            </div>
                        </div>

                        <!-- Preview Gallery -->
                        @if(count($existing_images) > 0 || count($new_images) > 0)
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Aperçu de la galerie ({{ count($existing_images) + count($new_images) }} photos)</label>
                                <div class="d-flex flex-wrap gap-2 border p-2 rounded bg-light" style="max-height: 200px; overflow-y: auto;">
                                    @foreach($existing_images as $index => $path)
                                        <div class="position-relative" wire:key="gal-img-{{ $index }}-{{ md5($path) }}">
                                            <img src="{{ asset('storage/'.$path) }}" class="rounded shadow-xs" style="width: 60px; height: 60px; object-fit: cover;">
                                            <button type="button" wire:click="removeImage({{ $index }})" class="btn btn-danger btn-xs position-absolute top-0 end-0 rounded-circle p-0" style="width:18px; height:18px;">×</button>
                                        </div>
                                    @endforeach
                                    @foreach($new_images as $img)
                                        <img src="{{ $img->temporaryUrl() }}" class="rounded border-primary border-2 opacity-50" style="width: 60px; height: 60px; object-fit: cover;">
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" wire:model="is_public" id="publicStatus">
                            <label class="form-check-label" for="publicStatus">Visible sur le site web</label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100 shadow" wire:loading.attr="disabled">
                                <span wire:loading.remove><i class="fi fi-rr-disk me-1"></i> Enregistrer l'Album</span>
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
                    <!-- Header DataTables -->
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
                            <div class="input-group input-group-sm rounded-5 border shadow-none">
                                <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                                <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Chercher un album...">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th>Couverture</th>
                                    <th>Album</th>
                                    <th>Lien Activité</th>
                                    <th>Nombre</th>
                                    <th>Visibilité</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($galleries as $g)
                                    <tr wire:key="galleries-{{ $g->id }}">
                                        <td>
                                            @if(isset($g->images[0]))
                                                <img src="{{ asset('storage/'.$g->images[0]) }}" class="rounded-3 shadow-xs" style="width: 60px; height: 40px; object-fit: cover;">
                                            @endif
                                        </td>
                                        <td class="fw-bold text-dark">{{ $g->title }}</td>
                                        <td class="small">
                                            @if($g->galleryable)
                                                <span class="text-primary"><i class="fi fi-rr-check-circle me-1"></i>{{ Str::limit($g->galleryable->title ?? $g->galleryable->destination, 20) }}</span>
                                            @else
                                                <span class="text-muted">Album libre</span>
                                            @endif
                                        </td>
                                        <td><span class="badge bg-soft-info text-info">{{ count($g->images) }} photos</span></td>
                                        <td>
                                            <span class="badge {{ $g->is_public ? 'bg-soft-success text-success' : 'bg-soft-secondary text-secondary' }}">
                                                {{ $g->is_public ? 'Public' : 'Privé' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button wire:click="edit({{ $g->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                                <button wire:click="confirmDelete({{ $g->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                    <div class="mt-4">{{ $galleries->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DELETE -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle"><i class="fi fi-rr-warning fs-1"></i></div>
                    <h5>Supprimer l'album ?</h5>
                    <p class="text-muted small">Toutes les images seront effacées du serveur.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
