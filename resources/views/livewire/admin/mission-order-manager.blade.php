<div>
    @section('page-title', 'Ordres de Mission')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Opérations</li>
        <li class="breadcrumb-item active">Ordres de Mission</li>
    @endsection

    <div class="row">
        <!-- Formulaire (Gauche) col-md-4 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">
                        {{ $isEdit ? 'Modifier l\'ordre de mission' : 'Nouvel Ordre de Mission' }}
                    </h6>
                </div>
                <div class="card-body" style="max-height: 80vh; overflow-y: auto;">
                    <form wire:submit.prevent="save">
                        <div class="mb-3">
                            <label class="form-label">Membre assigné <span class="text-danger">*</span></label>
                            <select wire:model="team_member_id" class="form-select @error('team_member_id') is-invalid @enderror">
                                <option value="">Choisir un collaborateur...</option>
                                @foreach($staff as $member) <option value="{{ $member->id }}">{{ $member->full_name }}</option> @endforeach
                            </select>
                            @error('team_member_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lier à un Projet</label>
                            <select wire:model="project_id" class="form-select @error('project_id') is-invalid @enderror">
                                <option value="">Aucun projet spécifique</option>
                                @foreach($projects as $p) <option value="{{ $p->id }}">{{ $p->title }}</option> @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Destination <span class="text-danger">*</span></label>
                            <input type="text" wire:model="destination" class="form-control @error('destination') is-invalid @enderror" placeholder="Ex: Parakou, Nord Bénin">
                            @error('destination') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small">Date début <span class="text-danger">*</span></label>
                                <input type="date" wire:model="start_date" class="form-control form-control-sm @error('start_date') is-invalid @enderror">
                            </div>
                            <div class="col-6">
                                <label class="form-label small">Date fin <span class="text-danger">*</span></label>
                                <input type="date" wire:model="end_date" class="form-control form-control-sm @error('end_date') is-invalid @enderror">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Budget Alloué (FCFA) <span class="text-danger">*</span></label>
                            <input type="number" wire:model="budget_allocated" class="form-control @error('budget_allocated') is-invalid @enderror">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Motif de la mission <span class="text-danger">*</span></label>
                            <textarea wire:model="purpose" class="form-control @error('purpose') is-invalid @enderror" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Statut</label>
                            <select wire:model="status" class="form-select">
                                <option value="pending">En attente (Draft)</option>
                                <option value="approved">Approuvé / Signé</option>
                                <option value="completed">Mission Terminée</option>
                                <option value="rejected">Rejeté</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Document Scanné (PDF/IMG)</label>
                            @if($existingDocument)
                                <div class="alert alert-soft-info py-2 small mb-2 d-flex justify-content-between align-items-center">
                                    <span><i class="fi fi-rr-file-check me-1"></i> Document archivé</span>
                                    <a href="{{ route('admin.files.private', ['path' => $existingDocument]) }}" target="_blank" class="btn btn-xs btn-primary">Voir</a>
                                </div>
                            @endif
                            <input type="file" wire:model="document" class="form-control form-control-sm @error('document') is-invalid @enderror">
                            @error('document') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2 mt-4">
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
                                <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher par destination ou staff...">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th>Collaborateur</th>
                                    <th>Destination & Dates</th>
                                    <th>Projet lié</th>
                                    <th>Budget</th>
                                    <th>Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $o)
                                    <tr wire:key="orders-{{ $o->id }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-xs rounded-circle bg-soft-primary text-primary me-2">
                                                    {{ substr($o->member->full_name, 0, 1) }}
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark small">{{ $o->member->full_name }}</div>
                                                    <small class="text-muted">{{ $o->member->designation->name ?? 'Staff' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-dark fw-medium small">{{ $o->destination }}</div>
                                            <small class="text-muted">Du {{ $o->start_date->format('d/m/y') }} au {{ $o->end_date->format('d/m/y') }}</small>
                                        </td>
                                        <td>
                                            @if($o->project)
                                                <span class="badge badge-subtle-primary small">{{ Str::limit($o->project->title, 20) }}</span>
                                            @else
                                                <small class="text-muted">Interne</small>
                                            @endif
                                        </td>
                                        <td class="fw-bold small">{{ number_format((float)$o->budget_allocated, 0, ',', ' ') }} F</td>
                                        <td>
                                            @php $color = match($o->status){'approved'=>'success','pending'=>'warning','rejected'=>'danger','completed'=>'info', default=>'secondary'}; @endphp
                                            <span class="badge bg-{{ $color }} px-2 rounded-pill">{{ strtoupper($o->status) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                @if($o->report_path)
                                                    <a href="{{ route('admin.files.private', ['path' => $o->report_path]) }}" target="_blank" class="btn btn-sm btn-icon btn-subtle-info rounded-circle me-1"><i class="fi fi-rr-download"></i></a>
                                                @endif
                                                <button wire:click="edit({{ $o->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                                <button wire:click="confirmDelete({{ $o->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                        <div class="col-md-6 small text-muted">Affichage de {{ $orders->firstItem() }} à {{ $orders->lastItem() }} sur {{ $orders->total() }}</div>
                        <div class="col-md-6 d-flex justify-content-end">{{ $orders->links() }}</div>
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
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle"><i class="fi fi-rr-warning fs-1"></i></div>
                    <h5>Annuler la mission ?</h5>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Fermer</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100">Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
