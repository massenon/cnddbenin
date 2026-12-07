<div>
    @section('page-title', 'Vivier des Volontaires')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Communauté</li>
        <li class="breadcrumb-item active">Volontaires</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Liste des engagés communautaires</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 shadow-sm px-3">
                <i class="fi fi-rr-user-add me-1"></i> Inscrire un Volontaire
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
                </div>
                <div class="col-md-8">
                    <div class="input-group input-group-sm rounded-5 border shadow-none">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher nom, email...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th class="sortable" wire:click="sortBy('full_name')">Nom Complet @include('partials.admin.sort-icon', ['field' => 'full_name'])</th>
                            <th>Contact</th>
                            <th>Compétences</th>
                            <th class="sortable" wire:click="sortBy('joined_at')">Engagement @include('partials.admin.sort-icon', ['field' => 'joined_at'])</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($volunteers as $v)
                            <tr wire:key="volunteers-{{ $v->id }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs rounded-circle bg-soft-primary text-primary me-2 fw-bold" style="font-size: 10px;">
                                            {{ substr($v->full_name, 0, 1) }}
                                        </div>
                                        <div class="fw-bold text-dark small">{{ $v->full_name }}</div>
                                    </div>
                                </td>
                                <td class="small">
                                    <i class="fi fi-rr-envelope text-muted me-1"></i>{{ $v->email }}<br>
                                    <i class="fi fi-rr-phone-call text-muted me-1"></i>{{ $v->phone }}
                                </td>
                                <td><span class="text-muted small">{{ Str::limit($v->skills, 40) ?: 'N/A' }}</span></td>
                                <td class="small">{{ $v->joined_at->format('d/m/Y') }}</td>
                                <td>
                                    @php $color = match($v->status){'actif'=>'success','en_attente'=>'warning','inactif'=>'danger', default=>'secondary'}; @endphp
                                    <span class="badge bg-soft-{{ $color }} text-{{ $color }} px-3 rounded-pill text-uppercase" style="font-size: 10px;">
                                        {{ str_replace('_', ' ', $v->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="edit({{ $v->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                        <button wire:click="confirmDelete({{ $v->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                    <p class="text-muted small mb-0">Affichage de {{ $volunteers->firstItem() ?? 0 }} à {{ $volunteers->lastItem() ?? 0 }} sur {{ $volunteers->total() }} entrées</p>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    {{ $volunteers->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD -->
    <div wire:ignore.self class="modal fade" id="volunteerModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title">
                        <i class="fi fi-rr-heart me-2"></i>
                        {{ $isEdit ? 'Modifier le profil' : 'Ajouter un nouveau volontaire' }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nom Complet <span class="text-danger">*</span></label>
                            <input type="text" wire:model="full_name" class="form-control @error('full_name') is-invalid @enderror" placeholder="Prénom Nom">
                            @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Adresse Email <span class="text-danger">*</span></label>
                            <input type="email" wire:model="email" class="form-control @error('email') is-invalid @enderror">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Téléphone <span class="text-danger">*</span></label>
                            <input type="text" wire:model="phone" class="form-control @error('phone') is-invalid @enderror">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Date d'engagement <span class="text-danger">*</span></label>
                            <input type="date" wire:model="joined_at" class="form-control @error('joined_at') is-invalid @enderror">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Adresse de résidence</label>
                            <input type="text" wire:model="address" class="form-control" placeholder="Ville, quartier...">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Compétences / Bio</label>
                            <textarea wire:model="skills" class="form-control" rows="3" placeholder="Quels sont ses atouts ?"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Statut</label>
                            <select wire:model="status" class="form-select">
                                <option value="en_attente">En Attente</option>
                                <option value="actif">Actif (Terrain)</option>
                                <option value="inactif">Inactif</option>
                            </select>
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
                    <p class="text-muted small">Toutes les données de ce volontaire seront effacées.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Non</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
