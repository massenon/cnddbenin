<div class="card card-body p-4 p-sm-5 maxw-450px m-auto rounded-4 auth-card" data-simplebar>
    <div class="mb-4 text-center">
        <img class="visible-light" src="{{ asset('admin_assets/assets/images/logo.png') }}" alt="Logo CNDD ONG">
    </div>
    <div class="text-center mb-4">
        <h5 class="mb-1">Nouveau mot de passe</h5>
        <p>Définissez votre nouveau mot de passe sécurisé.</p>
    </div>

    <form wire:submit.prevent="resetPassword">
        @if ($errors->has('email') || $errors->has('token'))
            <div class="alert alert-danger border-0 mb-4" role="alert">
                Ce lien de réinitialisation est incomplet ou invalide. Veuillez faire une nouvelle demande depuis la page « Mot de passe oublié ».
            </div>
        @endif

        <div class="mb-4">
            <label class="form-label">Nouveau Mot de passe</label>
            <input wire:model="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="********">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-4">
            <label class="form-label">Confirmer le mot de passe</label>
            <input wire:model="password_confirmation" type="password" class="form-control" placeholder="********">
        </div>

        <div class="mb-4">
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" id="terms" required>
                <label class="form-check-label" for="terms">
                    J'accepte les conditions de sécurité de l'ONG CNDD.
                </label>
            </div>
        </div>

        <div class="clearfix">
            <button type="submit" class="btn btn-primary waves-effect waves-light w-100 mb-3">Enregistrer</button>
        </div>
    </form>
</div>