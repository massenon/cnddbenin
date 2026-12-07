<div>
    @section('page-title', "Journal d'audit")
    @section('breadcrumb')
        <li class="breadcrumb-item active">Administration</li>
        <li class="breadcrumb-item active">Journal d'audit</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">
            <div class="row g-2 mb-3 align-items-center">
                <div class="col-md-3 d-flex align-items-center gap-2">
                    <label class="mb-0 text-muted small" for="aPerPage">Afficher</label>
                    <select id="aPerPage" wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                        <option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select wire:model.live="filter" class="form-select form-select-sm" aria-label="Filtrer par action">
                        <option value="">Toutes les actions</option>
                        <option value="create">Créations</option>
                        <option value="update">Modifications</option>
                        <option value="delete">Suppressions</option>
                        <option value="login">Connexions</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <div class="input-group input-group-sm rounded-5 border">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted" aria-hidden="true"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Modèle, n° ou utilisateur…" aria-label="Rechercher dans le journal">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th class="sortable" wire:click="sortBy('created_at')">Date @include('partials.admin.sort-icon', ['field' => 'created_at'])</th>
                            <th>Utilisateur</th>
                            <th class="sortable" wire:click="sortBy('action')">Action @include('partials.admin.sort-icon', ['field' => 'action'])</th>
                            <th class="sortable" wire:click="sortBy('model')">Élément @include('partials.admin.sort-icon', ['field' => 'model'])</th>
                            <th>Détail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr wire:key="log-{{ $log->id }}">
                                <td class="small text-nowrap">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                                <td>{{ $log->user?->name ?? 'Système' }}<div class="text-muted small">{{ $log->ip_address }}</div></td>
                                <td>
                                    @php($tone = ['create' => 'success', 'update' => 'primary', 'delete' => 'danger', 'login' => 'secondary'][$log->action] ?? 'secondary')
                                    <span class="badge badge-subtle-{{ $tone }}">{{ $log->action }}</span>
                                </td>
                                <td>{{ \App\Livewire\Admin\AuditLogViewer::shortModel($log->model) }} <span class="text-muted">#{{ $log->model_id }}</span></td>
                                <td class="small">
                                    @if($log->action === 'update')
                                        @foreach(($log->new_values ?? []) as $field => $value)
                                            <div><span class="fw-semibold">{{ $field }}</span> :
                                                <span class="text-muted">{{ \Illuminate\Support\Str::limit(is_scalar(($log->old_values[$field] ?? null)) ? (string) $log->old_values[$field] : json_encode($log->old_values[$field] ?? null), 40) }}</span>
                                                → {{ \Illuminate\Support\Str::limit(is_scalar($value) ? (string) $value : json_encode($value), 40) }}</div>
                                        @endforeach
                                    @elseif($log->action === 'create')
                                        <span class="text-muted">{{ count($log->new_values ?? []) }} champ(s) renseigné(s)</span>
                                    @elseif($log->action === 'delete')
                                        <span class="text-muted">Enregistrement supprimé</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-5 text-muted">Aucune entrée dans le journal.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="row align-items-center mt-4">
                <div class="col-md-6"><p class="text-muted small mb-0">Affichage de {{ $logs->firstItem() ?? 0 }} à {{ $logs->lastItem() ?? 0 }} sur {{ $logs->total() }} entrées</p></div>
                <div class="col-md-6 d-flex justify-content-end">{{ $logs->links() }}</div>
            </div>
        </div>
    </div>
</div>
