<div>

    <!-- Content Section -->
    <section class="contact-layout1 pt-130">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-5 col-xl-5">
            <div class="heading-layout2 pt-130 mb-50">
              <nav aria-label="Fil d'Ariane">
                <ol class="breadcrumb mb-20">
                  <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Contact</li>
                </ol>
              </nav>
              <h1 class="heading-title">Contactez-nous</h1>
              <p class="heading-desc">Vous avez une question sur nos projets forestiers ou une proposition de partenariat ? Notre équipe est à votre écoute pour bâtir ensemble un avenir durable.
              </p>
            </div>
            <div class="offset-xl-2">
              <ul class="contact-list list-unstyled">
                <li>
                  <i class="icon-email color-secondary" aria-hidden="true"></i>
                  <a href="mailto:{{ $settings['contact_email'] ?? '' }}">
                    <span class="color-secondary">Email: </span> <span>{{ $settings['contact_email'] ?? '' }}</span>
                  </a>
                </li>
                <li>
                  <i class="icon-location color-secondary" aria-hidden="true"></i>
                  <span class="d-inline-block">
                    <span class="color-secondary">Siège: </span> <span>{{ $settings['address'] ?? 'Cotonou, République du Bénin' }}</span>
                  </span>
                </li>
                <li>
                  <i class="icon-clock color-secondary" aria-hidden="true"></i>
                  <span class="d-inline-block"><span class="color-secondary">Lun - Ven: </span> <span>08:00 — 18:00</span></span>
                </li>
              </ul>
              <a href="{{ route('front.home') }}" class="btn btn-primary-200 mt-20 mb-50">
                <span>Nos Actions</span><i class="icon-arrow-right-up" aria-hidden="true"></i>
              </a>
            </div>
          </div>

          <div class="col-sm-12 col-md-12 col-lg-7 col-xl-7 d-flex justify-content-xl-end pt-70">
            <div class="contact-panel">
              <form wire:submit.prevent="sendMessage" class="contact-panel-form" novalidate>
                <h2 class="contact-panel-title">Envoyer un message</h2>
                <p class="contact-panel-desc mb-30">Remplissez le formulaire ci-dessous. Notre équipe vous répondra dans les plus brefs délais.</p>

                {{-- Retour au visiteur : succès, ou message enregistré sans notification e-mail --}}
                <div role="status" aria-live="polite">
                  @if($success)
                    <div class="contact-result mb-30 text-success fw-bold">
                      Merci ! Votre message a été transmis avec succès. Nous vous répondrons dans les meilleurs délais.
                    </div>
                  @endif
                  @if($warning)
                    <div class="contact-result mb-30 text-warning fw-bold">
                      {{ $warning }}
                    </div>
                  @endif
                </div>

                {{-- Honeypot anti-spam : invisible pour les humains, ignoré des lecteurs d'écran --}}
                <div style="position:absolute; left:-9999px; width:1px; height:1px; overflow:hidden;" aria-hidden="true">
                  <label for="contact-website">Ne pas remplir ce champ</label>
                  <input type="text" id="contact-website" wire:model="website" tabindex="-1" autocomplete="off">
                </div>

                <div class="row">
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="contact-name">Prénom</label>
                      <input type="text" id="contact-name" wire:model="name" class="form-control @error('name') is-invalid @enderror"
                             placeholder="Votre prénom" autocomplete="given-name" aria-required="true"
                             @error('name') aria-invalid="true" aria-describedby="contact-name-error" @enderror>
                      @error('name') <div class="invalid-feedback d-block" id="contact-name-error">{{ $message }}</div> @enderror
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="contact-last-name">Nom</label>
                      <input type="text" id="contact-last-name" wire:model="last_name" class="form-control @error('last_name') is-invalid @enderror"
                             placeholder="Votre nom" autocomplete="family-name"
                             @error('last_name') aria-invalid="true" aria-describedby="contact-last-name-error" @enderror>
                      @error('last_name') <div class="invalid-feedback d-block" id="contact-last-name-error">{{ $message }}</div> @enderror
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="contact-email">Adresse e-mail</label>
                      <input type="email" id="contact-email" wire:model="email" class="form-control @error('email') is-invalid @enderror"
                             placeholder="nom@exemple.com" autocomplete="email" aria-required="true"
                             @error('email') aria-invalid="true" aria-describedby="contact-email-error" @enderror>
                      @error('email') <div class="invalid-feedback d-block" id="contact-email-error">{{ $message }}</div> @enderror
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="contact-phone">Téléphone</label>
                      <input type="tel" id="contact-phone" wire:model="phone" class="form-control @error('phone') is-invalid @enderror"
                             placeholder="Ex: +229 ..." autocomplete="tel"
                             @error('phone') aria-invalid="true" aria-describedby="contact-phone-error" @enderror>
                      @error('phone') <div class="invalid-feedback d-block" id="contact-phone-error">{{ $message }}</div> @enderror
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="form-group">
                      <label for="contact-subject">Sujet de votre demande</label>
                      {{-- Select natif : le plugin nice-select est désactivé sur les champs Livewire (main.js) --}}
                      <select id="contact-subject" wire:model="subject" class="form-control @error('subject') is-invalid @enderror"
                              @error('subject') aria-invalid="true" aria-describedby="contact-subject-error" @enderror>
                        @foreach($subjects as $value => $label)
                          <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                      </select>
                      @error('subject') <div class="invalid-feedback d-block" id="contact-subject-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                      <label for="contact-message">Comment pouvons-nous vous aider ?</label>
                      <textarea id="contact-message" wire:model="message" class="form-control @error('message') is-invalid @enderror"
                                placeholder="Décrivez votre demande..." aria-required="true"
                                @error('message') aria-invalid="true" aria-describedby="contact-message-error" @enderror></textarea>
                      @error('message') <div class="invalid-feedback d-block" id="contact-message-error">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-xhight mt-10" wire:loading.attr="disabled" wire:target="sendMessage">
                      <span wire:loading.remove wire:target="sendMessage">Envoyer la demande</span>
                      <span wire:loading wire:target="sendMessage"><i class="fas fa-spinner fa-spin me-2" aria-hidden="true"></i>Envoi...</span>
                      <i class="icon-arrow-right-up" aria-hidden="true"></i>
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
</div>
