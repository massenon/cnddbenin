<div>
    @section('page-title', 'Messages de contact')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Communication</li>
        <li class="breadcrumb-item active">Messages de contact</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Messages reçus via le formulaire de contact</h6>
            @if($unreadCount > 0)
                <span class="badge text-bg-warning rounded-pill">{{ $unreadCount }} non lu(s)</span>
            @endif
        </div>
        <div class="card-body">
            <div class="row mb-3 align-items-center g-2">
                <div class="col-md-4 d-flex align-items-center gap-2">
                    <label class="mb-0 text-muted small" for="cm-perpage">Afficher</label>
                    <select id="cm-perpage" wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                        <option value="10">10</option>
                        <option value="25">25</option>
                    </select>
                    <span class="text-muted">entrées</span>
                </div>
                <div class="col-md-3">
                    <label class="visually-hidden" for="cm-filter">Filtrer par statut</label>
                    <select id="cm-filter" wire:model.live="filter" class="form-select form-select-sm rounded-3">
                        <option value="">Tous les messages</option>
                        <option value="unread">Non lus</option>
                        <option value="read">Lus</option>
                    </select>
                </div>
                <div class="col-md-5">
                    <div class="input-group input-group-sm rounded-5 shadow-none border">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher (nom, e-mail, sujet, message)..." aria-label="Rechercher un message">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th style="width: 260px;">Expéditeur</th>
                            <th>Sujet &amp; message</th>
                            <th style="width: 140px;">Reçu</th>
                            <th class="text-center" style="width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $m)
                            <tr wire:key="cm-{{ $m->id }}" class="{{ $m->is_read ? '' : 'table-warning' }}">
                                <td>
                                    <div class="fw-bold text-dark small">
                                        {{ $m->name }}
                                        @unless($m->is_read)<span class="badge text-bg-warning ms-1">Nouveau</span>@endunless
                                    </div>
                                    <div class="text-muted small">{{ $m->email }}</div>
                                    @if($m->phone)<div class="text-muted small">{{ $m->phone }}</div>@endif
                                </td>
                                <td>
                                    <div class="small fw-semibold">{{ $m->subject ?: '—' }}</div>
                                    <p class="small mb-0 text-wrap" style="max-width: 420px;">{{ \Illuminate\Support\Str::limit($m->message, 110) }}</p>
                                </td>
                                <td><small class="text-muted">{{ $m->created_at?->format('d/m/Y H:i') }}</small></td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button" wire:click="show({{ $m->id }})" class="btn btn-sm btn-icon btn-subtle-info rounded-circle me-1" title="Lire" aria-label="Lire le message de {{ $m->name }}"><i class="fi fi-rr-eye"></i></button>
                                        <button type="button" wire:click="toggleRead({{ $m->id }})" class="btn btn-sm btn-icon btn-subtle-secondary rounded-circle me-1" title="{{ $m->is_read ? 'Marquer non lu' : 'Marquer lu' }}" aria-label="{{ $m->is_read ? 'Marquer comme non lu' : 'Marquer comme lu' }}"><i class="fi fi-rr-check"></i></button>
                                        <button type="button" wire:click="confirmDelete({{ $m->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle" title="Supprimer" aria-label="Supprimer le message de {{ $m->name }}"><i class="fi fi-rr-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <i class="fi fi-rr-search mx-auto mb-2 d-block text-muted" style="font-size: 2rem;"></i>
                                    <span class="text-muted">Aucun message.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $messages->links() }}</div>
        </div>
    </div>

    <!-- MODAL LECTURE -->
    <div wire:ignore.self class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white py-3">
                    <h6 class="modal-title">{{ $selected?->subject ?: 'Message' }}</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>
                <div class="modal-body p-4">
                    @if($selected)
                        <dl class="row small mb-3">
                            <dt class="col-sm-3">Expéditeur</dt><dd class="col-sm-9">{{ $selected->name }}</dd>
                            <dt class="col-sm-3">E-mail</dt><dd class="col-sm-9"><a href="mailto:{{ $selected->email }}">{{ $selected->email }}</a></dd>
                            @if($selected->phone)<dt class="col-sm-3">Téléphone</dt><dd class="col-sm-9">{{ $selected->phone }}</dd>@endif
                            <dt class="col-sm-3">Reçu le</dt><dd class="col-sm-9">{{ $selected->created_at?->format('d/m/Y à H:i') }}</dd>
                        </dl>
                        <div class="p-3 bg-light rounded-3">{!! nl2br(e($selected->message)) !!}</div>
                    @endif
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Fermer</button>
                    @if($selected)
                        <a href="mailto:{{ $selected->email }}?subject={{ rawurlencode('Re: ' . ($selected->subject ?: 'Votre message')) }}" class="btn btn-primary btn-sm px-4">Répondre par e-mail</a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- DELETE MODAL -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle"><i class="fi fi-rr-warning fs-1"></i></div>
                    <h6 class="fw-bold">Supprimer ce message ?</h6>
                    <p class="text-muted small">Cette action est définitive.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Non</button>
                        <button wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Oui, Supprimer</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
