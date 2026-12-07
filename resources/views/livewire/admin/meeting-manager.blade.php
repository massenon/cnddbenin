<div>
    @section('page-title', 'Gestion des Réunions')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Coordination</li>
        <li class="breadcrumb-item active">Meetings</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Calendrier des sessions de travail</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 shadow-sm px-3">
                <i class="fi fi-rr-calendar-plus me-1"></i> Programmer un Meeting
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
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Chercher un meeting par titre...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th class="sortable" wire:click="sortBy('scheduled_at')">Date & Heure @include('partials.admin.sort-icon', ['field' => 'scheduled_at'])</th>
                            <th>Sujet</th>
                            <th>Lieu / Salle</th>
                            <th>Durée</th>
                            <th>Type</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($meetings as $m)
                            <tr wire:key="meetings-{{ $m->id }}">
                                <td class="fw-medium text-primary">{{ $m->scheduled_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="fw-bold text-dark small">{{ $m->title }}</div>
                                    @if($m->link)
                                        <a href="{{ $m->link }}" target="_blank" class="text-info small"><i class="fi fi-rr-video-camera me-1"></i>Lien visio</a>
                                    @endif
                                </td>
                                <td>
                                    @if($m->room)
                                        <span class="badge badge-subtle-secondary"><i class="fi fi-rr-marker me-1"></i>{{ $m->room->name }}</span>
                                    @else
                                        <span class="text-muted small">En ligne uniquement</span>
                                    @endif
                                </td>
                                <td><small>{{ $m->duration }} min</small></td>
                                <td><span class="badge badge-subtle-primary">{{ $m->type }}</span></td>
                                <td>
                                    @php $color = match($m->status){'completed'=>'success','scheduled'=>'info','cancelled'=>'danger', 'ongoing' => 'warning', default=>'secondary'}; @endphp
                                    <span class="badge bg-soft-{{ $color }} text-{{ $color }} px-3 rounded-pill text-uppercase" style="font-size: 10px;">
                                        {{ $m->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="edit({{ $m->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                        <button wire:click="confirmDelete({{ $m->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                    <p class="text-muted small mb-0">Affichage de {{ $meetings->firstItem() ?? 0 }} à {{ $meetings->lastItem() ?? 0 }} sur {{ $meetings->total() }} entrées</p>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    {{ $meetings->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD MEETING -->
    <div wire:ignore.self class="modal fade" id="meetingModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title"><i class="fi fi-rr-calendar-check me-2"></i> {{ $isEdit ? 'Modifier le meeting' : 'Planifier une réunion' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Titre / Objet du meeting <span class="text-danger">*</span></label>
                            <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror" placeholder="Ex: Point hebdomadaire projet Biodiversité">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date et Heure <span class="text-danger">*</span></label>
                            <input type="datetime-local" wire:model="scheduled_at" class="form-control @error('scheduled_at') is-invalid @enderror">
                            @error('scheduled_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Durée (min) <span class="text-danger">*</span></label>
                            <input type="number" wire:model="duration" class="form-control @error('duration') is-invalid @enderror">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Type</label>
                            <select wire:model="type" class="form-select">
                                <option value="Interne">Interne</option>
                                <option value="Recrutement">Recrutement</option>
                                <option value="Bailleurs">Bailleurs</option>
                                <option value="Communautaire">Communautaire</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Salle de réunion</label>
                            <select wire:model="meeting_room_id" class="form-select">
                                <option value="">Choisir une salle (Optionnel)...</option>
                                @foreach($rooms as $room) <option value="{{ $room->id }}">{{ $room->name }} ({{ $room->location }})</option> @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Lien de visioconférence</label>
                            <input type="url" wire:model="link" class="form-control @error('link') is-invalid @enderror" placeholder="Zoom, Google Meet, Teams...">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Statut</label>
                            <select wire:model="status" class="form-select">
                                <option value="scheduled">Programmé</option>
                                <option value="ongoing">En cours</option>
                                <option value="completed">Terminé</option>
                                <option value="cancelled">Annulé</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Ordre du jour / Notes</label>
                            <textarea wire:model="description" class="form-control" rows="3" placeholder="Sujets à aborder..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove>Enregistrer et Notifier</span>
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
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle">
                        <i class="fi fi-rr-warning fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Supprimer le meeting ?</h5>
                    <p class="text-muted small">Cette action informera (virtuellement) les participants de l'annulation.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Non</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
