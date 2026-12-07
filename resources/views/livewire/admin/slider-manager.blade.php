<div>
    @section('page-title', 'Gestion du Slider Hero')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Site Web</li>
        <li class="breadcrumb-item active">Sliders</li>
    @endsection

    <div class="row">
        <!-- Formulaire (Gauche) col-md-4 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">
                        {{ $isEdit ? 'Modifier la diapositive' : 'Ajouter une diapositive' }}
                    </h6>
                </div>
                <div class="card-body" style="max-height: 80vh; overflow-y: auto;">
                    <form wire:submit.prevent="save">
                        <div class="mb-3">
                            <label class="form-label">Titre Principal <span class="text-danger">*</span></label>
                            <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror" placeholder="Ex: Protéger la Nature...">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sous-titre</label>
                            <input type="text" wire:model="subtitle" class="form-control @error('subtitle') is-invalid @enderror">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description Courte</label>
                            <textarea wire:model="description" class="form-control @error('description') is-invalid @enderror" rows="3"></textarea>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small">Texte Bouton 1</label>
                                <input type="text" wire:model="btn1_text" class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <label class="form-label small">Lien Bouton 1</label>
                                <input type="text" wire:model="btn1_link" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small">Texte Bouton 2</label>
                                <input type="text" wire:model="btn2_text" class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <label class="form-label small">Lien Bouton 2</label>
                                <input type="text" wire:model="btn2_link" class="form-control form-control-sm">
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label">Ordre</label>
                                <input type="number" wire:model="order" class="form-control">
                            </div>
                            <div class="col-6 align-self-end">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" wire:model="is_active" id="activeStatus">
                                    <label class="form-check-label" for="activeStatus">Actif</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Image de fond (HD) <span class="text-danger">*</span></label>
                            <div class="text-center bg-light p-2 rounded-4 border border-dashed mb-2">
                                @if ($image)
                                    <!-- Si une nouvelle image est sélectionnée -->
                                    <img src="{{ $image->temporaryUrl() }}" style="max-height: 150px; width: 100%; object-fit: cover;" class="rounded-3">
                                @elseif($existingImage)
                                    <!-- Si c'est en édition et qu'il y a une image existante -->
                                    <img src="{{ asset('storage/'.$existingImage) }}" style="max-height: 150px; width: 100%; object-fit: cover;" class="rounded-3">
                                @else
                                    <div class="text-muted small p-4"><i class="fi fi-rr-picture fs-1 d-block"></i> Image 1920x1080 conseillée</div>
                                @endif
                            </div>
                            <!-- Le champ input pour l'upload d'image -->
                            <input type="file" wire:model="image" class="form-control @error('image') is-invalid @enderror">
                            @error('image') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            <!-- Affichez l'ancienne image si le mode édition est actif et qu'aucune nouvelle image n'est sélectionnée -->
                            @if($isEdit && !$image && $existingImage)
                                <small class="text-muted mt-2 d-block">Laissez vide pour conserver l'image actuelle.</small>
                            @endif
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
                    <!-- DataTables Headers -->
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4">
                            <select wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                                <option value="10">10 par page</option>
                                <option value="25">25 par page</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <div class="input-group input-group-sm rounded-5 border shadow-none">
                                <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                                <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher un slider...">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th style="width: 60px;">Ordre</th>
                                    <th>Aperçu</th>
                                    <th>Titre & Infos</th>
                                    <th>Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sliders as $s)
                                    <tr wire:key="sliders-{{ $s->id }}">
                                        <td>#{{ $s->order }}</td>
                                        <td>
                                            <!-- Assurez-vous que l'image s'affiche correctement -->
                                            @if($s->image)
                                                <img src="{{ asset('storage/'.$s->image) }}" class="rounded-3 shadow-xs" style="width: 100px; height: 55px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded-3 shadow-xs d-flex align-items-center justify-content-center" style="width: 100px; height: 55px;"><i class="fi fi-rr-picture text-muted"></i></div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ Str::limit($s->title, 40) }}</div>
                                            <small class="text-muted">{{ $s->btn1_text ?: 'Sans bouton' }}</small>
                                        </td>
                                        <td>
                                            <span class="badge {{ $s->is_active ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }} rounded-pill">
                                                {{ $s->is_active ? 'Actif' : 'Masqué' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button wire:click="edit({{ $s->id }})" class="btn btn-sm btn-icon btn-subtle-primary waves-effect rounded-circle me-1">
                                                    <i class="fi fi-rr-edit"></i>
                                                </button>
                                                <button wire:click="confirmDelete({{ $s->id }})" class="btn btn-sm btn-icon btn-subtle-danger waves-effect rounded-circle">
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
                        <div class="col-md-6 small text-muted">
                            Affichage de {{ $sliders->firstItem() ?? 0 }} à {{ $sliders->lastItem() ?? 0 }} sur {{ $sliders->total() }}
                        </div>
                        <div class="col-md-6 d-flex justify-content-end">
                            {{ $sliders->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DELETE -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle">
                        <i class="fi fi-rr-warning fs-1"></i>
                    </div>
                    <h5>Supprimer ce slider ?</h5>
                    <p class="text-muted small">L'image sera définitivement effacée du serveur.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
