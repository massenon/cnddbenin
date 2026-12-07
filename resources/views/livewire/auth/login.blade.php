<div class="card card-body p-4 p-sm-5 maxw-450px m-auto rounded-4 auth-card">
    <div class="mb-4 text-center">
        <a href="/" aria-label="CNDD logo">
            {{-- Utilisation de l'image du logo pour garder l'espace --}}
            <img src="{{ asset('admin_assets/assets/images/logo.png') }}" 
                 alt="Logo CNDD" class="mx-auto d-block">
        </a>
    </div>

    <div class="text-center mb-4">
        <h5 class="mb-1 fw-bold">Bienvenue sur CNDD ONG</h5>
        <p class="text-muted small">Connectez-vous pour gérer l'ONG et ses projets.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success border-0 mb-4" role="status">{{ session('status') }}</div>
    @endif

    <form wire:submit.prevent="login" class="text-start">
        <!-- Email -->
        <div class="mb-4 position-relative">
            <label class="form-label" for="loginEmail">Adresse Email</label>
            <input wire:model="email" type="email" 
                   class="form-control @error('email') is-invalid @enderror" 
                   id="loginEmail" placeholder="nom@cndd-benin.org">
            @error('email') 
                <div class="invalid-feedback d-block">{{ $message }}</div> 
            @enderror
        </div>

        <!-- Mot de passe -->
        <div class="mb-4 position-relative">
            <label class="form-label" for="loginPassword">Mot de passe</label>
            <input wire:model="password" type="password" 
                   class="form-control @error('password') is-invalid @enderror" 
                   id="loginPassword" placeholder="********">
            @error('password') 
                <div class="invalid-feedback d-block">{{ $message }}</div> 
            @enderror
        </div>

        <!-- Options -->
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div class="form-check mb-0">
                    <input wire:model="remember" class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label small" for="rememberMe"> Se souvenir de moi </label>
                </div>
                <a href="{{ route('admin.password.request') }}" class="text-primary small fw-medium">Mot de passe oublié ?</a>
            </div>
        </div>

        <!-- Bouton -->
        <div class="mb-3">
            <button type="submit" class="btn btn-primary waves-effect waves-light w-100" wire:loading.attr="disabled">
                <span wire:loading.remove>Se connecter</span>
                <span wire:loading>
                    <i class="fa fa-spinner fa-spin me-2"></i>Connexion...
                </span>
            </button>
        </div>
    </form>
</div>