<div class="card card-body p-4 p-sm-5 maxw-450px m-auto rounded-4 auth-card" data-simplebar>
    <div class="mb-4 text-center">
        <a href="/">
            <img class="visible-light" src="{{ asset('admin_assets/assets/images/logo.png') }}" alt="Logo CNDD ONG">
        </a>
    </div>
    <div class="text-center mb-4">
        <h5 class="mb-1">Récupération</h5>
        <p>Entrez votre email pour réinitialiser votre accès.</p>
    </div>

    @if ($status)
        <div class="alert alert-success border-0 mb-4">{{ $status }}</div>
    @endif

    <form wire:submit.prevent="sendResetLink">
        <div class="mb-4">
            <label class="form-label" for="resetEmail">Adresse Email</label>
            <input wire:model="email" type="email" class="form-control @error('email') is-invalid @enderror" id="resetEmail" placeholder="votre-email@cndd-benin.org">
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="clearfix">
            <button type="submit" class="btn btn-primary waves-effect waves-light w-100 mb-3">Envoyer le lien</button>
            <a href="{{ route('admin.login') }}" class="btn btn-light waves-effect waves-light w-100"> Annuler </a>
        </div>
    </form>
</div>