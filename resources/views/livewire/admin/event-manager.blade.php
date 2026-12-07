<div>
    @section('page-title', 'Événements & Webinaires')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Communication</li>
        <li class="breadcrumb-item active">Agenda</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Gestion du calendrier institutionnel</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 shadow-sm px-3">
                <i class="fi fi-rr-calendar-lines me-1"></i> Créer un Événement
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
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher par titre ou lieu...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th>Visuel</th>
                            <th class="sortable" wire:click="sortBy('event_date')">Date @include('partials.admin.sort-icon', ['field' => 'event_date'])</th>
                            <th class="sortable" wire:click="sortBy('title')">Événement @include('partials.admin.sort-icon', ['field' => 'title'])</th>
                            <th>Lieu / Type</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $e)
                            <tr wire:key="events-{{ $e->id }}">
                                <td>
                                    <img src="{{ asset('storage/'.$e->banner) }}" class="rounded shadow-xs" style="width: 55px; height: 35px; object-fit: cover;">
                                </td>
                                <td class="fw-medium text-primary">{{ $e->event_date->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="fw-bold text-dark small">{{ $e->title }}</div>
                                    @if($e->registration_link)
                                        <small class="text-info"><i class="fi fi-rr-link me-1"></i>Inscriptions ouvertes</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="small fw-medium"><i class="fi fi-rr-marker me-1 text-muted"></i>{{ $e->location }}</div>
                                    @php $typeColor = match($e->type){'webinaire'=>'info','conference'=>'primary','commemoration'=>'success', default=>'secondary'}; @endphp
                                    <span class="badge badge-subtle-{{ $typeColor }} rounded-pill px-2 mt-1" style="font-size: 9px;">{{ strtoupper($e->type) }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $e->is_published ? 'bg-soft-success text-success' : 'bg-soft-warning text-warning' }} rounded-pill">
                                        {{ $e->is_published ? 'Publié' : 'Brouillon' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="edit({{ $e->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                        <button wire:click="confirmDelete({{ $e->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                    <p class="text-muted small mb-0">Affichage de {{ $events->firstItem() ?? 0 }} à {{ $events->lastItem() ?? 0 }} sur {{ $events->total() }} résultats</p>
                </div>
                <div class="col-md-6 d-flex justify-content-end">{{ $events->links() }}</div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD ÉVÉNEMENT -->
    <div wire:ignore.self class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title"><i class="fi fi-rr-calendar-event me-2"></i> {{ $isEdit ? 'Modifier l\'événement' : 'Programmer un Événement' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Titre de l'événement <span class="text-danger">*</span></label>
                            <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror" placeholder="Ex: Célébration de la Journée de l'Arbre">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date & Heure <span class="text-danger">*</span></label>
                            <input type="datetime-local" wire:model="event_date" class="form-control @error('event_date') is-invalid @enderror">
                            @error('event_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Type d'activité <span class="text-danger">*</span></label>
                            <select wire:model="type" class="form-select @error('type') is-invalid @enderror">
                                <option value="webinaire">Webinaire (En ligne)</option>
                                <option value="conference">Conférence (Physique)</option>
                                <option value="commemoration">Commémoration</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Lieu / Plateforme <span class="text-danger">*</span></label>
                            <input type="text" wire:model="location" class="form-control @error('location') is-invalid @enderror" placeholder="Ex: Salle des fêtes ou Google Meet">
                            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-bold">Lien d'inscription (Optionnel)</label>
                            <input type="url" wire:model="registration_link" class="form-control @error('registration_link') is-invalid @enderror" placeholder="Lien vers un formulaire externe">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Description courte <span class="text-danger">*</span></label>
                            <textarea wire:model="description" class="form-control @error('description') is-invalid @enderror" rows="3"></textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Image de couverture (Banner) <span class="text-danger">*</span></label>
                            <div class="text-center bg-light p-2 rounded-4 border border-dashed mb-2">
                                @if ($banner)
                                    <img src="{{ $banner->temporaryUrl() }}" style="max-height: 120px;" class="rounded-3">
                                @elseif($existingBanner)
                                    <img src="{{ asset('storage/'.$existingBanner) }}" style="max-height: 120px;" class="rounded-3">
                                @else
                                    <div class="text-muted small p-3"><i class="fi fi-rr-picture fs-1 d-block"></i> Format paysage recommandé</div>
                                @endif
                            </div>
                            <input type="file" wire:model="banner" class="form-control form-control-sm @error('banner') is-invalid @enderror">
                            @error('banner') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <div class="form-check form-switch me-auto">
                        <input class="form-check-input" type="checkbox" wire:model="is_published" id="isPub">
                        <label class="form-check-label" for="isPub">Publier l'événement</label>
                    </div>
                    <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove>Enregistrer et Publier</span>
                        <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Traitement...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL DELETE -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle"><i class="fi fi-rr-warning fs-1"></i></div>
                    <h5>Supprimer ?</h5>
                    <p class="text-muted small">L'événement sera retiré du calendrier public.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Non</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
