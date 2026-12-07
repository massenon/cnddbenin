<div class="card card-body p-4 p-sm-5 maxw-450px m-auto rounded-4 auth-card text-center" data-simplebar>
    <div class="mb-4">
        <img class="visible-light mx-auto" src="{{ asset('admin_assets/assets/images/logo.png') }}" alt="Logo CNDD ONG">
    </div>
    
    <div class="user-thumb mb-4">
        <img src="{{ auth()->user()->teamMember?->photo ? asset('storage/'.auth()->user()->teamMember->photo) : asset('admin_assets/assets/images/avatar/avatar.png') }}" 
             class="rounded-circle img-thumbnail shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">
        <h5 class="mt-3">{{ auth()->user()->name }}</h5>
        <p class="text-muted small">Session Verrouillée</p>
    </div>

    <form wire:submit.prevent="unlock">
        <div class="mb-4 text-start">
            <label class="form-label">Votre Mot de passe</label>
            <input wire:model="password" type="password" class="form-control @error('password') is-invalid @enderror" placeholder="********">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        
        <button type="submit" class="btn btn-primary waves-effect waves-light w-100 mb-3">Déverrouiller</button>
        <a href="{{ route('admin.login') }}" class="text-muted small">Ce n'est pas vous ? Se connecter avec un autre compte</a>
    </form>
</div>