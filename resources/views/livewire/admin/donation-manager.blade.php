<div>
    @section('page-title', 'Suivi des Donations')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Communication</li>
        <li class="breadcrumb-item active">Donations</li>
    @endsection

    <!-- GXON Style Stats Overview -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card bg-primary bg-opacity-05 border-0 shadow-none rounded-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar bg-primary text-white rounded-circle me-3">
                            <i class="fi fi-rr-hand-holding-heart fs-3"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">{{ number_format($totalCollected, 0, ',', ' ') }} <small>XOF</small></h3>
                            <small class="text-muted">Total Collecté (Validé)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning bg-opacity-05 border-0 shadow-none rounded-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar bg-warning text-white rounded-circle me-3">
                            <i class="fi fi-rr-time-past fs-3"></i>
                        </div>
                        <div>
                            <h3 class="mb-0 fw-bold">{{ \App\Models\Donation::where('status', 'en_attente')->count() }}</h3>
                            <small class="text-muted">Dons en attente</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom py-3">
            <h6 class="card-title mb-0">Historique des contributions reçues</h6>
        </div>
        <div class="card-body">
            <!-- DataTables Header -->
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
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Nom, Email ou ID Transaction...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th class="sortable" wire:click="sortBy('created_at')">Date @include('partials.admin.sort-icon', ['field' => 'created_at'])</th>
                            <th>Donateur</th>
                            <th>Montant</th>
                            <th>Méthode / Projet</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $don)
                            <tr wire:key="donations-{{ $don->id }}">
                                <td class="small text-muted">{{ $don->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $don->donor_name }}</div>
                                    <small class="text-muted">{{ $don->donor_email }}</small>
                                </td>
                                <td><span class="fw-bold text-primary">{{ number_format($don->amount, 0, ',', ' ') }} {{ $don->currency }}</span></td>
                                <td>
                                    <div class="small fw-medium"><i class="fi fi-rr-credit-card me-1"></i>{{ $don->payment_method ?? 'N/A' }}</div>
                                    @if($don->project)
                                        <span class="badge badge-subtle-primary" style="font-size: 9px;">{{ Str::limit($don->project->title, 20) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        @php $color = match($don->status){'valide'=>'success','en_attente'=>'warning','echoue'=>'danger', default=>'secondary'}; @endphp
                                        <button class="btn btn-xs btn-{{ $color }} dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                                            {{ strtoupper(str_replace('_', ' ', $don->status)) }}
                                        </button>
                                        <ul class="dropdown-menu shadow border-0">
                                            <li><a class="dropdown-item small" href="javascript:void(0);" wire:click="updateStatus({{ $don->id }}, 'valide')">Valider le don</a></li>
                                            <li><a class="dropdown-item small" href="javascript:void(0);" wire:click="updateStatus({{ $don->id }}, 'en_attente')">Mettre en attente</a></li>
                                            <li><a class="dropdown-item small text-danger" href="javascript:void(0);" wire:click="updateStatus({{ $don->id }}, 'echoue')">Marquer comme échoué</a></li>
                                        </ul>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button wire:click="confirmDelete({{ $don->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle">
                                        <i class="fi fi-rr-trash"></i>
                                    </button>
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
                    Affichage de {{ $donations->firstItem() ?? 0 }} à {{ $donations->lastItem() ?? 0 }} sur {{ $donations->total() }} donations
                </div>
                <div class="col-md-6 d-flex justify-content-end">{{ $donations->links() }}</div>
            </div>
        </div>
    </div>

    <!-- MODAL DELETE -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle"><i class="fi fi-rr-warning fs-1"></i></div>
                    <h5 class="fw-bold">Supprimer l'entrée ?</h5>
                    <p class="text-muted small">Cette action retirera le don de l'historique comptable.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Confirmer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
