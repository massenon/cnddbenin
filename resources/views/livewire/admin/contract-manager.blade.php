<div>
    @section('page-title', 'Gestion des Contrats')
    @section('breadcrumb')
        <li class="breadcrumb-item active">RH</li>
        <li class="breadcrumb-item active">Contrats</li>
    @endsection

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
        <h6 class="card-title mb-0">Base de données des contrats de travail</h6>
        <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 px-3 shadow-sm">
            <i class="fi fi-rr-document-signed me-1"></i> Nouveau Contrat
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
                    <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher par nom de collaborateur...">
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle border-top">
                <thead class="bg-light bg-opacity-50">
                    <tr>
                        <th>Collaborateur</th>
                        <th>Type / Projet</th>
                        <th>Période</th>
                        <th>Salaire de base</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contracts as $c)
                        <tr wire:key="contracts-{{ $c->id }}">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xs rounded-circle bg-soft-primary text-primary me-2">
                                        {{ substr($c->member->full_name, 0, 1) }}
                                    </div>
                                    <div class="fw-bold text-dark small">{{ $c->member->full_name }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-medium">{{ $c->contract_type }}</div>
                                @if($c->project)
                                    <span class="badge badge-subtle-primary small" style="font-size: 10px;">{{ Str::limit($c->project->title, 20) }}</span>
                                @else
                                    <small class="text-muted">Budget Interne</small>
                                @endif
                            </td>
                            <td class="small">
                                Du {{ $c->start_date->format('d/m/y') }}<br>
                                @if($c->end_date)
                                    Au {{ $c->end_date->format('d/m/y') }}
                                @else
                                    <span class="text-success fw-bold">Indéterminé</span>
                                @endif
                            </td>
                            <td class="fw-bold">{{ number_format((float)$c->base_salary, 0, ',', ' ') }} F</td>
                            <td>
                                @php $color = match($c->status){'Active'=>'success','Expired'=>'warning','Terminated'=>'danger', default=>'secondary'}; @endphp
                                <span class="badge bg-soft-{{ $color }} text-{{ $color }} px-2 rounded-pill">{{ strtoupper($c->status) }}</span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="{{ route('admin.files.private', ['path' => $c->file_path]) }}" target="_blank" class="btn btn-sm btn-icon btn-subtle-info rounded-circle me-1"><i class="fi fi-rr-file-pdf"></i></a>
                                    <button wire:click="edit({{ $c->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                    <button wire:click="confirmDelete({{ $c->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                <p class="text-muted small mb-0">Affichage de {{ $contracts->firstItem() ?? 0 }} à {{ $contracts->lastItem() ?? 0 }} sur {{ $contracts->total() }} contrats</p>
            </div>
            <div class="col-md-6 d-flex justify-content-end">
                {{ $contracts->links() }}
            </div>
        </div>
    </div>
</div>

<!-- MODAL CRUD -->
<div wire:ignore.self class="modal fade" id="contractModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title"><i class="fi fi-rr-document-signed me-2"></i> {{ $isEdit ? 'Modifier le contrat' : 'Nouveau Contrat' }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Employé <span class="text-danger">*</span></label>
                        <select wire:model="team_member_id" class="form-select @error('team_member_id') is-invalid @enderror">
                            <option value="">Sélectionner un employé...</option>
                            @foreach($staff as $s) <option value="{{ $s->id }}">{{ $s->full_name }}</option> @endforeach
                        </select>
                        @error('team_member_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Type de contrat <span class="text-danger">*</span></label>
                        <select wire:model="contract_type" class="form-select">
                            <option value="CDI">CDI</option>
                            <option value="CDD">CDD</option>
                            <option value="Prestataire">Prestataire / Consultant</option>
                            <option value="Stage">Stage</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Affectation Projet (Budget)</label>
                        <select wire:model="project_id" class="form-select">
                            <option value="">Budget de fonctionnement ONG</option>
                            @foreach($projects as $p) <option value="{{ $p->id }}">{{ $p->title }}</option> @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-bold">Date de début <span class="text-danger">*</span></label>
                        <input type="date" wire:model="start_date" class="form-control @error('start_date') is-invalid @enderror">
                        @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Date de fin</label>
                        <input type="date" wire:model="end_date" class="form-control @error('end_date') is-invalid @enderror">
                        @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Salaire de base (FCFA) <span class="text-danger">*</span></label>
                        <input type="number" wire:model="base_salary" class="form-control @error('base_salary') is-invalid @enderror">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Document Contractuel (PDF) <span class="text-danger">*</span></label>
                        @if($existingFile)
                            <div class="alert alert-soft-info py-1 small mb-2"><i class="fi fi-rr-check-circle"></i> Document archivé</div>
                        @endif
                        <input type="file" wire:model="file" class="form-control form-control-sm @error('file') is-invalid @enderror">
                        @error('file') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Statut du contrat</label>
                        <select wire:model="status" class="form-select">
                            <option value="Active">En vigueur (Actif)</option>
                            <option value="Expired">Expiré</option>
                            <option value="Terminated">Résilié / Fin</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                    <span wire:loading.remove>Enregistrer le Contrat</span>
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
                <h5>Supprimer le contrat ?</h5>
                <div class="d-flex justify-content-center gap-2 mt-4">
                    <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Non</button>
                    <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Confirmer</button>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
