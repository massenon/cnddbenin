<div class="blog-widget blog-comments-form mb-30">
    <h2 class="blog-widget-title">Laissez un commentaire</h2>

    {{-- Retour au visiteur, annoncé par les lecteurs d'écran --}}
    <div role="status" aria-live="polite">
        @if($submitted)
            <div class="alert alert-success border-0">
                Merci ! Votre commentaire a été soumis et est en attente de modération.
            </div>
        @endif
    </div>

    <form wire:submit.prevent="postComment" novalidate>
        @include('partials.front.honeypot', ['id' => 'comment-website'])

        <p class="small mb-20">Votre adresse e-mail ne sera pas publiée. Les champs marqués d'un astérisque (<span aria-hidden="true">*</span><span class="visually-hidden">étoile</span>) sont obligatoires.</p>
        <div class="row">
            <div class="col-sm-12 col-md-6 col-lg-6">
                <div class="form-group">
                    <label for="comment-name">Nom complet <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="text" id="comment-name" wire:model="name" class="form-control @error('name') is-invalid @enderror"
                           placeholder="Votre nom" autocomplete="name" aria-required="true"
                           @error('name') aria-invalid="true" aria-describedby="comment-name-error" @enderror>
                    @error('name') <div class="invalid-feedback d-block" id="comment-name-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-sm-12 col-md-6 col-lg-6">
                <div class="form-group">
                    <label for="comment-email">Adresse e-mail <span class="text-danger" aria-hidden="true">*</span></label>
                    <input type="email" id="comment-email" wire:model="email" class="form-control @error('email') is-invalid @enderror"
                           placeholder="nom@exemple.com" autocomplete="email" aria-required="true"
                           @error('email') aria-invalid="true" aria-describedby="comment-email-error" @enderror>
                    @error('email') <div class="invalid-feedback d-block" id="comment-email-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label for="comment-text">Votre commentaire <span class="text-danger" aria-hidden="true">*</span></label>
                    <textarea id="comment-text" wire:model="comment" class="form-control @error('comment') is-invalid @enderror"
                              placeholder="Votre commentaire..." aria-required="true"
                              @error('comment') aria-invalid="true" aria-describedby="comment-text-error" @enderror></textarea>
                    @error('comment') <div class="invalid-feedback d-block" id="comment-text-error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="col-12 d-flex flex-wrap align-items-center">
                <button type="submit" class="btn btn-primary btn-xl" wire:loading.attr="disabled" wire:target="postComment">
                    <span wire:loading.remove wire:target="postComment"><i class="icon-arrow-right-up" aria-hidden="true"></i> Envoyer le commentaire</span>
                    <span wire:loading wire:target="postComment"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Envoi…</span>
                </button>
            </div>
        </div>
    </form>
</div>
