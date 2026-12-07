<div>
    @section('page-title', 'Performance du Staff')
    @section('breadcrumb')
        <li class="breadcrumb-item active">RH</li>
        <li class="breadcrumb-item active">Performance</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Suivi des objectifs et KPIs</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 shadow-sm">
                <i class="fi fi-rr-stats me-1"></i> Évaluer un membre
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
                <div class="col-md-8 text-end">
                    <input type="search" wire:model.live.debounce.300ms="search" class="form-control form-control-sm d-inline-block w-50 rounded-5" placeholder="Chercher un collaborateur ou objectif...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th>Employé</th>
                            <th>Objectif (KPI)</th>
                            <th>Progression</th>
                            <th>Note</th>
                            <th>Échéance</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($performances as $p)
                            <tr wire:key="performances-{{ $p->id }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs rounded-circle bg-soft-primary text-primary me-2">
                                            {{ substr($p->member->full_name, 0, 1) }}
                                        </div>
                                        <div class="fw-bold text-dark small">{{ $p->member->full_name }}</div>
                                    </div>
                                </td>
                                <td><span class="small fw-medium">{{ Str::limit($p->goal_title, 40) }}</span></td>
                                <td style="min-width: 150px;">
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1" style="height: 6px;">
                                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $p->progress }}%"></div>
                                        </div>
                                        <span class="ms-2 small fw-bold">{{ $p->progress }}%</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-warning">
                                        @for($i=1; $i<=5; $i++)
                                            <i class="fa{{ $i <= $p->rating ? 's' : 'r' }} fa-star small"></i>
                                        @endfor
                                    </div>
                                </td>
                                <td class="small">{{ $p->review_date->format('d/m/Y') }}</td>
                                <td>
                                    @php $color = match($p->status){'Atteint'=>'success','En cours'=>'info','Non atteint'=>'danger', default=>'secondary'}; @endphp
                                    <span class="badge bg-soft-{{ $color }} text-{{ $color }} px-2 rounded-pill">{{ strtoupper($p->status) }}</span>
                                </td>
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
                    Affichage de {{ $performances->firstItem() ?? 0 }} à {{ $performances->lastItem() ?? 0 }} sur {{ $performances->total() }} évaluations
                </div>
                <div class="col-md-6 d-flex justify-content-end">{{ $performances->links() }}</div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD PERFORMANCE -->
    <div wire:ignore.self class="modal fade" id="performanceModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fi fi-rr-chart-user me-2"></i> {{ $isEdit ? 'Modifier l\'évaluation' : 'Nouvel Objectif' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Collaborateur <span class="text-danger">*</span></label>
                            <select wire:model="team_member_id" class="form-select @error('team_member_id') is-invalid @enderror">
                                <option value="">Choisir un employé...</option>
                                @foreach($staff as $s) <option value="{{ $s->id }}">{{ $s->full_name }}</option> @endforeach
                            </select>
                            @error('team_member_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Titre de l'Objectif / KPI <span class="text-danger">*</span></label>
                            <input type="text" wire:model="goal_title" class="form-control @error('goal_title') is-invalid @enderror" placeholder="Ex: Réduction de 20% des coûts logistiques">
                            @error('goal_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Progression actuelle (%)</label>
                            <input type="number" wire:model="progress" class="form-control @error('progress') is-invalid @enderror">
                            @error('progress') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Note (1 à 5)</label>
                            <select wire:model="rating" class="form-select">
                                <option value="1">1 - Insuffisant</option>
                                <option value="2">2 - Passable</option>
                                <option value="3">3 - Bien</option>
                                <option value="4">4 - Très Bien</option>
                                <option value="5">5 - Excellent</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Statut</label>
                            <select wire:model="status" class="form-select">
                                <option value="En cours">En cours</option>
                                <option value="Atteint">Atteint</option>
                                <option value="Non atteint">Non atteint</option>
                                <option value="Reporté">Reporté</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date d'échéance / Revue <span class="text-danger">*</span></label>
                            <input type="date" wire:model="review_date" class="form-control @error('review_date') is-invalid @enderror">
                            @error('review_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Description / Commentaires</label>
                            <textarea wire:model="description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove><i class="fi fi-rr-disk me-1"></i> Enregistrer</span>
                        <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Chargement...</span>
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
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle"><i class="fi fi-rr-warning fs-1"></i></div>
                    <h5>Supprimer l'évaluation ?</h5>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
