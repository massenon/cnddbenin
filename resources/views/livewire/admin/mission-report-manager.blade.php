<div>
    @section('page-title', 'Rapports de Missions')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Opérations</li>
        <li class="breadcrumb-item active">Rapports</li>
    @endsection

    @push('styles')
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.6/quill.snow.css">
    <style>
        .ql-container { height: 200px !important; border-radius: 0 0 8px 8px; }
        .ql-toolbar { border-radius: 8px 8px 0 0; background: #f8f9fa; }
    </style>
    @endpush

    <div class="row">
        <!-- Formulaire (Gauche) col-md-4 -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">
                        {{ $isEdit ? 'Modifier le rapport' : 'Soumettre un nouveau rapport' }}
                    </h6>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="mb-3">
                            <label class="form-label">Mission concernée <span class="text-danger">*</span></label>
                            <select wire:model="mission_order_id" class="form-select @error('mission_order_id') is-invalid @enderror">
                                <option value="">Sélectionner la mission...</option>
                                @foreach($missions as $m)
                                    <option value="{{ $m->id }}">[{{ $m->start_date->format('d/m/y') }}] {{ $m->destination }} - {{ $m->member->full_name }}</option>
                                @endforeach
                            </select>
                            @error('mission_order_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Statut de validation <span class="text-danger">*</span></label>
                            <select wire:model="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="brouillon">Brouillon (Non prêt)</option>
                                <option value="validee">Validée (Par Superviseur)</option>
                                <option value="approuvee">Approuvée (Direction)</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3" wire:ignore>
                            <label class="form-label fw-bold">Résumé des activités</label>
                            <div id="quill-editor"></div>
                        </div>
                        @error('summary') <div class="text-danger small mb-3">{{ $message }}</div> @enderror

                        <div class="mb-4">
                            <label class="form-label">Document Scanné (PDF/IMG) <span class="text-danger">*</span></label>
                            @if($existingFile)
                                <div class="alert alert-soft-primary py-2 small mb-2 d-flex justify-content-between align-items-center">
                                    <span><i class="fi fi-rr-file-check me-1"></i> Fichier actuel</span>
                                    <a href="{{ route('admin.files.private', ['path' => $existingFile]) }}" target="_blank" class="btn btn-xs btn-primary">Voir</a>
                                </div>
                            @endif
                            <input type="file" wire:model="file" class="form-control @error('file') is-invalid @enderror">
                            <small class="text-muted">Max 5Mo. Format PDF ou Image.</small>
                            @error('file') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100 shadow" wire:loading.attr="disabled">
                                <span wire:loading.remove><i class="fi fi-rr-disk me-1"></i> Enregistrer et Publier</span>
                                <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Traitement...</span>
                            </button>
                            @if($isEdit)
                                <button type="button" wire:click="resetFields" class="btn btn-soft-secondary w-100">Annuler</button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Table (Droite) col-md-8 -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <!-- DataTables Headers -->
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4">
                            <select wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                                <option value="10">10 par page</option>
                                <option value="25">25 par page</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <div class="input-group input-group-sm rounded-5 border shadow-none">
                                <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                                <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher par rapport...">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th>Mission</th>
                                    <th>Auteur</th>
                                    <th>Statut</th>
                                    <th>Date Soumission</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reports as $r)
                                    <tr wire:key="reports-{{ $r->id }}">
                                        <td>
                                            <div class="fw-bold text-dark">{{ $r->missionOrder->destination }}</div>
                                            <small class="text-primary">{{ $r->missionOrder->project->title ?? 'Fonds Propres' }}</small>
                                        </td>
                                        <td>
                                            <small class="fw-medium">{{ $r->missionOrder->member->full_name }}</small>
                                        </td>
                                        <td>
                                            @php $color = match($r->status){'approuvee'=>'success','validee'=>'info','brouillon'=>'warning', default=>'secondary'}; @endphp
                                            <span class="badge bg-soft-{{ $color }} text-{{ $color }} px-3 rounded-pill text-uppercase">
                                                {{ $r->status }}
                                            </span>
                                        </td>
                                        <td><small class="text-muted">{{ $r->submitted_at->format('d/m/Y H:i') }}</small></td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <a href="{{ route('admin.files.private', ['path' => $r->file_path]) }}" target="_blank" class="btn btn-sm btn-icon btn-subtle-success rounded-circle me-1">
                                                    <i class="fi fi-rr-download"></i>
                                                </a>
                                                <button wire:click="edit({{ $r->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1">
                                                    <i class="fi fi-rr-edit"></i>
                                                </button>
                                                <button wire:click="confirmDelete({{ $r->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle">
                                                    <i class="fi fi-rr-trash"></i>
                                                </button>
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
                    <div class="mt-4">{{ $reports->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- DELETE MODAL -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle"><i class="fi fi-rr-warning fs-1"></i></div>
                    <h5>Supprimer le rapport ?</h5>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Fermer</button>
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
            prop: 'summary',
            placeholder: 'Résumé des résultats de la mission...',
            toolbar: [['bold', 'italic'], [{ 'list': 'bullet' }]]
        });
        Livewire.on('setQuillContent', (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            quill.setHtml(payload.content || '');
        });
        Livewire.on('clearQuill', () => quill.clear());
    });
</script>
@endpush
