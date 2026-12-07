<div>
    <section class="page-title-layout3 page-title-light bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12">
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb mb-20">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('front.jobs.index') }}">Recrutement</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $job->title }}</li>
              </ol>
            </nav>
            <h1 class="pagetitle-heading">{{ $job->title }}</h1>
          </div>
        </div>
      </div>
    </section>

    <section class="pt-80 pb-80">
      <div class="container">
        <div class="row">
          <!-- Description de l'offre -->
          <div class="col-lg-8">
            <div class="text-block mb-50">
              <h2 class="text-block-title">Description du poste</h2>
              <div class="text-block-desc">
                  {!! \App\Support\HtmlSanitizer::clean($job->description, 3) !!}
              </div>
            </div>

            <!-- FORMULAIRE DE CANDIDATURE (conforme job-apply) -->
            <div class="contact-panel p-4 p-md-5 bg-light rounded shadow-sm mt-5">
              @if($submitted)
                <div role="status" class="alert alert-success border-0 p-4 text-center">
                    <i class="icon-check-circle fs-1 d-block mb-2" aria-hidden="true"></i>
                    <h3 class="h4">Candidature transmise avec succès !</h3>
                    <p>Notre équipe RH étudiera votre dossier et reviendra vers vous très prochainement.</p>
                </div>
              @else
              <form wire:submit.prevent="submitApplication" novalidate>
                <h2 class="contact-panel-title">Postuler en ligne</h2>
                <p class="mb-30 small">Les champs marqués d'un astérisque (<span aria-hidden="true">*</span><span class="visually-hidden">étoile</span>) sont obligatoires. Préparez votre CV au format PDF.</p>

                @include('partials.front.honeypot', ['id' => 'job-website'])

                {{-- Erreur générale (limite d'envois) --}}
                <div role="alert">
                  @error('form') <div class="alert alert-danger border-0 mb-30">{{ $message }}</div> @enderror
                </div>

                <!-- Infos de base -->
                <div class="row g-3">
                    <div class="col-md-6"><div class="form-group">
                        <label for="job-surname">Nom <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" id="job-surname" wire:model="surname" class="form-control @error('surname') is-invalid @enderror" placeholder="Votre nom" autocomplete="family-name" aria-required="true" @error('surname') aria-invalid="true" aria-describedby="job-surname-error" @enderror>
                        @error('surname') <div class="invalid-feedback d-block" id="job-surname-error">{{ $message }}</div> @enderror
                    </div></div>
                    <div class="col-md-6"><div class="form-group">
                        <label for="job-firstname">Prénom <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="text" id="job-firstname" wire:model="firstname" class="form-control @error('firstname') is-invalid @enderror" placeholder="Votre prénom" autocomplete="given-name" aria-required="true" @error('firstname') aria-invalid="true" aria-describedby="job-firstname-error" @enderror>
                        @error('firstname') <div class="invalid-feedback d-block" id="job-firstname-error">{{ $message }}</div> @enderror
                    </div></div>
                    <div class="col-md-6"><div class="form-group">
                        <label for="job-email">Adresse e-mail <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="email" id="job-email" wire:model="email" class="form-control @error('email') is-invalid @enderror" placeholder="nom@exemple.com" autocomplete="email" aria-required="true" @error('email') aria-invalid="true" aria-describedby="job-email-error" @enderror>
                        @error('email') <div class="invalid-feedback d-block" id="job-email-error">{{ $message }}</div> @enderror
                    </div></div>
                    <div class="col-md-6"><div class="form-group">
                        <label for="job-phone">Téléphone <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="tel" id="job-phone" wire:model="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="+229 ..." autocomplete="tel" aria-required="true" @error('phone') aria-invalid="true" aria-describedby="job-phone-error" @enderror>
                        @error('phone') <div class="invalid-feedback d-block" id="job-phone-error">{{ $message }}</div> @enderror
                    </div></div>
                </div>

                <!-- Parcours Académique -->
                <h3 class="h6 mt-4 border-bottom pb-2">Parcours académique</h3>
                @foreach($educations as $index => $edu)
                <div class="row g-2 mb-3 bg-white p-2 rounded" wire:key="edu-{{ $index }}" role="group" aria-label="Diplôme n°{{ $index + 1 }}">
                    <div class="col-md-5">
                        <label for="edu-title-{{ $index }}" class="visually-hidden">Diplôme n°{{ $index + 1 }}</label>
                        <input type="text" id="edu-title-{{ $index }}" wire:model="educations.{{$index}}.diploma_title" class="form-control form-control-sm @error('educations.'.$index.'.diploma_title') is-invalid @enderror" placeholder="Diplôme" @error('educations.'.$index.'.diploma_title') aria-invalid="true" aria-describedby="edu-title-error-{{ $index }}" @enderror>
                    </div>
                    <div class="col-md-4">
                        <label for="edu-school-{{ $index }}" class="visually-hidden">École du diplôme n°{{ $index + 1 }}</label>
                        <input type="text" id="edu-school-{{ $index }}" wire:model="educations.{{$index}}.school_name" class="form-control form-control-sm" placeholder="École">
                    </div>
                    <div class="col-md-3">
                        <label for="edu-year-{{ $index }}" class="visually-hidden">Année d'obtention du diplôme n°{{ $index + 1 }}</label>
                        <input type="number" id="edu-year-{{ $index }}" wire:model="educations.{{$index}}.year_end" class="form-control form-control-sm @error('educations.'.$index.'.year_end') is-invalid @enderror" placeholder="Année d'obtention" inputmode="numeric" min="1950" max="{{ date('Y') + 1 }}" @error('educations.'.$index.'.year_end') aria-invalid="true" aria-describedby="edu-year-error-{{ $index }}" @enderror>
                    </div>
                    @error('educations.'.$index.'.diploma_title') <div class="col-12 invalid-feedback d-block" id="edu-title-error-{{ $index }}">{{ $message }}</div> @enderror
                    @error('educations.'.$index.'.year_end') <div class="col-12 invalid-feedback d-block" id="edu-year-error-{{ $index }}">{{ $message }}</div> @enderror
                    @if(count($educations) > 1)
                    <div class="col-12 text-end">
                        <button type="button" wire:click="removeEducation({{ $index }})" class="btn btn-sm btn-outline-secondary" aria-label="Retirer le diplôme n°{{ $index + 1 }}">Retirer cette ligne</button>
                    </div>
                    @endif
                </div>
                @endforeach
                <button type="button" wire:click="addEducation" class="btn btn-sm btn-secondary mb-4">+ Ajouter un diplôme</button>

                <!-- Expériences -->
                <h3 class="h6 mt-2 border-bottom pb-2">Expériences professionnelles</h3>
                @foreach($experiences as $index => $exp)
                <div class="row g-2 mb-3 bg-white p-2 rounded" wire:key="exp-{{ $index }}" role="group" aria-label="Expérience n°{{ $index + 1 }}">
                    <div class="col-md-6">
                        <label for="exp-company-{{ $index }}" class="visually-hidden">Entreprise de l'expérience n°{{ $index + 1 }}</label>
                        <input type="text" id="exp-company-{{ $index }}" wire:model="experiences.{{$index}}.company" class="form-control form-control-sm @error('experiences.'.$index.'.company') is-invalid @enderror" placeholder="Entreprise" @error('experiences.'.$index.'.company') aria-invalid="true" aria-describedby="exp-company-error-{{ $index }}" @enderror>
                    </div>
                    <div class="col-md-6">
                        <label for="exp-post-{{ $index }}" class="visually-hidden">Poste occupé, expérience n°{{ $index + 1 }}</label>
                        <input type="text" id="exp-post-{{ $index }}" wire:model="experiences.{{$index}}.post_title" class="form-control form-control-sm" placeholder="Poste">
                    </div>
                    <div class="col-md-4">
                        <label for="exp-start-{{ $index }}" class="visually-hidden">Année de début, expérience n°{{ $index + 1 }}</label>
                        <input type="number" id="exp-start-{{ $index }}" wire:model="experiences.{{$index}}.year_start" class="form-control form-control-sm @error('experiences.'.$index.'.year_start') is-invalid @enderror" placeholder="Année de début" inputmode="numeric" min="1950" max="{{ date('Y') + 1 }}" @error('experiences.'.$index.'.year_start') aria-invalid="true" aria-describedby="exp-start-error-{{ $index }}" @enderror>
                    </div>
                    <div class="col-md-4">
                        <label for="exp-end-{{ $index }}" class="visually-hidden">Année de fin, expérience n°{{ $index + 1 }}</label>
                        <input type="number" id="exp-end-{{ $index }}" wire:model="experiences.{{$index}}.year_end" class="form-control form-control-sm @error('experiences.'.$index.'.year_end') is-invalid @enderror" placeholder="Année de fin (vide si en cours)" inputmode="numeric" min="1950" max="{{ date('Y') + 1 }}" @error('experiences.'.$index.'.year_end') aria-invalid="true" aria-describedby="exp-end-error-{{ $index }}" @enderror>
                    </div>
                    <div class="col-md-4 d-flex align-items-center">
                        <div class="form-check mb-0">
                            <input type="checkbox" class="form-check-input" id="exp-current-{{ $index }}" wire:model="experiences.{{$index}}.is_current">
                            <label class="form-check-label small" for="exp-current-{{ $index }}">Poste actuel</label>
                        </div>
                    </div>
                    @error('experiences.'.$index.'.company') <div class="col-12 invalid-feedback d-block" id="exp-company-error-{{ $index }}">{{ $message }}</div> @enderror
                    @error('experiences.'.$index.'.year_start') <div class="col-12 invalid-feedback d-block" id="exp-start-error-{{ $index }}">{{ $message }}</div> @enderror
                    @error('experiences.'.$index.'.year_end') <div class="col-12 invalid-feedback d-block" id="exp-end-error-{{ $index }}">{{ $message }}</div> @enderror
                    @if(count($experiences) > 1)
                    <div class="col-12 text-end">
                        <button type="button" wire:click="removeExperience({{ $index }})" class="btn btn-sm btn-outline-secondary" aria-label="Retirer l'expérience n°{{ $index + 1 }}">Retirer cette ligne</button>
                    </div>
                    @endif
                </div>
                @endforeach
                <button type="button" wire:click="addExperience" class="btn btn-sm btn-secondary mb-4">+ Ajouter une expérience</button>

                <!-- Documents -->
                <h3 class="h6 mt-2 border-bottom pb-2">Documents</h3>
                <p class="small text-muted mb-2" id="job-files-help">CV et lettre de motivation : PDF, 3 Mo maximum. Pièce d'identité : PDF, JPG ou PNG, 2 Mo maximum.</p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="job-cv">CV (PDF) <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="file" id="job-cv" wire:model="cv" accept="application/pdf,.pdf" class="form-control @error('cv') is-invalid @enderror" aria-required="true" aria-describedby="job-files-help @error('cv') job-cv-error @enderror" @error('cv') aria-invalid="true" @enderror>
                        <div wire:loading wire:target="cv" role="status" class="small text-muted mt-1">Téléversement du CV en cours…</div>
                        @error('cv') <div class="invalid-feedback d-block" id="job-cv-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="job-letter">Lettre de motivation (PDF)</label>
                        <input type="file" id="job-letter" wire:model="motivation_letter" accept="application/pdf,.pdf" class="form-control @error('motivation_letter') is-invalid @enderror" aria-describedby="job-files-help @error('motivation_letter') job-letter-error @enderror" @error('motivation_letter') aria-invalid="true" @enderror>
                        <div wire:loading wire:target="motivation_letter" role="status" class="small text-muted mt-1">Téléversement de la lettre en cours…</div>
                        @error('motivation_letter') <div class="invalid-feedback d-block" id="job-letter-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-12">
                        <label for="job-idcard">Carte d'identité / Passeport (PDF, JPG ou PNG) <span class="text-danger" aria-hidden="true">*</span></label>
                        <input type="file" id="job-idcard" wire:model="id_card" accept="application/pdf,image/jpeg,image/png,.pdf,.jpg,.jpeg,.png" class="form-control @error('id_card') is-invalid @enderror" aria-required="true" aria-describedby="job-files-help @error('id_card') job-idcard-error @enderror" @error('id_card') aria-invalid="true" @enderror>
                        <div wire:loading wire:target="id_card" role="status" class="small text-muted mt-1">Téléversement de la pièce d'identité en cours…</div>
                        @error('id_card') <div class="invalid-feedback d-block" id="job-idcard-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mt-40">
                  <button type="submit" class="btn btn-primary btn-icon icon" wire:loading.attr="disabled" wire:target="submitApplication,cv,motivation_letter,id_card">
                    <span wire:loading.remove wire:target="submitApplication">Envoyer ma candidature</span>
                    <span wire:loading wire:target="submitApplication"><i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Traitement…</span>
                    <i class="icon-arrow-right-up" aria-hidden="true"></i>
                  </button>
                </div>
              </form>
              @endif
            </div>
          </div>

          <!-- Sidebar Infos Offre -->
          <div class="col-lg-4">
            <aside class="sidebar has-marign-start sticky-top">
              <div class="widget widget-banner bg-overlay bg-overlay-primary p-4 rounded text-white">
                <h2 class="h5 text-white">Récapitulatif</h2>
                <ul class="contact-list list-unstyled small">
                  <li class="mb-2"><i class="icon-location mr-2" aria-hidden="true"></i><strong>Lieu :</strong> {{ $job->location }}</li>
                  <li class="mb-2"><i class="icon-calendar mr-2" aria-hidden="true"></i><strong>Date limite :</strong> {{ $job->deadline->format('d/m/Y') }}</li>
                  <li><i class="icon-garbage-truck-3 mr-2" aria-hidden="true"></i><strong>Département :</strong> {{ $job->department->name }}</li>
                </ul>
              </div>
            </aside>
          </div>
        </div>
      </div>
    </section>
</div>