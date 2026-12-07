<div>
    @section('page-title', 'Gestion des Entretiens')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Recrutement</li>
        <li class="breadcrumb-item active">Entretiens</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Agenda des recrutements CNDD</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 shadow-sm px-3">
                <i class="fi fi-rr-calendar-plus me-1"></i> Planifier un Entretien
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
                <div class="col-md-8 text-end">
                    <div class="input-group input-group-sm rounded-5 border shadow-none d-inline-flex w-auto">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Nom du candidat...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th class="sortable" wire:click="sortBy('scheduled_at')">Date & Heure @include('partials.admin.sort-icon', ['field' => 'scheduled_at'])</th>
                            <th>Candidat</th>
                            <th>Évaluateur (Staff)</th>
                            <th>Type de Round</th>
                            <th>Score</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($interviews as $i)
                            <tr wire:key="interviews-{{ $i->id }}">
                                <td class="fw-medium text-primary">{{ $i->scheduled_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="fw-bold text-dark small">{{ $i->candidate->full_name }}</div>
                                    <small class="text-muted">{{ $i->candidate->jobPost->title }}</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs rounded-circle bg-soft-secondary text-secondary me-2 fw-bold" style="font-size: 8px;">
                                            {{ substr($i->interviewer->full_name, 0, 1) }}
                                        </div>
                                        <span class="small">{{ $i->interviewer->full_name }}</span>
                                    </div>
                                </td>
                                <td><span class="badge badge-subtle-info rounded-pill px-3">{{ $i->round_name }}</span></td>
                                <td>
                                    @if($i->status == 'completed')
                                        <div class="fw-bold {{ $i->score >= 70 ? 'text-success' : ($i->score >= 40 ? 'text-warning' : 'text-danger') }}">
                                            {{ $i->score }}/100
                                        </div>
                                    @else
                                        <span class="text-muted small">En attente</span>
                                    @endif
                                </td>
                                <td>
                                    @php 
                                        $color = match($i->status){'completed'=>'success','scheduled'=>'info','cancelled'=>'danger', default=>'secondary'}; 
                                    @endphp
                                    <span class="badge bg-soft-{{ $color }} text-{{ $color }} px-3 rounded-pill text-uppercase" style="font-size: 10px;">
                                        {{ $i->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="edit({{ $i->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                        <button wire:click="confirmDelete({{ $i->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                    Affichage de {{ $interviews->firstItem() ?? 0 }} à {{ $interviews->lastItem() ?? 0 }} sur {{ $interviews->total() }} entretiens
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    {{ $interviews->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD INTERVIEW -->
    <div wire:ignore.self class="modal fade" id="interviewModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title"><i class="fi fi-rr-microphone me-2"></i> {{ $isEdit ? 'Évaluer / Modifier l\'entretien' : 'Planifier un nouvel entretien' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Candidat <span class="text-danger">*</span></label>
                            <select wire:model="candidate_id" class="form-select @error('candidate_id') is-invalid @enderror">
                                <option value="">Choisir le candidat...</option>
                                @foreach($candidates as $can) <option value="{{ $can->id }}">{{ $can->full_name }} ({{ $can->jobPost->title }})</option> @endforeach
                            </select>
                            @error('candidate_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Interviewer (Membre Staff) <span class="text-danger">*</span></label>
                            <select wire:model="interviewer_id" class="form-select @error('interviewer_id') is-invalid @enderror">
                                <option value="">Assigner un évaluateur...</option>
                                @foreach($staff as $s) <option value="{{ $s->id }}">{{ $s->full_name }}</option> @endforeach
                            </select>
                            @error('interviewer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date et Heure <span class="text-danger">*</span></label>
                            <input type="datetime-local" wire:model="scheduled_at" class="form-control @error('scheduled_at') is-invalid @enderror">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Étape (Round) <span class="text-danger">*</span></label>
                            <input type="text" wire:model="round_name" class="form-control @error('round_name') is-invalid @enderror" placeholder="Ex: Technique, Psychotechnique, Final">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Statut de l'entretien</label>
                            <select wire:model="status" class="form-select">
                                <option value="scheduled">Programmé</option>
                                <option value="completed">Terminé (Évalué)</option>
                                <option value="cancelled">Annulé</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Note technique (0-100)</label>
                            <input type="number" wire:model="score" class="form-control" placeholder="Entrez le score obtenu">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Feedback / Observations de l'évaluateur</label>
                            <textarea wire:model="feedback" class="form-control" rows="4" placeholder="Points forts, points faibles, conclusion..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove>{{ $isEdit ? 'Mettre à jour' : 'Enregistrer la planification' }}</span>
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
                    <h5 class="fw-bold">Supprimer l'entretien ?</h5>
                    <p class="text-muted small">Cette action annulera le rendez-vous dans l'agenda.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Fermer</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
