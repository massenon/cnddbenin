<div>
    @section('page-title', 'Gestion Newsletter')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Communication</li>
        <li class="breadcrumb-item active">Newsletter</li>
    @endsection

    @push('styles')
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.6/quill.snow.css">
    <style>
        .ql-container { height: 300px !important; border-radius: 0 0 8px 8px; }
        .ql-toolbar { border-radius: 8px 8px 0 0; background: #f8f9fa; }
    </style>
    @endpush

    <div class="row">
        <!-- Liste des Abonnés -->
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
                    <div class="d-flex align-items-center gap-3">
                        <h6 class="card-title mb-0">Base de données des abonnés</h6>
                        <span class="badge bg-soft-primary text-primary rounded-pill">{{ $activeCount }} actifs</span>
                    </div>
                    <div class="d-flex gap-2">
                        <button wire:click="openMassEmailModal" class="btn btn-dark btn-sm rounded-3 shadow-sm">
                            <i class="fi fi-rr-paper-plane me-1"></i> Envoi de masse
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Ajout rapide & Search -->
                    <div class="row mb-4 g-3 align-items-center">
                        <div class="col-md-5">
                            <form wire:submit.prevent="saveSubscriber" class="input-group input-group-sm">
                                <input type="email" wire:model="subscriber_email" class="form-control @error('subscriber_email') is-invalid @enderror" placeholder="Ajouter un email manuellement...">
                                <button type="submit" class="btn btn-primary px-3">Ajouter</button>
                            </form>
                        </div>
                        <div class="col-md-3 ms-auto">
                            <div class="input-group input-group-sm rounded-5 border shadow-none">
                                <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                                <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher...">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th>Date d'inscription</th>
                                    <th>Adresse Email</th>
                                    <th>Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($subscribers as $sub)
                                    <tr wire:key="subscribers-{{ $sub->id }}">
                                        <td><span class="small text-muted">{{ $sub->created_at->format('d/m/Y H:i') }}</span></td>
                                        <td class="fw-bold text-dark">{{ $sub->email }}</td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" wire:click="toggleStatus({{ $sub->id }})" {{ $sub->is_active ? 'checked' : '' }}>
                                                <label class="small text-muted">{{ $sub->is_active ? 'Actif' : 'Désabonné' }}</label>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <button wire:click="confirmDelete({{ $sub->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle">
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
                    <div class="mt-4">{{ $subscribers->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CAMPAGNE (MASSE EMAIL) -->
    <div wire:ignore.self class="modal fade" id="emailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <form wire:submit.prevent="sendCampaign" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white py-3">
                    <h5 class="modal-title"><i class="fi fi-rr-envelope-bulk me-2"></i> Créer une campagne e-mailing</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Sujet de l'email <span class="text-danger">*</span></label>
                                <input type="text" wire:model="subject" class="form-control @error('subject') is-invalid @enderror" placeholder="Ex: Rapport mensuel des activités CNDD">
                                @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Corps du message <span class="text-danger">*</span></label>
                                <div wire:ignore><div id="quill-editor"></div></div>
                                @error('content') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-lg-4 border-start">
                            <div class="alert alert-soft-info border-0 rounded-4 mb-4">
                                <small><i class="fi fi-rr-info me-1"></i> Cette action enverra cet email aux <strong>{{ $activeCount }}</strong> abonnés actifs de l'ONG.</small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Planification (Optionnel)</label>
                                <input type="datetime-local" wire:model="scheduled_at" class="form-control form-control-sm @error('scheduled_at') is-invalid @enderror">
                                <small class="text-muted">Laissez vide pour un envoi immédiat.</small>
                            </div>

                            <div class="bg-light p-3 rounded-4">
                                <h6 class="small fw-bold mb-2">Conseils :</h6>
                                <ul class="small text-muted ps-3 mb-0">
                                    <li>Personnalisez l'objet pour éviter les spams.</li>
                                    <li>Testez vos liens avant l'envoi.</li>
                                    <li>L'envoi peut prendre quelques minutes.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary px-5 shadow-sm" wire:loading.attr="disabled">
                        <span wire:loading.remove><i class="fi fi-rr-paper-plane me-1"></i> Lancer la campagne</span>
                        <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Envoi en cours...</span>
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
                    <h5>Désinscrire ?</h5>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Non</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Confirmer</button>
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
            placeholder: 'Rédigez votre newsletter ici...',
            toolbar: [['bold', 'italic'], [{ 'header': 2 }], [{ 'list': 'bullet' }], ['link', 'image']]
        });
        // L'ouverture de la modale elle-même est gérée par partials/admin/scripts.blade.php.
        Livewire.on('openEmailModal', (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            quill.setHtml(payload.content || '');
        });
    });
</script>
@endpush
