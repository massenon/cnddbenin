<div>
    @section('page-title', 'Commentaires & Interactions')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Communication</li>
        <li class="breadcrumb-item active">Commentaires</li>
    @endsection

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Modération des commentaires du Blog</h6>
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
                <div class="col-md-8">
                    <div class="input-group input-group-sm rounded-5 shadow-none border">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher par auteur...">
                    </div>
                </div>
            </div>


            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th style="width: 250px;">Auteur & Article</th>
                            <th>Commentaire</th>
                            <th>Réponses</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($comments as $c)
                            <tr wire:key="comments-{{ $c->id }}" class="{{ $c->status === 'pending' ? 'bg-soft-warning' : '' }}">
                                <td>
                                    <div class="fw-bold text-dark small">{{ $c->name }}</div>
                                    <div class="text-muted extra-small">{{ $c->email }}</div>
                                    <hr class="my-1 opacity-25">
                                    <small class="text-primary"><i class="fi fi-rr-document me-1"></i>{{ Str::limit($c->post->title, 30) }}</small>
                                </td>
                                <td>
                                    <p class="small mb-0 text-wrap" style="max-width: 400px;">{{ $c->comment }}</p>
                                    <small class="text-muted extra-small">{{ $c->created_at->diffForHumans() }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-subtle-secondary">{{ $c->replies->count() }} rps</span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        @php $color = match($c->status){'approved'=>'success','pending'=>'warning','spam'=>'danger', default=>'secondary'}; @endphp
                                        <button class="btn btn-xs btn-{{ $color }} dropdown-toggle rounded-pill px-3" data-bs-toggle="dropdown">
                                            {{ strtoupper($c->status) }}
                                        </button>
                                        <ul class="dropdown-menu shadow border-0">
                                            <li><a class="dropdown-item small" href="javascript:void(0);" wire:click="updateStatus({{ $c->id }}, 'approved')">Approuver</a></li>
                                            <li><a class="dropdown-item small" href="javascript:void(0);" wire:click="updateStatus({{ $c->id }}, 'pending')">Mettre en attente</a></li>
                                            <li><a class="dropdown-item small text-danger" href="javascript:void(0);" wire:click="updateStatus({{ $c->id }}, 'spam')">Marquer comme Spam</a></li>
                                        </ul>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="openReplyModal({{ $c->id }})" class="btn btn-sm btn-icon btn-subtle-info rounded-circle me-1" title="Répondre"><i class="fi fi-rr-undo"></i></button>
                                        <button wire:click="confirmDelete({{ $c->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            
                            {{-- Boucle interne pour les réponses --}}
                            @foreach($c->replies as $reply)
                                <tr wire:key="c-replies-{{ $reply->id }}" class="bg-light bg-opacity-25">
                                    <td class="ps-5">
                                        <div class="small fw-bold text-muted"><i class="fi fi-rr-arrow-return-right me-1"></i> {{ $reply->name }}</div>
                                    </td>
                                    <td colspan="2">
                                        <p class="extra-small mb-0 italic">{{ $reply->comment }}</p>
                                    </td>
                                    <td><span class="badge bg-soft-success text-success extra-small">RÉPONSE</span></td>
                                    <td class="text-center">
                                        <button wire:click="confirmDelete({{ $reply->id }})" class="btn btn-xs text-danger border-0"><i class="fi fi-rr-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach

                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="fi fi-rr-search mx-auto mb-2 d-block text-muted" style="font-size: 2rem;"></i>
                                    <span class="text-muted">Aucun commentaire à modérer.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $comments->links() }}</div>
        </div>
    </div>

    <!-- MODAL RÉPONSE -->
    <div wire:ignore.self class="modal fade" id="replyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form wire:submit.prevent="sendReply" class="modal-content border-0 shadow">
                <div class="modal-header bg-dark text-white">
                    <h6 class="modal-title">Répondre au commentaire</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Votre message en tant qu'administrateur</label>
                        <textarea wire:model="replyText" class="form-control @error('replyText') is-invalid @enderror" rows="4"></textarea>
                        @error('replyText') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4 shadow" wire:loading.attr="disabled">
                        <span wire:loading.remove>Envoyer la réponse</span>
                        <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Envoi...</span>
                    </button>
                </div>
            </form>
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
