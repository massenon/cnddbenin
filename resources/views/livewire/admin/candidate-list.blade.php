<div class="container">
    @section('page-title', 'Liste des Candidatures')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Recrutement</li>
        <li class="breadcrumb-item active">Candidats</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Gestion des postulants en ligne</h6>
        </div>
        <div class="card-body">
            <!-- DataTables Header -->
            <div class="row mb-3 align-items-center">
                <div class="col-md-4 d-flex align-items-center gap-2">
                    <label class="mb-0 text-muted small">Afficher</label>
                    <select wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                        <option value="10">10</option>
                        <option value="25">25</option>
                    </select>
                    <label class="text-muted">entrées</label>
                </div>
                <div class="col-md-8 text-end">
                    <div class="input-group input-group-sm rounded-5 border shadow-none d-inline-flex w-auto">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Nom, Poste ou Email...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th class="sortable" wire:click="sortBy('full_name')">Candidat @include('partials.admin.sort-icon', ['field' => 'full_name'])</th>
                            <th>Poste souhaité</th>
                            <th>Expérience</th>
                            <th class="sortable" wire:click="sortBy('created_at')">Date @include('partials.admin.sort-icon', ['field' => 'created_at'])</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($candidates as $c)
                            <tr wire:key="candidates-{{ $c->id }}">
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs rounded-circle bg-soft-primary text-primary me-2 fw-bold" style="font-size: 10px;">
                                            {{ substr($c->full_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small">{{ $c->full_name }}</div>
                                            <small class="text-muted">{{ $c->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge badge-subtle-primary small">{{ $c->jobPost->title ?? 'N/A' }}</span></td>
                                <td class="small fw-bold">{{ $c->experience_total }} an(s)</td>
                                <td class="small text-muted">{{ $c->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="dropdown">
                                        @php $color = match($c->status){'hired'=>'success','interview'=>'info','applied'=>'warning','rejected'=>'danger', default=>'secondary'}; @endphp
                                        <button class="btn btn-xs btn-{{ $color }} dropdown-toggle rounded-pill px-3" data-bs-toggle="dropdown">
                                            {{ strtoupper($c->status) }}
                                        </button>
                                        <ul class="dropdown-menu shadow border-0">
                                            <li><a class="dropdown-item small" wire:click="updateStatus({{ $c->id }}, 'interview')">En entretien</a></li>
                                            <li><a class="dropdown-item small text-success" wire:click="updateStatus({{ $c->id }}, 'hired')">Recruté (Hired)</a></li>
                                            <li><a class="dropdown-item small text-danger" wire:click="updateStatus({{ $c->id }}, 'rejected')">Refuser</a></li>
                                        </ul>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="showCandidate({{ $c->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1" title="Voir détails"><i class="fi fi-rr-eye"></i></button>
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

            <!-- DataTables Footer -->
            <div class="row align-items-center mt-4">
                <div class="col-md-6 small text-muted">
                    Affichage de {{ $candidates->firstItem() ?? 0 }} à {{ $candidates->lastItem() ?? 0 }} sur {{ $candidates->total() }} candidatures
                </div>
                <div class="col-md-6 d-flex justify-content-end">{{ $candidates->links() }}</div>
            </div>
        </div>
    </div>

    <!-- MODAL VUE DÉTAILLÉE -->
    <div wire:ignore.self class="modal fade" id="viewCandidateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            @if($selectedCandidate)
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title"><i class="fi fi-rr-user-id me-2"></i>Dossier de candidature : {{ $selectedCandidate->full_name }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 bg-light bg-opacity-50">
                    <div class="row g-4">
                        <!-- Colonne Gauche : Documents & Profil -->
                        <div class="col-lg-4">
                            <div class="card border-0 rounded-4 shadow-sm mb-4">
                                <div class="card-body text-center">
                                    <div class="avatar avatar-xxl rounded-circle bg-primary text-white mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 30px;">
                                        {{ substr($selectedCandidate->full_name, 0, 1) }}
                                    </div>
                                    <h5 class="mb-1">{{ $selectedCandidate->full_name }}</h5>
                                    <p class="text-muted small">{{ $selectedCandidate->jobPost->title }}</p>
                                    <hr>
                                    <div class="text-start">
                                        <p class="small mb-2"><i class="fi fi-rr-envelope me-2"></i>{{ $selectedCandidate->email }}</p>
                                        <p class="small mb-2"><i class="fi fi-rr-phone-call me-2"></i>{{ $selectedCandidate->phone }}</p>
                                        <p class="small mb-0"><i class="fi fi-rr-briefcase me-2"></i>Exp: {{ $selectedCandidate->experience_total }} an(s)</p>
                                    </div>
                                </div>
                            </div>

                            <h6 class="fw-bold mb-3"><i class="fi fi-rr-clip me-2"></i>Documents joints</h6>
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.files.private', ['path' => $selectedCandidate->cv_path]) }}" target="_blank" class="btn btn-outline-danger btn-sm text-start rounded-3">
                                    <i class="fi fi-rr-file-pdf me-2"></i> Télécharger le CV
                                </a>
                                @if($selectedCandidate->motivation_letter_path)
                                <a href="{{ route('admin.files.private', ['path' => $selectedCandidate->motivation_letter_path]) }}" target="_blank" class="btn btn-outline-primary btn-sm text-start rounded-3">
                                    <i class="fi fi-rr-file-word me-2"></i> Lettre de Motivation
                                </a>
                                @endif
                                @if($selectedCandidate->id_card_path)
                                <a href="{{ route('admin.files.private', ['path' => $selectedCandidate->id_card_path]) }}" target="_blank" class="btn btn-outline-dark btn-sm text-start rounded-3">
                                    <i class="fi fi-rr-id-badge me-2"></i> Pièce d'Identité
                                </a>
                                @endif
                            </div>
                        </div>

                        <!-- Colonne Droite : Parcours -->
                        <div class="col-lg-8">
                            <div class="card border-0 rounded-4 shadow-sm mb-4">
                                <div class="card-body">
                                    <h6 class="text-primary border-bottom pb-2 mb-3">Parcours Académique</h6>
                                    @foreach($selectedCandidate->educations as $edu)
                                        <div class="mb-3">
                                            <div class="fw-bold">{{ $edu->diploma_title }} - {{ $edu->option }}</div>
                                            <small class="text-muted">{{ $edu->school_name }} | {{ $edu->year_start }} - {{ $edu->year_end ?: 'Présent' }}</small>
                                        </div>
                                    @endforeach

                                    <h6 class="text-primary border-bottom pb-2 mt-4 mb-3">Expériences Professionnelles</h6>
                                    @foreach($selectedCandidate->experiences as $exp)
                                        <div class="mb-3 border-start border-3 border-info ps-3">
                                            <div class="fw-bold text-dark">{{ $exp->post_title }}</div>
                                            <div class="small fw-medium">{{ $exp->company }} | {{ $exp->year_start }} - {{ $exp->year_end ?: 'Poste actuel' }}</div>
                                            <p class="small text-muted mt-1 mb-0">{{ $exp->tasks }}</p>
                                            <small class="text-success italic">Résultats : {{ $exp->results }}</small>
                                        </div>
                                    @endforeach
                                    
                                    <h6 class="text-primary border-bottom pb-2 mt-4 mb-3">Compétences & Langues</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <small class="fw-bold d-block">Informatique :</small>
                                            <p class="small text-muted">{{ $selectedCandidate->skills_json['computer'] ?? 'N/A' }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="fw-bold d-block">Compétences Métier :</small>
                                            <p class="small text-muted">{{ $selectedCandidate->skills_json['job'] ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Fermer</button>
                    <div class="btn-group shadow-sm">
                        <button wire:click="updateStatus({{ $selectedCandidate->id }}, 'rejected')" class="btn btn-outline-danger btn-sm px-4">Refuser</button>
                        <button wire:click="updateStatus({{ $selectedCandidate->id }}, 'interview')" class="btn btn-primary btn-sm px-4">Appeler en Entretien</button>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- MODAL SUPPRESSION -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle"><i class="fi fi-rr-warning fs-1"></i></div>
                    <h5>Supprimer ce dossier ?</h5>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button wire:click="delete" class="btn btn-danger btn-sm w-100">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
