<div>
    @section('page-title', 'Offres d\'Emploi')
    @section('breadcrumb')
        <li class="breadcrumb-item active">RH</li>
        <li class="breadcrumb-item active">Offres</li>
    @endsection

    @push('styles')
    <link rel="stylesheet" href="https://cdn.quilljs.com/1.3.6/quill.snow.css">
    <style>
        .ql-container { height: 250px !important; border-radius: 0 0 8px 8px; }
        .ql-toolbar { border-radius: 8px 8px 0 0; background: #f8f9fa; }
    </style>
    @endpush

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
            <h6 class="card-title mb-0">Gestion du catalogue des postes ouverts</h6>
            <button wire:click="openModal" class="btn btn-primary btn-sm rounded-3 shadow-sm px-3">
                <i class="fi fi-rr-add me-1"></i> Créer une Offre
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
                    <label class="text-muted">entrées</label>
                </div>
                <div class="col-md-8">
                    <div class="input-group input-group-sm rounded-5 border shadow-none">
                        <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted"></i></span>
                        <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher un poste...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-top">
                    <thead class="bg-light bg-opacity-50">
                        <tr>
                            <th class="sortable" wire:click="sortBy('title')">Poste @include('partials.admin.sort-icon', ['field' => 'title'])</th>
                            <th>Département</th>
                            <th>Type</th>
                            <th>Date Limite</th>
                            <th>Candidats</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobs as $job)
                            <tr wire:key="jobs-{{ $job->id }}">
                                <td class="fw-bold text-dark small">{{ $job->title }}</td>
                                <td><span class="badge badge-subtle-primary">{{ $job->department->name }}</span></td>
                                <td>{{ strtoupper($job->job_type) }}</td>
                                <td>
                                    <span class="small {{ $job->deadline->isPast() ? 'text-danger' : 'text-muted' }}">
                                        <i class="fi fi-rr-calendar-clock me-1"></i>{{ $job->deadline->format('d/m/Y') }}
                                    </span>
                                </td>
                                <td><span class="badge bg-soft-info text-info">{{ $job->candidates_count ?? 0 }}</span></td>
                                <td>
                                    @php $color = match($job->status){'published'=>'success','draft'=>'warning','closed'=>'danger', default=>'secondary'}; @endphp
                                    <span class="badge bg-soft-{{ $color }} text-{{ $color }} px-3 rounded-pill text-uppercase" style="font-size: 10px;">
                                        {{ $job->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button wire:click="edit({{ $job->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                        <button wire:click="confirmDelete({{ $job->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                    Affichage de {{ $jobs->firstItem() ?? 0 }} à {{ $jobs->lastItem() ?? 0 }} sur {{ $jobs->total() }} offres
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    {{ $jobs->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRUD JOB -->
    <div wire:ignore.self class="modal fade" id="jobModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <form wire:submit.prevent="save" class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title"><i class="fi fi-rr-briefcase me-2"></i> {{ $isEdit ? 'Modifier l\'offre' : 'Publier une offre d\'emploi' }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Titre du poste <span class="text-danger">*</span></label>
                            <input type="text" wire:model="title" class="form-control @error('title') is-invalid @enderror" placeholder="Ex: Chargé de Projet Environnement">
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Département <span class="text-danger">*</span></label>
                            <select wire:model="department_id" class="form-select @error('department_id') is-invalid @enderror">
                                <option value="">Choisir...</option>
                                @foreach($departments as $dept) <option value="{{ $dept->id }}">{{ $dept->name }}</option> @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Type de contrat <span class="text-danger">*</span></label>
                            <select wire:model="job_type" class="form-select">
                                <option value="full-time">CDI (Plein temps)</option>
                                <option value="contract">CDD (Projet)</option>
                                <option value="internship">Stage</option>
                                <option value="part-time">Temps partiel</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Lieu <span class="text-danger">*</span></label>
                            <input type="text" wire:model="location" class="form-control @error('location') is-invalid @enderror">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Date limite <span class="text-danger">*</span></label>
                            <input type="date" wire:model="deadline" class="form-control @error('deadline') is-invalid @enderror">
                            @error('deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12" wire:ignore>
                            <label class="form-label fw-bold">Description & Profil recherché <span class="text-danger">*</span></label>
                            <div id="quill-editor"></div>
                        </div>
                        @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Statut de publication</label>
                            <select wire:model="status" class="form-select">
                                <option value="draft">Brouillon (Interne)</option>
                                <option value="published">Publié (Ouvert)</option>
                                <option value="closed">Clôturé (Fermé)</option>
                            </select>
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

    <!-- DELETE MODAL -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-body text-center p-4">
                    <div class="avatar avatar-lg bg-soft-danger text-danger mb-3 mx-auto rounded-circle">
                        <i class="fi fi-rr-warning fs-1"></i>
                    </div>
                    <h5 class="fw-bold">Supprimer l'offre ?</h5>
                    <p class="text-muted small">Tous les candidats liés perdront leur référence de poste.</p>
                    <div class="d-flex justify-content-center gap-2 mt-4">
                        <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                        <button type="button" wire:click="delete" class="btn btn-danger btn-sm w-100 shadow-sm">Supprimer</button>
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
            prop: 'description',
            placeholder: 'Décrivez les responsabilités, qualifications, avantages...',
            toolbar: [['bold', 'italic'], [{ 'list': 'bullet' }], ['link']]
        });
        // L'ouverture de la modale elle-même est gérée par partials/admin/scripts.blade.php.
        Livewire.on('openJobModal', (event) => {
            const payload = Array.isArray(event) ? event[0] : event;
            quill.setHtml(payload.content || '');
        });
    });
</script>
@endpush
