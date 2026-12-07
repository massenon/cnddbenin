<div>
    @section('page-title', 'Formations Volontaires')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Volontariat</li>
        <li class="breadcrumb-item active">Formations</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Catalogue des sessions de renforcement</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 shadow-sm px-3">
                <i class="fi fi-rr-graduation-cap me-1"></i> Nouvelle Session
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
                        <option value="50">50</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <div class="input-group input-group-sm rounded-5 border shadow-none">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Chercher par thème ou formateur...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th class="sortable" wire:click="sortBy('title')">Thème @include('partials.admin.sort-icon', ['field' => 'title'])</th>
                            <th>Formateur</th>
                            <th>Période</th>
                            <th>Lieu</th>
                            <th>Capacité</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trainings as $t)
                            <tr wire:key="trainings-{{ $t->id }}">
                                <td>
                                    <div class="fw-bold text-dark small">{{ $t->title }}</div>
                                    <small class="text-muted">{{ Str::limit($t->description, 35) }}</small>
                                </td>
                                <td><span class="text-primary fw-medium small">{{ $t->trainer_name }}</span></td>
                                <td class="small text-muted">
                                    <i class="fi fi-rr-calendar me-1"></i>{{ $t->start_date->format('d/m/Y H:i') }}<br>
                                    <i class="fi fi-rr-arrow-right me-1"></i>{{ $t->end_date->format('d/m/Y H:i') }}
                                </td>
                                <td><small><i class="fi fi-rr-marker me-1 text-muted"></i>{{ $t->location }}</small></td>
                                <td>
                                    <span class="badge badge-subtle-info rounded-pill">
                                        {{ $t->max_participants ?? 'Illimité' }} places
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="edit({{ $t->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                        <button wire:click="confirmDelete({{ $t->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                    Affichage de {{ $trainings->firstItem() ?? 0 }} à {{ $trainings->lastItem() ?? 0 }} sur {{ $trainings->total() }} formations
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    {{ $trainings->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD -->
    <div wire:ignore.self class="modal fade" id="trainingModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title">
                        <i class="fi fi-rr-graduation-cap me-2"></i>
                        {{ $isEdit ? 'Modifier la session' : 'Programmer une formation' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Thème de la formation <span class="text-danger">*</span></label>
                            <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror" placeholder="Ex: Techniques de reboisement">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Formateur <span class="text-danger">*</span></label>
                            <input type="text" wire:model="trainer_name" class="form-control @error('trainer_name') is-invalid @enderror">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date & Heure Début <span class="text-danger">*</span></label>
                            <input type="datetime-local" wire:model="start_date" class="form-control @error('start_date') is-invalid @enderror">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date & Heure Fin <span class="text-danger">*</span></label>
                            <input type="datetime-local" wire:model="end_date" class="form-control @error('end_date') is-invalid @enderror">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Participants Max.</label>
                            <input type="number" wire:model="max_participants" class="form-control" placeholder="Laisser vide si illimité">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Lieu / Plateforme <span class="text-danger">*</span></label>
                            <input type="text" wire:model="location" class="form-control @error('location') is-invalid @enderror" placeholder="Salle CNDD ou lien Meet">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Description du contenu pédagogique <span class="text-danger">*</span></label>
                            <textarea wire:model="description" class="form-control @error('description') is-invalid @enderror" rows="4"></textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                    <p class="text-muted small">Cette formation sera définitivement retirée.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
