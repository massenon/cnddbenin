<div>
    @section('page-title', 'Démissions & Fins de contrat')
    @section('breadcrumb')
        <li class="breadcrumb-item active">RH</li>
        <li class="breadcrumb-item active">Sorties Personnel</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Gestion des départs et fins de collaboration</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 shadow-sm">
                <i class="fi fi-rr-exit me-1"></i> Enregistrer un départ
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
                    </select>
                </div>
                <div class="col-md-8">
                    <div class="input-group input-group-sm rounded-5 border shadow-none">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Chercher un collaborateur...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th>Employé</th>
                            <th>Département</th>
                            <th>Date Démission</th>
                            <th>Dernier Jour</th>
                            <th>Justificatif</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resignations as $res)
                            <tr wire:key="resignations-{{ $res->id }}">
                                <td>
                                    <div class="fw-bold text-dark">{{ $res->member->full_name }}</div>
                                    <small class="text-muted">{{ $res->member->designation->name ?? 'Staff' }}</small>
                                </td>
                                <td><span class="badge badge-subtle-secondary">{{ $res->member->department->name ?? 'N/A' }}</span></td>
                                <td class="small">{{ $res->resignation_date->format('d/m/Y') }}</td>
                                <td class="small text-danger fw-bold">{{ $res->last_working_day->format('d/m/Y') }}</td>
                                <td>
                                    @if($res->document)
                                        <a href="{{ route('admin.files.private', ['path' => $res->document]) }}" target="_blank" class="btn btn-xs btn-subtle-info rounded-pill">
                                            <i class="fi fi-rr-file-pdf"></i> Voir Doc
                                        </a>
                                    @else
                                        <span class="text-muted small">Aucun</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="edit({{ $res->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                        <button wire:click="confirmDelete({{ $res->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                <div class="col-md-6">
                    <p class="text-muted small mb-0">Affichage de {{ $resignations->firstItem() ?? 0 }} à {{ $resignations->lastItem() ?? 0 }} sur {{ $resignations->total() }} dossiers</p>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    {{ $resignations->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD -->
    <div wire:ignore.self class="modal fade" id="resignationModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fi fi-rr-exit me-2"></i> {{ $isEdit ? 'Modifier le dossier' : 'Enregistrer une démission' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Employé concerné <span class="text-danger">*</span></label>
                            <select wire:model="team_member_id" class="form-select @error('team_member_id') is-invalid @enderror" @disabled($isEdit)>
                                <option value="">Sélectionner l'employé...</option>
                                @foreach($employees as $e) <option value="{{ $e->id }}">{{ $e->full_name }}</option> @endforeach
                            </select>
                            @error('team_member_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date de démission <span class="text-danger">*</span></label>
                            <input type="date" wire:model="resignation_date" class="form-control @error('resignation_date') is-invalid @enderror">
                            @error('resignation_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Dernier jour de travail <span class="text-danger">*</span></label>
                            <input type="date" wire:model="last_working_day" class="form-control @error('last_working_day') is-invalid @enderror">
                            @error('last_working_day') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Motif du départ <span class="text-danger">*</span></label>
                            <textarea wire:model="reason" class="form-control @error('reason') is-invalid @enderror" rows="3" placeholder="Raison invoquée..."></textarea>
                            @error('reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Lettre de démission / Acte (PDF)</label>
                            @if($existingDocument)
                                <div class="alert alert-soft-info py-1 small mb-2"><i class="fi fi-rr-check-circle"></i> Fichier déjà archivé</div>
                            @endif
                            <input type="file" wire:model="document" class="form-control form-control-sm @error('document') is-invalid @enderror">
                            @error('document') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove>Enregistrer et Clôturer</span>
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
                    <h5>Supprimer l'entrée ?</h5>
                    <p class="text-muted small">Cette action ne réactivera pas l'employé automatiquement.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Non</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
