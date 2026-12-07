<div class="container">
    @section('page-title', 'Mon Profil')
    @section('breadcrumb')
        <li class="breadcrumb-item active">Compte</li>
        <li class="breadcrumb-item active">Profil</li>
    @endsection

    <div class="row">
        <!-- HEADER PROFIL -->
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-4 align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="position-relative">
                                <div class="avatar avatar-xxl rounded-circle border border-3 border-white shadow-sm" style="width: 100px; height: 100px; overflow:hidden">
                                    @if ($photo)
                                        <img src="{{ $photo->temporaryUrl() }}" class="img-fluid">
                                    @elseif($existingPhoto)
                                        <img src="{{ asset('storage/'.$existingPhoto) }}" class="img-fluid">
                                    @else
                                        <img src="{{ asset('admin_assets/assets/images/avatar/avatar.png') }}" class="img-fluid">
                                    @endif
                                </div>
                                <label for="upload-photo" class="avatar avatar-xxs bg-primary rounded-circle text-white position-absolute top-0 end-0 cursor-pointer" style="width:30px; height:30px; display:flex; align-items:center; justify-content:center">
                                    <i class="fi fi-rr-camera"></i>
                                    <input type="file" id="upload-photo" wire:model="photo" class="d-none">
                                </label>
                            </div>
                            <div class="ms-3">
                                <h4 class="fw-bold mb-0">{{ $name }}</h4>
                                <small class="text-muted">{{ auth()->user()->teamMember->designation->name ?? 'Membre CNDD' }}</small>
                                <div class="d-flex flex-wrap gap-1 mt-2">
                                    <span class="badge badge-sm px-2 rounded-pill bg-soft-primary text-primary">{{ strtoupper($role) }}</span>
                                    <span class="badge badge-sm px-2 rounded-pill bg-soft-success text-success">ACTIF</span>
                                </div>
                            </div>
                        </div>
                        <div class="ms-md-auto">
                            <div wire:loading wire:target="photo" class="spinner-border spinner-border-sm text-primary me-2"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- COLONNE GAUCHE : INFOS RÉSUMÉES -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center py-3">
                    <h6 class="card-title mb-0">Informations Clés</h6>
                    <i class="fi fi-rr-info text-muted"></i>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <span class="text-muted small d-block">Nom Complet</span>
                        <p class="text-dark fw-bold mb-0">{{ $name }}</p>
                    </div>
                    <div class="mb-3">
                        <span class="text-muted small d-block">Email Officiel</span>
                        <p class="text-dark fw-bold mb-0">{{ $email }}</p>
                    </div>
                    <div class="mb-3">
                        <span class="text-muted small d-block">Téléphone</span>
                        <p class="text-dark fw-bold mb-0">{{ $phone ?: 'Non renseigné' }}</p>
                    </div>
                    <div class="mb-3">
                        <span class="text-muted small d-block">Date d'adhésion</span>
                        <p class="text-dark fw-bold mb-0">{{ $joined_date }}</p>
                    </div>
                </div>
            </div>

            <!-- Réseaux Sociaux -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">Liens Sociaux</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($social_links as $platform => $url)
                            @if($url)
                                <a href="{{ $url }}" target="_blank" class="btn btn-icon btn-sm btn-subtle-primary rounded-circle">
                                    <i class="fa-brands fa-{{ $platform }}"></i>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Expertise -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">Expertise & Skills</h6>
                </div>
                <div class="card-body">
                    @foreach($expertise as $item)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small fw-bold">{{ $item['name'] }}</span>
                                <span class="small text-muted">{{ $item['level'] }}%</span>
                            </div>
                            <div class="progress progress-sm rounded-pill" style="height: 6px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $item['level'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- COLONNE DROITE : FORMULAIRE D'ÉDITION -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom py-3">
                    <h6 class="card-title mb-0">Paramètres du Compte</h6>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="updateProfile">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nom Complet</label>
                                <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" wire:model="email" class="form-control @error('email') is-invalid @enderror">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Téléphone</label>
                                <input type="text" wire:model="phone" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Ville / Résidence</label>
                                <input type="text" wire:model="location" class="form-control" placeholder="Ex: Cotonou">
                            </div>
                            
                            <div class="col-12 mt-4">
                                <h6 class="text-primary border-bottom pb-2 mb-3"><i class="fi fi-rr-lock me-1"></i> Sécurité (Laisser vide pour ne pas changer)</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nouveau mot de passe</label>
                                <input type="password" wire:model="new_password" class="form-control @error('new_password') is-invalid @enderror">
                                @error('new_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Confirmer le mot de passe</label>
                                <input type="password" wire:model="new_password_confirmation" class="form-control">
                            </div>

                            <div class="col-12 mt-4">
                                <label class="form-label fw-bold">Ma Biographie</label>
                                <textarea wire:model="bio" class="form-control" rows="5" placeholder="Décrivez votre rôle et vos missions au sein de l'ONG..."></textarea>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary px-5 shadow-sm rounded-3" wire:loading.attr="disabled">
                                <span wire:loading.remove><i class="fi fi-rr-disk me-1"></i> Enregistrer les modifications</span>
                                <span wire:loading><i class="fi fi-rr-spinner animate-spin me-2"></i>Traitement...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="card border border-danger bg-soft-danger rounded-4">
                <div class="card-body">
                    <h6 class="text-danger fw-bold mb-1">Zone de Danger</h6>
                    <p class="small text-muted mb-4">Actions critiques relatives à la sécurité de vos données.</p>
                    
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <span class="fw-bold d-block text-dark">Exporter mes données</span>
                            <small class="text-muted">Téléchargez une archive JSON de votre activité sur l'ERP.</small>
                        </div>
                        <button class="btn btn-outline-danger btn-sm rounded-pill px-3">Exporter</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
