<div>
    <!-- ========================
       page title 
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Faire un don</h1>
            <p class="pagetitle-desc">Votre générosité est le moteur de nos actions. Chaque don contribue directement à la protection de la forêt de Hlanzoun et à l'autonomisation des communautés rurales.</p>
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Faire un don</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <section class="pb-80">
      <div class="container">
        <div class="row">
          <!-- Sidebar Info -->
          <div class="col-sm-12 col-md-12 col-lg-4">
            <aside class="sidebar has-marign-end sticky-top mb-50">
              <div class="widget widget-banner bg-overlay bg-overlay-primary overflow-hidden rounded-1">
                <div class="bg-img"><img src="{{ asset('assets/images/banners/projet_cnnd.webp') }}" @imgsize('assets/images/banners/projet_cnnd.webp') @srcset('assets/images/banners/projet_cnnd.webp', '(max-width: 768px) 100vw, 50vw') loading="lazy" decoding="async" alt="Projet de forêt soutenu par les dons à CNDD Bénin" title="Projet de forêt soutenu par les dons à CNDD Bénin"></div>
                <div class="widget-content">
                  <h2 class="widget-title">Une gestion transparente de vos dons</h2>
                  <p class="widget-desc">L'ONG CNDD s'engage à fournir un rapport d'impact annuel à chaque donateur, détaillant l'utilisation des fonds sur le terrain.
                  </p>
                  <ul class="contact-list list-unstyled">
                    @if(!empty($settings['phone']))
                    <li>
                      <a href="tel:{{ preg_replace('/[^+0-9]/', '', $settings['phone']) }}">
                        <i class="contact-icon icon-phone" aria-hidden="true"></i> <span>{{ $settings['phone'] }}</span>
                      </a>
                    </li>
                    @endif
                    <li>
                      <span class="d-inline-block"><i class="contact-icon icon-location" aria-hidden="true"></i> <span>{{ $settings['address'] ?? 'Cotonou, République du Bénin' }}</span></span>
                    </li>
                  </ul>
                  <a href="{{ route('front.contact') }}" class="btn btn-white-style2 mt-30 btn-block">
                    <span> Contactez-nous </span>
                    <i class="icon-arrow-right-up" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </aside>
          </div>

          <!-- Formulaire de Don -->
          <div class="col-sm-12 col-md-12 col-lg-8">
            <div class="contact-panel">
              @if($success)
                <div role="status" class="alert alert-success border-0 shadow-sm p-4 rounded-4 text-center">
                    <i class="fi fi-rr-heart fs-1 d-block mb-3" aria-hidden="true"></i>
                    <h2 class="h4 text-success">Merci pour votre soutien !</h2>
                    <p>Votre promesse de don a été enregistrée. Notre service financier vous contactera par e-mail ou par téléphone pour les modalités de transfert sécurisé.</p>
                    <button type="button" wire:click="$set('success', false)" class="btn btn-primary mt-3">Faire un autre don</button>
                </div>
              @else
              <form wire:submit.prevent="submitDonation" class="contact-panel-form" novalidate>
                <h2 class="contact-panel-title">Formulaire de Contribution</h2>
                <p class="contact-panel-desc mb-30">Veuillez renseigner les informations ci-dessous pour soutenir nos projets de conservation au Bénin. Les champs marqués d'un astérisque (<span aria-hidden="true">*</span><span class="visually-hidden">étoile</span>) sont obligatoires.</p>

                @include('partials.front.honeypot', ['id' => 'donation-website'])

                {{-- Erreur générale (limite d'envois, erreur technique) --}}
                <div role="alert">
                  @error('form') <div class="alert alert-danger border-0 mb-30">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                  <!-- Sélection du Montant : les boutons modifient l'état côté navigateur (aucun aller-retour serveur par clic) -->
                  <div class="col-sm-12 mb-4">
                    <div id="donation-amount-label" class="form-label fw-bold">Montant du don (FCFA) <span class="text-danger" aria-hidden="true">*</span></div>
                    <div class="amount-buttons mb-3" role="group" aria-labelledby="donation-amount-label">
                      @foreach(\App\Livewire\Front\SupportPage::AMOUNTS as $value)
                        <button type="button"
                                class="btn btn-sm {{ (int) $amount === $value ? 'btn-primary' : 'btn-outline-secondary' }}"
                                x-on:click="$wire.amount = {{ $value }}"
                                x-bind:class="Number($wire.amount) === {{ $value }} ? 'btn-primary' : 'btn-outline-secondary'"
                                aria-pressed="{{ (int) $amount === $value ? 'true' : 'false' }}"
                                x-bind:aria-pressed="Number($wire.amount) === {{ $value }} ? 'true' : 'false'">{{ number_format($value, 0, ',', ' ') }} F</button>
                      @endforeach
                    </div>
                    <label for="donation-amount" class="form-label">Ou saisissez un autre montant</label>
                    <input type="number" id="donation-amount" wire:model="amount" inputmode="numeric" min="500" step="500"
                           class="form-control @error('amount') is-invalid @enderror" placeholder="Autre montant (500 F minimum)"
                           aria-required="true" aria-describedby="donation-amount-help @error('amount') donation-amount-error @enderror"
                           @error('amount') aria-invalid="true" @enderror>
                    <div id="donation-amount-help" class="form-text small">Montant minimum : 500 FCFA.</div>
                    @error('amount') <div class="invalid-feedback d-block" id="donation-amount-error">{{ $message }}</div> @enderror
                  </div>

                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="donation-firstname">Prénom <span class="text-danger" aria-hidden="true">*</span></label>
                      <input type="text" id="donation-firstname" wire:model="firstname" class="form-control @error('firstname') is-invalid @enderror"
                             placeholder="Votre prénom" autocomplete="given-name" aria-required="true"
                             @error('firstname') aria-invalid="true" aria-describedby="donation-firstname-error" @enderror>
                      @error('firstname') <div class="invalid-feedback d-block" id="donation-firstname-error">{{ $message }}</div> @enderror
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="donation-lastname">Nom <span class="text-danger" aria-hidden="true">*</span></label>
                      <input type="text" id="donation-lastname" wire:model="lastname" class="form-control @error('lastname') is-invalid @enderror"
                             placeholder="Votre nom" autocomplete="family-name" aria-required="true"
                             @error('lastname') aria-invalid="true" aria-describedby="donation-lastname-error" @enderror>
                      @error('lastname') <div class="invalid-feedback d-block" id="donation-lastname-error">{{ $message }}</div> @enderror
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="donation-email">Adresse e-mail <span class="text-danger" aria-hidden="true">*</span></label>
                      <input type="email" id="donation-email" wire:model="email" class="form-control @error('email') is-invalid @enderror"
                             placeholder="email@exemple.com" autocomplete="email" aria-required="true"
                             @error('email') aria-invalid="true" aria-describedby="donation-email-error" @enderror>
                      @error('email') <div class="invalid-feedback d-block" id="donation-email-error">{{ $message }}</div> @enderror
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="donation-phone">Téléphone (WhatsApp) <span class="text-danger" aria-hidden="true">*</span></label>
                      <input type="tel" id="donation-phone" wire:model="phone" class="form-control @error('phone') is-invalid @enderror"
                             placeholder="+229 ..." autocomplete="tel" aria-required="true"
                             @error('phone') aria-invalid="true" aria-describedby="donation-phone-error" @enderror>
                      @error('phone') <div class="invalid-feedback d-block" id="donation-phone-error">{{ $message }}</div> @enderror
                    </div>
                  </div>

                  <div class="col-sm-12">
                    <div class="form-group">
                      <label for="donation-project">Affecter mon don à :</label>
                      <select id="donation-project" wire:model="project_id" class="form-control @error('project_id') is-invalid @enderror"
                              @error('project_id') aria-invalid="true" aria-describedby="donation-project-error" @enderror>
                        <option value="">Projets les plus urgents (Général)</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->title }}</option>
                        @endforeach
                      </select>
                      @error('project_id') <div class="invalid-feedback d-block" id="donation-project-error">{{ $message }}</div> @enderror
                    </div>
                  </div>

                  <div class="col-12">
                    <fieldset class="form-fieldset">
                      <legend>Méthode de paiement souhaitée</legend>
                      <div class="d-flex flex-wrap checkbox-controls">
                        <div class="custom-control custom-checkbox mb-20">
                          <input type="radio" class="custom-control-input" wire:model="payment_method" value="momo" id="momo" name="payment_method">
                          <label class="custom-control-label" for="momo">Mobile Money (MTN/Moov)</label>
                        </div>
                        <div class="custom-control custom-checkbox mb-20">
                          <input type="radio" class="custom-control-input" wire:model="payment_method" value="card" id="card" name="payment_method">
                          <label class="custom-control-label" for="card">Carte bancaire</label>
                        </div>
                        <div class="custom-control custom-checkbox mb-20">
                          <input type="radio" class="custom-control-input" wire:model="payment_method" value="virement" id="virement" name="payment_method">
                          <label class="custom-control-label" for="virement">Virement bancaire</label>
                        </div>
                      </div>
                      @error('payment_method') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </fieldset>
                  </div>

                  <div class="col-12">
                    <div class="form-group">
                      <label for="donation-message">Laissez-nous un message (optionnel)</label>
                      <textarea id="donation-message" wire:model="message" class="form-control @error('message') is-invalid @enderror"
                                placeholder="Un mot pour encourager nos équipes..."
                                @error('message') aria-invalid="true" aria-describedby="donation-message-error" @enderror></textarea>
                      @error('message') <div class="invalid-feedback d-block" id="donation-message-error">{{ $message }}</div> @enderror
                    </div>
                  </div>

                  <div class="col-12">
                    <button type="submit" class="btn btn-primary btn-block btn-xhight mt-10" wire:loading.attr="disabled" wire:target="submitDonation">
                        <span wire:loading.remove wire:target="submitDonation">Envoyer ma promesse de don</span>
                        <span wire:loading wire:target="submitDonation"><i class="fas fa-spinner fa-spin me-2" aria-hidden="true"></i>Traitement…</span>
                        <i class="icon-arrow-right-up" aria-hidden="true"></i>
                    </button>
                    <p class="small mt-30 mb-0 fst-italic">
                      En soumettant ce formulaire, vous acceptez que l'ONG CNDD utilise vos données pour vous recontacter concernant votre don, conformément à notre politique de protection des données.
                    </p>
                  </div>
                </div>
              </form>
              @endif
            </div>
          </div>
        </div>
      </div>
    </section>
</div>
