<div class="row footer-widget-newsletter align-items-center">
    <div class="col-sm-12 col-md-12 col-lg-6">
        <div class="footer-cta d-flex flex-wrap align-items-center">
            <div class="cta-icon"><i class="icon-clean" aria-hidden="true"></i></div>
            <h2 class="cta-title h5 text-white my-2" id="newsletter-title">
                Abonnez-vous pour recevoir nos actualités et rapports d'impact.
            </h2>
        </div>
    </div>
    <div class="col-sm-12 col-md-12 col-lg-6">
        <form wire:submit.prevent="subscribe" class="newsletter-form d-flex" novalidate aria-labelledby="newsletter-title">
            @include('partials.front.honeypot', ['id' => 'newsletter-website'])

            <label for="newsletter-email" class="visually-hidden">Votre adresse e-mail</label>
            <input type="email" id="newsletter-email" wire:model="email"
                   class="form-control mr-20 @error('email') is-invalid @enderror"
                   placeholder="Votre adresse e-mail" autocomplete="email" aria-required="true"
                   aria-describedby="newsletter-feedback" @error('email') aria-invalid="true" @enderror>
            <button type="submit" class="btn btn-white" wire:loading.attr="disabled" wire:target="subscribe">
                <span wire:loading.remove wire:target="subscribe">S'abonner</span>
                <span wire:loading wire:target="subscribe"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Envoi…</span>
                <i class="icon-right-up" aria-hidden="true"></i>
            </button>
        </form>
        {{-- Zone annoncée par les lecteurs d'écran : erreur de saisie ou confirmation --}}
        <div id="newsletter-feedback" role="status" aria-live="polite" class="mt-2">
            @error('email')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
            @if($status)
                <div class="text-white small fw-bold">{{ $status }}</div>
            @endif
        </div>
    </div>
</div>
