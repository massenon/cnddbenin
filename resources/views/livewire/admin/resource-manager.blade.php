<div>
    @section('page-title', 'Gestion Logistique & Stock')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Administration</li>
        <li class="breadcrumb-item active">Matériels</li>
    @endsection

    <!-- Stats Overview -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card bg-primary bg-opacity-05 border-0 shadow-none rounded-4">
                <div class="card-body">
                    <i class="fi fi-rr-box fs-3 text-primary mb-2 d-block"></i>
                    <h3 class="mb-0">{{ \App\Models\MaterialResource::sum('quantity') }}</h3>
                    <small class="text-muted">Articles en Stock</small>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-warning bg-opacity-05 border-0 shadow-none rounded-4">
                <div class="card-body">
                    <i class="fi fi-rr-wrench fs-3 text-warning mb-2 d-block"></i>
                    <h3 class="mb-0">{{ \App\Models\MaterialResource::where('condition', 'reparation')->count() }}</h3>
                    <small class="text-muted">En Maintenance</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Registre d'inventaire CNDD</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 px-3 shadow-sm">
                <i class="fi fi-rr-plus me-1"></i> Ajouter un Matériel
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
                <div class="col-md-8">
                    <div class="input-group input-group-sm rounded-5 border shadow-none">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher désignation ou référence...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th>Référence</th>
                            <th>Désignation</th>
                            <th>État</th>
                            <th>Provenance</th>
                            <th>Quantité</th>
                            <th>Affectation</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resources as $res)
                            <tr wire:key="resources-{{ $res->id }}">
                                <td><code class="text-primary fw-bold">{{ $res->reference }}</code></td>
                                <td>
                                    <div class="fw-bold text-dark small">{{ $res->name }}</div>
                                    <small class="text-muted">{{ $res->category }}</small>
                                </td>
                                <td>
                                    @php $cColor = match($res->condition){'neuf'=>'success','bon'=>'info','reparation'=>'warning','hors_service'=>'danger', default=>'secondary'}; @endphp
                                    <span class="badge bg-soft-{{ $cColor }} text-{{ $cColor }} px-2 rounded-pill text-uppercase" style="font-size: 9px;">
                                        {{ str_replace('_', ' ', $res->condition) }}
                                    </span>
                                </td>
                                <td>
                                    @if($res->source === 'propre')
                                        <span class="small text-dark"><i class="fi fi-rr-home-heart me-1"></i>ONG</span>
                                    @else
                                        <span class="badge badge-subtle-primary" title="{{ $res->project_name }}">Projet</span>
                                    @endif
                                </td>
                                <td class="fw-bold">{{ $res->quantity }}</td>
                                <td>
                                    @if($res->assignee)
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-xs rounded-circle bg-soft-dark text-dark me-2" style="font-size: 8px;">
                                                {{ substr($res->assignee->full_name ?? $res->assignee->name, 0, 1) }}
                                            </div>
                                            <small class="fw-medium">{{ Str::limit($res->assignee->full_name ?? $res->assignee->name, 15) }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted small italic">Stock Central</span>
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

            <!-- DataTables Footer UI -->
            <div class="row align-items-center mt-4">
                <div class="col-md-6 small text-muted">
                    Affichage de {{ $resources->firstItem() ?? 0 }} à {{ $resources->lastItem() ?? 0 }} sur {{ $resources->total() }} articles
                </div>
                <div class="col-md-6 d-flex justify-content-end">{{ $resources->links() }}</div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD RESOURCE -->
    <div wire:ignore.self class="modal fade" id="resourceModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title"><i class="fi fi-rr-box me-2"></i> {{ $isEdit ? 'Modifier le matériel' : 'Nouvel Inventaire' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Désignation du matériel <span class="text-danger">*</span></label>
                            <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="Ex: Ordinateur Portable HP">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Référence</label>
                            <input type="text" wire:model="reference" class="form-control bg-light fw-bold" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Catégorie <span class="text-danger">*</span></label>
                            <select wire:model="category" class="form-select @error('category') is-invalid @enderror">
                                <option value="Informatique">Informatique</option>
                                <option value="Agricole">Matériel Agricole</option>
                                <option value="Mobilier">Mobilier & Bureau</option>
                                <option value="Véhicule">Véhicule</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Quantité <span class="text-danger">*</span></label>
                            <input type="number" wire:model="quantity" class="form-control @error('quantity') is-invalid @enderror">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">État actuel <span class="text-danger">*</span></label>
                            <select wire:model="condition" class="form-select @error('condition') is-invalid @enderror">
                                <option value="neuf">Neuf</option>
                                <option value="bon">Bon état</option>
                                <option value="reparation">En réparation</option>
                                <option value="hors_service">Hors service</option>
                            </select>
                        </div>

                        <div class="col-12 py-2 border-top border-bottom bg-light bg-opacity-50">
                            <label class="form-label fw-bold text-primary">Provenance du matériel</label>
                            <div class="d-flex gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" wire:model.live="source" value="propre" id="p1">
                                    <label class="form-check-label" for="p1">Fonds Propres ONG</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" wire:model.live="source" value="donation_projet" id="p2">
                                    <label class="form-check-label" for="p2">Donation de Projet</label>
                                </div>
                            </div>
                        </div>

                        @if($source === 'donation_projet')
                            <div class="col-12">
                                <label class="form-label fw-bold">Nom du projet donateur <span class="text-danger">*</span></label>
                                <input type="text" wire:model="project_name" class="form-control @error('project_name') is-invalid @enderror" placeholder="Ex: Projet Forêt Verte Phase 2">
                                @error('project_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        @endif

                        <div class="col-12 py-2 border-bottom">
                            <label class="form-label fw-bold text-primary">Affectation (Détenteur actuel)</label>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <select wire:model.live="assignee_type" class="form-select">
                                        <option value="">Non assigné (Stock)</option>
                                        <option value="App\Models\TeamMember">Membre du Personnel</option>
                                        <option value="App\Models\Volunteer">Volontaire</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <select wire:model="assignee_id" class="form-select" @disabled(!$assignee_type)>
                                        <option value="">Choisir la personne...</option>
                                        @if($assignee_type === 'App\Models\TeamMember')
                                            @foreach($staff as $s) <option value="{{ $s->id }}">{{ $s->full_name }}</option> @endforeach
                                        @elseif($assignee_type === 'App\Models\Volunteer')
                                            @foreach($volunteers as $v) <option value="{{ $v->id }}">{{ $v->full_name }}</option> @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove>Enregistrer l'inventaire</span>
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
                    <h5 class="fw-bold">Supprimer ?</h5>
                    <p class="text-muted small">Ce matériel sera retiré définitivement du registre.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
