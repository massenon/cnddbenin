<div>
    @section('page-title', 'Gestion du Personnel')
    @section('breadcrumb')
        <li class="breadcrumb-item active">RH</li>
        <li class="breadcrumb-item active">Staff</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Gestion de l'Équipe (Staff)</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 px-3 shadow-sm">
                <i class="fi fi-rr-user-add me-1"></i> Ajouter un membre
            </button>
        </div>
        <div class="card-body">
            <!-- DataTables Header (Entries & Search) -->
            <div class="row mb-3 align-items-center">
                <div class="col-md-4 d-flex align-items-center gap-2">
                    <label class="mb-0 text-muted small">Afficher</label>
                    <select wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <div class="input-group input-group-sm rounded-5 border shadow-none">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher par nom, ID ou email...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th>Collaborateur</th>
                            <th>ID Employé</th>
                            <th>Département</th>
                            <th>Poste</th>
                            <th>Type</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($staffMembers as $staff)
                            <tr wire:key="staffmembers-{{ $staff->id }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm rounded-circle me-3">
                                            <img src="{{ $staff->photo ? asset('storage/'.$staff->photo) : asset('admin_assets/assets/images/avatar/avatar.png') }}" class="rounded-circle border border-2 border-white shadow-xs">
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $staff->full_name }}</div>
                                            <small class="text-muted">{{ $staff->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><code class="text-primary small fw-bold">{{ $staff->employee_id }}</code></td>
                                <td><span class="badge badge-soft-info">{{ $staff->department->name ?? 'N/A' }}</span></td>
                                <td class="small fw-medium">{{ $staff->designation->name ?? 'N/A' }}</td>
                                <td class="small">{{ strtoupper($staff->employment_type) }}</td>
                                <td>
                                    @php $color = match($staff->status){'Active'=>'success','Probation'=>'warning','Inactive'=>'danger', default=>'secondary'}; @endphp
                                    <span class="badge bg-{{ $color }} px-2 rounded-pill">{{ $staff->status }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="edit({{ $staff->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                        <button wire:click="confirmDelete({{ $staff->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                    <p class="text-muted small mb-0">Affichage de {{ $staffMembers->firstItem() ?? 0 }} à {{ $staffMembers->lastItem() ?? 0 }} sur {{ $staffMembers->total() }} employés</p>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    {{ $staffMembers->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD STAFF -->
    <div wire:ignore.self class="modal fade" id="staffModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title"><i class="fi fi-rr-user-gear me-2"></i> {{ $isEdit ? 'Modifier le profil' : 'Créer un nouveau profil' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6 text-center border-end">
                            <div class="mb-3">
                                <div class="avatar avatar-xl mx-auto mb-2">
                                    @if ($photo)
                                        <img src="{{ $photo->temporaryUrl() }}" class="rounded-circle border p-1" style="width: 120px; height: 120px; object-fit: cover;">
                                    @elseif($existingPhoto)
                                        <img src="{{ asset('storage/'.$existingPhoto) }}" class="rounded-circle border p-1" style="width: 120px; height: 120px; object-fit: cover;">
                                    @else
                                        <div class="bg-soft-primary text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                                            <i class="fi fi-rr-user fs-1"></i>
                                        </div>
                                    @endif
                                </div>
                                <input type="file" wire:model="photo" class="form-control form-control-sm @error('photo') is-invalid @enderror">
                                @error('photo') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nom Complet <span class="text-danger">*</span></label>
                                <input type="text" wire:model="full_name" class="form-control @error('full_name') is-invalid @enderror">
                                @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                                <input type="email" wire:model="email" class="form-control @error('email') is-invalid @enderror">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">ID Employé</label>
                                <input type="text" wire:model="employee_id" class="form-control bg-light" readonly>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Branche <span class="text-danger">*</span></label>
                            <select wire:model.live="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                                <option value="">Choisir...</option>
                                @foreach($branches as $b) <option value="{{ $b->id }}">{{ $b->name }}</option> @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Département <span class="text-danger">*</span></label>
                            <select wire:model.live="department_id" class="form-select @error('department_id') is-invalid @enderror" @disabled(!$branch_id)>
                                <option value="">Sélectionner...</option>
                                @foreach($departments as $d) <option value="{{ $d->id }}">{{ $d->name }}</option> @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Poste <span class="text-danger">*</span></label>
                            <select wire:model="designation_id" class="form-select @error('designation_id') is-invalid @enderror" @disabled(!$department_id)>
                                <option value="">Sélectionner...</option>
                                @foreach($designations as $ds) <option value="{{ $ds->id }}">{{ $ds->name }}</option> @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date d'embauche <span class="text-danger">*</span></label>
                            <input type="date" wire:model="date_of_joining" class="form-control bg-light">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date de Naissance</label>
                            <input type="date" wire:model="date_of_birth" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Genre <span class="text-danger">*</span></label>
                            <div class="d-flex gap-3 mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" wire:model="gender" value="male" id="g1">
                                    <label class="form-check-label" for="g1">Masculin</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" wire:model="gender" value="female" id="g2">
                                    <label class="form-check-label" for="g2">Féminin</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Type de contrat</label>
                            <select wire:model="employment_type" class="form-select">
                                <option value="full-time">CDI (Plein temps)</option>
                                <option value="part-time">Temps partiel</option>
                                <option value="contract">CDD (Projet)</option>
                                <option value="internship">Stage / Apprenant</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Statut Actuel</label>
                            <select wire:model="status" class="form-select">
                                <option value="Active">Actif</option>
                                <option value="Probation">En Essai</option>
                                <option value="Inactive">Inactif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove>Enregistrer et Publier</span>
                        <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Traitement...</span>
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
                    <h5>Supprimer le compte ?</h5>
                    <p class="text-muted small">Cette action supprimera également l'accès de l'utilisateur à l'ERP.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
