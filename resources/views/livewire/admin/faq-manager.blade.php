<div>
    @section('page-title', 'Foire aux questions')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Site Web</li>
        <li class="breadcrumb-item active">FAQ</li>
    @endsection

    <div class="row">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">{{ $isEdit ? 'Modifier la question' : 'Ajouter une question' }}</h6>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="save" novalidate>
                        <div class="mb-3">
                            <label class="form-label" for="faqQuestion">Question <span class="text-danger">*</span></label>
                            <input id="faqQuestion" type="text" wire:model="question" class="form-control @error('question') is-invalid @enderror" maxlength="255" placeholder="Ex : Comment devenir volontaire ?">
                            @error('question') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="faqAnswer">Réponse <span class="text-danger">*</span></label>
                            <textarea id="faqAnswer" wire:model="answer" rows="6" class="form-control @error('answer') is-invalid @enderror" maxlength="5000"></textarea>
                            @error('answer') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="faqOrder">Position</label>
                            <input id="faqOrder" type="number" min="0" wire:model="order" class="form-control @error('order') is-invalid @enderror">
                            <div class="form-text">Les questions sont affichées par position croissante.</div>
                            @error('order') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" wire:model="is_active" id="faqActive">
                            <label class="form-check-label" for="faqActive">Visible sur le site</label>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled" wire:target="save">
                                <span wire:loading.remove wire:target="save"><i class="fi fi-rr-disk me-1"></i> Enregistrer</span>
                                <span wire:loading wire:target="save"><i class="fi fi-rr-spinner animate-spin me-1"></i> Enregistrement…</span>
                            </button>
                            @if($isEdit)
                                <button type="button" wire:click="resetFields" class="btn btn-soft-secondary w-100">Annuler</button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-4 d-flex align-items-center gap-2">
                            <label class="mb-0 text-muted small" for="faqPerPage">Afficher</label>
                            <select id="faqPerPage" wire:model.live="perPage" class="form-select form-select-sm w-auto rounded-3">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <div class="input-group input-group-sm rounded-5 border">
                                <span class="input-group-text bg-transparent border-0"><i class="fi fi-rr-search text-muted" aria-hidden="true"></i></span>
                                <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher une question…" aria-label="Rechercher une question">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th class="sortable" wire:click="sortBy('order')" style="width: 90px">Pos. @include('partials.admin.sort-icon', ['field' => 'order'])</th>
                                    <th class="sortable" wire:click="sortBy('question')">Question @include('partials.admin.sort-icon', ['field' => 'question'])</th>
                                    <th>Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($faqs as $faq)
                                    <tr wire:key="faq-{{ $faq->id }}">
                                        <td>{{ $faq->order }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $faq->question }}</div>
                                            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($faq->answer, 90) }}</div>
                                        </td>
                                        <td>
                                            <button type="button" wire:click="toggle({{ $faq->id }})" class="btn btn-sm border-0 p-0" title="Changer la visibilité" aria-label="Changer la visibilité">
                                                <span class="badge rounded-pill px-3 {{ $faq->is_active ? 'bg-soft-success text-success' : 'bg-soft-secondary text-secondary' }}">{{ $faq->is_active ? 'Publiée' : 'Masquée' }}</span>
                                            </button>
                                        </td>
                                        <td class="text-center">
                                            <button wire:click="edit({{ $faq->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1" aria-label="Modifier"><i class="fi fi-rr-edit"></i></button>
                                            <button wire:click="confirmDelete({{ $faq->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle" aria-label="Supprimer"><i class="fi fi-rr-trash"></i></button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center py-5 text-muted">Aucune question enregistrée.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="row align-items-center mt-4">
                        <div class="col-md-6">
                            <p class="text-muted small mb-0">Affichage de {{ $faqs->firstItem() ?? 0 }} à {{ $faqs->lastItem() ?? 0 }} sur {{ $faqs->total() }} questions</p>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end">{{ $faqs->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.admin.delete-modal', ['text' => 'Cette question disparaîtra de la foire aux questions.'])
</div>
