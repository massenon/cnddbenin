<div>
    @section('page-title', 'Portefeuille des Projets')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Impact</li>
        <li class="breadcrumb-item active">Projets</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Liste des Projets ONG</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 px-3 shadow-sm">
                <i class="fi fi-rr-plus me-1"></i> Nouveau Projet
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
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher par titre ou numéro de projet...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th>Aperçu</th>
                            <th>N° & Titre</th>
                            <th>Catégorie</th>
                            <th>Budget TTC</th>
                            <th>Partenaire</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $p)
                            <tr wire:key="projects-{{ $p->id }}">
                                <td>
                                    <img src="{{ asset('storage/'.$p->thumbnail) }}" class="rounded shadow-xs" style="width: 50px; height: 35px; object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-bold text-dark small">{{ $p->project_number }}</div>
                                    <div class="text-primary small fw-medium">{{ Str::limit($p->title, 40) }}</div>
                                </td>
                                <td><span class="badge badge-soft-secondary">{{ $p->category->name ?? 'N/A' }}</span></td>
                                <td class="fw-bold">{{ number_format((float)$p->amount_ttc, 0, ',', ' ') }} FCFA</td>
                                <td class="small">{{ $p->partner->name ?? 'Fonds Propres' }}</td>
                                <td>
                                    @php $color = match($p->status){'En cours'=>'success','Plannifié'=>'info','Terminé'=>'secondary',default=>'danger'}; @endphp
                                    <span class="badge bg-{{ $color }} px-3 rounded-pill">{{ $p->status }}</span>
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
                <div class="col-md-6">
                    <p class="text-muted small mb-0">Affichage de {{ $projects->firstItem() ?? 0 }} à {{ $projects->lastItem() ?? 0 }} sur {{ $projects->total() }} projets</p>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    {{ $projects->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD PROJET -->
    <div wire:ignore.self class="modal fade" id="projectModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title">{{ $isEdit ? 'Modifier le projet' : 'Ajouter un nouveau projet' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Titre du Projet <span class="text-danger">*</span></label>
                            <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Numéro de Projet</label>
                            <input type="text" wire:model="project_number" class="form-control bg-light" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Catégorie de projet <span class="text-danger">*</span></label>
                            <select wire:model="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">Choisir...</option>
                                @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Partenaire Financeur</label>
                            <select wire:model="partner_id" class="form-select">
                                <option value="">Fonds Propres ONG</option>
                                @foreach($partners as $part) <option value="{{ $part->id }}">{{ $part->name }}</option> @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Statut Actuel</label>
                            <select wire:model="status" class="form-select">
                                <option value="Plannifié">Plannifié</option>
                                <option value="En cours">En cours</option>
                                <option value="Terminé">Terminé</option>
                                <option value="Suspendu">Suspendu</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Budget HT</label>
                            <input type="number" wire:model="amount_ht" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Budget TTC <span class="text-danger">*</span></label>
                            <input type="number" wire:model="amount_ttc" class="form-control @error('amount_ttc') is-invalid @enderror">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Date de début <span class="text-danger">*</span></label>
                            <input type="date" wire:model="start_date" class="form-control @error('start_date') is-invalid @enderror">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Date de fin prévue <span class="text-danger">*</span></label>
                            <input type="date" wire:model="end_date" class="form-control @error('end_date') is-invalid @enderror">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold text-primary">Zones d'intervention (Cotonou, Calavi, Parakou...)</label>
                            <div class="input-group mb-2">
                                <input type="text" wire:model="new_zone" class="form-control" placeholder="Ajouter une ville ou commune...">
                                <button type="button" wire:click="addZone" class="btn btn-dark">Ajouter</button>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($intervention_zones as $index => $zone)
                                    <span class="badge bg-soft-primary text-primary px-3 py-2 rounded-pill">
                                        {{ $zone }} <i class="fi fi-rr-cross-small ms-2 cursor-pointer" wire:click="removeZone({{ $index }})"></i>
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Description synthétique</label>
                            <textarea wire:model="description" class="form-control @error('description') is-invalid @enderror" rows="5"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Objectifs stratégiques</label>
                            <textarea wire:model="objectives" class="form-control @error('objectives') is-invalid @enderror" rows="5"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Image à la une (Thumbnail) <span class="text-danger">*</span></label>
                            <div class="mb-2">
                                @if($thumbnail)
                                    <img src="{{ $thumbnail->temporaryUrl() }}" class="rounded shadow-sm" style="max-height: 100px;">
                                @elseif($existingThumbnail)
                                    <img src="{{ asset('storage/'.$existingThumbnail) }}" class="rounded shadow-sm" style="max-height: 100px;">
                                @endif
                            </div>
                            <input type="file" wire:model="thumbnail" class="form-control @error('thumbnail') is-invalid @enderror">
                            @error('thumbnail') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Galerie photos du projet</label>
                            <input type="file" wire:model="new_gallery" multiple class="form-control">
                            <small class="text-muted">Plusieurs images de terrain possibles.</small>
                            <div wire:loading wire:target="new_gallery" class="text-primary small mt-1">
                                <i class="fi fi-rr-spinner animate-spin"></i> Traitement des images...
                            </div>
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
                    <h5>Supprimer le projet ?</h5>
                    <p class="text-muted small">Toutes les données financières et photos liées seront effacées.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Non</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Oui, Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
