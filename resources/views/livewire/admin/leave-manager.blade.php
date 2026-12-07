<div>
    @section('page-title', 'Gestion des Congés')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Coordination</li>
        <li class="breadcrumb-item active">Congés</li>
    @endsection
    <div class="row">
        <!-- Formulaire (Gauche) -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">{{ $isEdit ? 'Modifier la demande' : 'Nouvelle demande' }}</h6>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="mb-3">
                            <label class="form-label">Collaborateur <span class="text-danger">*</span></label>
                            <select wire:model="team_member_id" class="form-select @error('team_member_id') is-invalid @enderror">
                                <option value="">Choisir un employé...</option>
                                @foreach($staff as $s) <option value="{{ $s->id }}">{{ $s->full_name }}</option> @endforeach
                            </select>
                            @error('team_member_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Type de congé <span class="text-danger">*</span></label>
                            <select wire:model="leave_type" class="form-select @error('leave_type') is-invalid @enderror">
                                <option value="Annuel">Annuel (Congé payé)</option>
                                <option value="Maladie">Maladie</option>
                                <option value="Maternité">Maternité / Paternité</option>
                                <option value="Sans Solde">Sans Solde</option>
                            </select>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small">Début</label>
                                <input type="date" wire:model="start_date" class="form-control form-control-sm @error('start_date') is-invalid @enderror">
                            </div>
                            <div class="col-6">
                                <label class="form-label small">Fin</label>
                                <input type="date" wire:model="end_date" class="form-control form-control-sm @error('end_date') is-invalid @enderror">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Motif / Justification</label>
                            <textarea wire:model="reason" class="form-control @error('reason') is-invalid @enderror" rows="3"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Statut Décisionnel</label>
                            <select wire:model="status" class="form-select">
                                <option value="en_attente">En attente</option>
                                <option value="approuve">Approuvé</option>
                                <option value="rejete">Rejeté</option>
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100 shadow" wire:loading.attr="disabled">
                                <span wire:loading.remove><i class="fi fi-rr-disk"></i> Enregistrer</span>
                                <span wire:loading><i class="fi fi-rr-spinner animate-spin"></i></span>
                            </button>
                            @if($isEdit)
                                <button type="button" wire:click="resetFields" class="btn btn-soft-secondary w-100">Annuler</button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Table (Droite) -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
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
                                <input type="search" wire:model.live.debounce.300ms="search" class="form-control border-0" placeholder="Rechercher un employé...">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-top">
                            <thead class="bg-light bg-opacity-50">
                                <tr>
                                    <th>Employé</th>
                                    <th>Type & Durée</th>
                                    <th>Dates</th>
                                    <th>Statut</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($leaves as $l)
                                    <tr wire:key="leaves-{{ $l->id }}">
                                        <td>
                                            <div class="fw-bold text-dark">{{ $l->member->full_name }}</div>
                                            <small class="text-muted">{{ $l->member->designation->name ?? 'Staff' }}</small>
                                        </td>
                                        <td>
                                            <span class="text-dark">{{ $l->leave_type }}</span><br>
                                            <small class="badge badge-soft-info">{{ $l->start_date->diffInDays($l->end_date) + 1 }} jour(s)</small>
                                        </td>
                                        <td class="small">
                                            Du {{ $l->start_date->format('d/m/Y') }}<br>Au {{ $l->end_date->format('d/m/Y') }}
                                        </td>
                                        <td>
                                            @php $color = match($l->status){'approuve'=>'success','en_attente'=>'warning','rejete'=>'danger', default=>'secondary'}; @endphp
                                            <span class="badge bg-soft-{{ $color }} text-{{ $color }} rounded-pill">{{ strtoupper($l->status) }}</span>
                                        </td>
                                        <td class="text-center">
                                            <button wire:click="edit({{ $l->id }})" class="btn btn-sm btn-icon btn-subtle-primary rounded-circle me-1"><i class="fi fi-rr-edit"></i></button>
                                            <button wire:click="confirmDelete({{ $l->id }})" class="btn btn-sm btn-icon btn-subtle-danger rounded-circle"><i class="fi fi-rr-trash"></i></button>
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
                    <div class="mt-3">{{ $leaves->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.admin.delete-modal', ['text' => 'Cette demande de congé sera définitivement supprimée.'])
</div>
