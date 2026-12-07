<div>
    @section('page-title', 'Témoignages & Avis')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Témoignages & Avis</li>
    @endsection
    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">{{ $isEdit ? 'Modifier l’avis' : 'Ajouter un nouveau témoignage' }}</h6>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="mb-3">
                            <label class="form-label">Nom du bénéficiaire/partenaire <span class="text-danger">*</span></label>
                            <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Fonction / Titre <span class="text-danger">*</span></label>
                            <input type="text" wire:model="position" class="form-control @error('position') is-invalid @enderror" placeholder="Ex: Agriculteur à Hlanzoun">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Note (Étoiles)</label>
                            <select wire:model="rating" class="form-select">
                                <option value="5">5 Étoiles (Excellent)</option>
                                <option value="4">4 Étoiles</option>
                                <option value="3">3 Étoiles</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message <span class="text-danger">*</span></label>
                            <textarea wire:model="content" class="form-control @error('content') is-invalid @enderror" rows="4"></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Photo (Optionnel)</label>
                            <input type="file" wire:model="photo" class="form-control">
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" wire:model="is_active" id="tStatus">
                            <label class="form-check-label" for="tStatus">Afficher sur le site</label>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100 shadow" wire:loading.attr="disabled">
                                <span wire:loading.remove><i class="fi fi-rr-disk me-1"></i> Enregistrer</span>
                                <span wire:loading><i class="fi fi-rr-spinner animate-spin"></i></span>
                            </button>
                            @if($isEdit) <button type="button" wire:click="resetFields" class="btn btn-soft-secondary w-100">Annuler</button> @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th>Auteur</th>
                                    <th>Témoignage</th>
                                    <th>Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($testimonials as $t)
                                    <tr wire:key="testimonials-{{ $t->id }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-2">
                                                    <img src="{{ $t->photo ? asset('storage/'.$t->photo) : asset('admin_assets/assets/images/avatar/avatar.png') }}" class="rounded-circle">
                                                </div>
                                                <div class="small fw-bold">{{ $t->name }}</div>
                                            </div>
                                        </td>
                                        <td><small class="text-muted">{{ Str::limit($t->content, 60) }}</small></td>
                                        <td><span class="badge {{ $t->is_active ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">{{ $t->is_active ? 'Public' : 'Masqué' }}</span></td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button wire:click="edit({{ $t->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                                <button wire:click="confirmDelete({{ $t->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                    <div class="mt-3">{{ $testimonials->links() }}</div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Delete -->
    <div wire:ignore.self class="modal fade" id="deleteConfirmModal" tabindex="-1" data-reset="resetFields">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content text-center p-4">
                <h5>Supprimer ?</h5>
                <p class="small text-muted">Cette action est irréversible.</p>
                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-light w-100" data-bs-dismiss="modal">Non</button>
                    <button wire:click="delete" class="btn btn-danger w-100">Oui</button>
                </div>
            </div>
        </div>
    </div>
</div>
