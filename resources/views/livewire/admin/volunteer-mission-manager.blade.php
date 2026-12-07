<div>
    @section('page-title', 'Missions des Volontaires')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Volontariat</li>
        <li class="breadcrumb-item active">Missions</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Suivi des affectations terrain</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 shadow-sm px-3">
                <i class="fi fi-rr-add me-1"></i> Attribuer une Mission
            </button>
        </div>
        <div class="card-body">
            <!-- DataTables Headers (Show entries & Search) -->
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
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Chercher une mission ou un lieu...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th>Volontaire</th>
                            <th class="sortable" wire:click="sortBy('purpose')">Objet @include('partials.admin.sort-icon', ['field' => 'purpose'])</th>
                            <th>Lieu & Projet</th>
                            <th class="sortable" wire:click="sortBy('start_date')">Dates @include('partials.admin.sort-icon', ['field' => 'start_date'])</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($missions as $m)
                            <tr wire:key="missions-{{ $m->id }}">
                                <td>
                                    <div class="fw-bold text-dark small">{{ $m->volunteer->full_name }}</div>
                                    <small class="text-muted">{{ $m->volunteer->phone }}</small>
                                </td>
                                <td><div class="fw-medium text-dark small">{{ Str::limit($m->purpose, 40) }}</div></td>
                                <td>
                                    <div class="small"><i class="fi fi-rr-marker text-muted me-1"></i>{{ $m->destination }}</div>
                                    @if($m->project)
                                        <span class="badge badge-subtle-primary rounded-pill" style="font-size: 9px;">{{ Str::limit($m->project->title, 25) }}</span>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    Du {{ $m->start_date->format('d/m/y') }}<br>Au {{ $m->end_date->format('d/m/y') }}
                                </td>
                                <td>
                                    @php $color = match($m->status){'completed'=>'success','ongoing'=>'info','pending'=>'warning','cancelled'=>'danger', default=>'secondary'}; @endphp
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

            <!-- DataTables Footer (Info & Pagination) -->
            <div class="row align-items-center mt-4">
                <div class="col-md-6 small text-muted">
                    Affichage de {{ $missions->firstItem() ?? 0 }} à {{ $missions->lastItem() ?? 0 }} sur {{ $missions->total() }} missions
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    {{ $missions->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD -->
    <div wire:ignore.self class="modal fade" id="missionModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title">
                        <i class="fi fi-rr-briefcase me-2"></i>
                        {{ $isEdit ? 'Modifier la mission' : 'Assigner une nouvelle mission' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Volontaire <span class="text-danger">*</span></label>
                            <select wire:model="volunteer_id" class="form-select @error('volunteer_id') is-invalid @enderror">
                                <option value="">Choisir un volontaire...</option>
                                @foreach($volunteers as $v) <option value="{{ $v->id }}">{{ $v->full_name }}</option> @endforeach
                            </select>
                            @error('volunteer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Lier à un Projet</label>
                            <select wire:model="project_id" class="form-select">
                                <option value="">Mission hors projet global</option>
                                @foreach($projects as $p) <option value="{{ $p->id }}">{{ $p->title }}</option> @endforeach
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-bold">Objet de la mission <span class="text-danger">*</span></label>
                            <input type="text" wire:model="purpose" class="form-control @error('purpose') is-invalid @enderror" placeholder="Ex: Campagne de sensibilisation">
                            @error('purpose') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Lieu <span class="text-danger">*</span></label>
                            <input type="text" wire:model="destination" class="form-control @error('destination') is-invalid @enderror" placeholder="Ville ou Village">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date de début <span class="text-danger">*</span></label>
                            <input type="date" wire:model="start_date" class="form-control @error('start_date') is-invalid @enderror">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date de fin <span class="text-danger">*</span></label>
                            <input type="date" wire:model="end_date" class="form-control @error('end_date') is-invalid @enderror">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Statut</label>
                            <select wire:model="status" class="form-select">
                                <option value="pending">En attente</option>
                                <option value="ongoing">En cours</option>
                                <option value="completed">Terminée</option>
                                <option value="cancelled">Annulée</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Description des tâches <span class="text-danger">*</span></label>
                            <textarea wire:model="description" class="form-control @error('description') is-invalid @enderror" rows="4"></textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove>Enregistrer et Assigner</span>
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
                    <p class="text-muted small">L'historique de cette affectation sera effacé.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
