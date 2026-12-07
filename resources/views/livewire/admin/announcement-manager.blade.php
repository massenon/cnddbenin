<div class="container">
    @section('page-title', 'Annonces & Notifications')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Administration</li>
        <li class="breadcrumb-item active">Annonces</li>
    @endsection

    @push('styles')
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.6/quill.snow.css">
    <style>
        .ql-container { height: 200px !important; }
        .priority-critique { border-left: 5px solid #ff5b5b; }
        .priority-urgent { border-left: 5px solid #fd7e14; }
        .priority-normal { border-left: 5px solid #316AFF; }
    </style>
    @endpush

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Historique des annonces internes</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 shadow-sm px-3">
                <i class="fi fi-rr-megaphone me-1"></i> Diffuser une annonce
            </button>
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
                    <div class="input-group input-group-sm rounded-5 border shadow-none d-inline-flex w-auto float-end">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher par titre...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th>Priorité</th>
                            <th>Titre de l'Annonce</th>
                            <th>Cible</th>
                            <th>Auteur</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($announcements as $ann)
                            <tr wire:key="announcements-{{ $ann->id }}" class="priority-{{ $ann->priority }}">
                                <td>
                                    @php $pColor = match($ann->priority){'critique'=>'danger','urgent'=>'warning', default=>'info'}; @endphp
                                    <span class="badge bg-soft-{{ $pColor }} text-{{ $pColor }} text-uppercase" style="font-size: 9px;">{{ $ann->priority }}</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark small">{{ $ann->title }}</div>
                                    @if($ann->send_email) <small class="text-success"><i class="fi fi-rr-envelope me-1"></i>Email envoyé</small> @endif
                                </td>
                                <td>
                                    <span class="badge badge-subtle-secondary rounded-pill">
                                        {{ $ann->target_type === 'all' ? 'TOUT LE STAFF' : 'DÉPARTEMENT' }}
                                    </span>
                                </td>
                                <td class="small fw-medium">{{ $ann->user->name }}</td>
                                <td class="small text-muted">{{ $ann->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="edit({{ $ann->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                        <button wire:click="confirmDelete({{ $ann->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
            <div class="mt-4">{{ $announcements->links() }}</div>
        </div>
    </div>

    <!-- MODAL DIFFUSION -->
    <div wire:ignore.self class="modal fade" id="announceModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white py-3">
                    <h5 class="modal-title"><i class="fi fi-rr-megaphone me-2"></i> {{ $isEdit ? 'Modifier l\'annonce' : 'Nouvelle diffusion de masse' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Objet de l'annonce <span class="text-danger">*</span></label>
                            <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror" placeholder="Sujet important...">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Priorité</label>
                            <select wire:model="priority" class="form-select">
                                <option value="normal">Normal</option>
                                <option value="urgent">Urgent</option>
                                <option value="critique">Critique / Alerte</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Cible <span class="text-danger">*</span></label>
                            <select wire:model.live="target_type" class="form-select">
                                <option value="all">Tout le personnel</option>
                                <option value="department">Par Département</option>
                            </select>
                        </div>

                        @if($target_type === 'department')
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Département cible</label>
                                <select wire:model="target_id" class="form-select @error('target_id') is-invalid @enderror">
                                    <option value="">Choisir...</option>
                                    @foreach($departments as $dept) <option value="{{ $dept->id }}">{{ $dept->name }}</option> @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="col-12" wire:ignore>
                            <label class="form-label fw-bold">Message complet <span class="text-danger">*</span></label>
                            <div id="quill-editor"></div>
                        </div>
                        @error('content') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                        <div class="col-12 mt-3">
                            <div class="form-check form-switch card-radio border p-3 rounded-4">
                                <input class="form-check-input" type="checkbox" wire:model="send_email" id="mailCheck">
                                <label class="form-check-label" for="mailCheck">
                                    <strong>Notifier par Email (Optionnel)</strong><br>
                                    <small class="text-muted">Envoie également le contenu de l'annonce dans la boîte mail des destinataires.</small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove><i class="fi fi-rr-paper-plane me-1"></i> Diffuser Maintenant</span>
                        <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Diffusion...</span>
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
                    <h5>Supprimer ?</h5>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Non</button>
                        <button wire:click="delete" class="btn btn-danger btn-sm w-100">Oui</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    document.addEventListener('livewire:init', () => {
        const quill = adminQuill('#quill-editor', {
            prop: 'content',
            placeholder: 'Rédigez votre message ici...',
            toolbar: [['bold', 'italic'], [{ 'list': 'bullet' }], ['link']]
        });
        // L'ouverture de la modale elle-même est gérée par partials/admin/scripts.blade.php.
        Livewire.on('openAnnounceModal', (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            quill.setHtml(payload.content || '');
        });
    });
</script>
@endpush
