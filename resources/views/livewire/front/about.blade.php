<div>
    
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <h1 class="pagetitle-heading">Qui sommes-nous ?</h1>
            <p class="pagetitle-desc">{{ $settings['slogan'] ?? 'Protéger la nature, améliorer la vie' }}</p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('front.objectives') }}" class="btn btn-white-style2 mb-10 mx-3">
                <span>Nos Objectifs</span>
                <i class="icon-arrow-right-up" aria-hidden="true"></i>
              </a>
              <a href="{{ route('front.donations') }}" class="btn btn-white btn-outlined mb-10 mx-3">
                <span>Nous Soutenir</span>
              </a>
            </div>
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Qui sommes-nous ?</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================
      About Layout 1 (Mission)
    =========================== -->
    <section class="about-layout1 overflow-x-hidden pb-90">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-sm-12 col-md-12 col-lg-6 col-xl-7">
            <div class="heading-layout2">
              <h2 class="heading-title mb-50">Agir aux côtés des communautés pour un avenir durable au Bénin.</h2>
            </div>
            <div class="about-img">
              <img src="{{ asset('assets/images/about/apropros-cndd.webp') }}" @srcset('assets/images/about/apropros-cndd.webp', '(max-width: 768px) 100vw, 50vw') alt="Mission CNDD" title="Mission CNDD" class="w-100" loading="lazy" decoding="async" width="1280" height="960">
              <div class="about-banner">
                <h3 class="banner-text mb-0">Un engagement concret pour la biodiversité et la sécurité alimentaire.</h3>
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-6 col-xl-5">
            <div class="about-text">
              <p class="heading-subtitle">Notre Mission</p>
              <p class="color-primary-200 mb-30 fw-bold" style="font-size: 1.1rem; line-height: 1.6;">
                {{ $settings['mission'] ?? '' }}
              </p>
              <p class="mb-30">
                L’objectif global de l’ONG <span> Communautés Nature & Développement Durable </span> est de contribuer à la protection de l’environnement et à la promotion d’un développement durable et inclusif au profit des communautés locales, en particulier les femmes, les jeunes et les groupes vulnérables.
              </p>
              <div class="d-flex flex-wrap align-items-center mb-50">
                <a href="{{ route('front.contact') }}" class="btn btn-primary mr-30">
                  <span>Devenir Partenaire</span>
                  <i class="icon-arrow-right-up" aria-hidden="true"></i>
                </a>
              </div>
              <ul class="features-list-layout3 list-unstyled">
                <li class="feature-item">
                  <p class="feature-title mb-0">Experts en gestion durable des ressources</p>
                </li>
                <li class="feature-item">
                  <p class="feature-title mb-0">Acteurs de proximité et de dialogue multi-acteurs</p>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================
      Banner Layout 4 (Vision)
    =========================== -->
    <section class="banner-layout4 py-0">
      <div class="container-fluid px-0">
        <div class="row row-gutter-0 align-items-center bg-primary-300">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 d-flex banner-text-col flex-column">
            <div class="banner-text-wrap">
              <div class="banner-text">
                <div class="heading-layout2 heading-light mb-50">
                  <p class="heading-subtitle color-secondary">Notre Vision à long terme</p>
                  <h2 class="heading-title mb-30">Construire des communautés rurales résilientes et prospères.</h2>
                  <p class="heading-desc" style="font-size: 1.2rem;">
                    {{ $settings['vision'] ?? '' }}
                  </p>
                </div>
              </div>
              <div class="accordion accordion-light" id="accordion1">
                <div class="accordion-item">
                  <h3 class="accordion-header">
                    <button class="accordion-title" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">Protection de la Biodiversité</button>
                  </h3>
                  <div id="collapse1" class="collapse show" data-bs-parent="#accordion1">
                    <div class="accordion-body">
                      <p>Nous promouvons la préservation des écosystèmes (forêts, zones humides, terres agricoles) et la gestion durable des ressources naturelles au Bénin.</p>
                    </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h3 class="accordion-header">
                    <button class="accordion-title collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">Innovation & Recherche-Action</button>
                  </h3>
                  <div id="collapse2" class="collapse" data-bs-parent="#accordion1">
                    <div class="accordion-body">
                      <p>Usage d’innovations technologiques et numériques au service de l’environnement et du développement des communautés locales.</p>
                    </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h3 class="accordion-header">
                    <button class="accordion-title collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">Égalité de Genre</button>
                  </h3>
                  <div id="collapse3" class="collapse" data-bs-parent="#accordion1">
                    <div class="accordion-body">
                      <p>Valorisation du leadership des femmes et des jeunes par une intégration systématique du genre dans toutes nos interventions.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6">
            <div class="banner-img">
              <img src="{{ asset('assets/images/banners/community_dialogue.webp') }}" @srcset('assets/images/banners/community_dialogue.webp', '(max-width: 768px) 100vw, 50vw') alt="Engagement Communautaire CNDD" title="Engagement Communautaire CNDD" class="w-100" loading="lazy" decoding="async" width="960" height="1280">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================
     Domaines d'action (Ancien Pricing Layout 2)
    =========================== -->
    <section class="pricing-layout2 pt-130">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 offset-xl-3">
            <div class="heading-layout2 text-center px-xl-5 mb-50">
              <p class="heading-subtitle">Nos Piliers d'intervention</p>
              <h2 class="heading-title">Une expertise pluridisciplinaire au service du développement durable.</h2>
            </div>
          </div>
        </div>
        <div class="pricing-container">
          <!-- Item 1 -->
          <div class="pricing-item d-flex">
            <div class="pricing-img">
              <div class="bg-img"><img src="{{ asset('assets/images/banners/agro-cndd.webp') }}" @imgsize('assets/images/banners/agro-cndd.webp') @srcset('assets/images/banners/agro-cndd.webp', '(max-width: 768px) 100vw, 50vw') loading="lazy" decoding="async" alt="Agriculture durable : techniques agroécologiques" title="Agriculture durable : techniques agroécologiques"></div>
            </div>
            <div class="pricing-widget">
              <div class="pricing-body">
                <h3 class="pricing-title">Agriculture Durable</h3>
                <p class="pricing-desc">Soutenir le développement d’une agriculture respectueuse de l’environnement et contribuant au renforcement de la sécurité alimentaire.</p>
                <ul class="features-list-layout2 list-unstyled mb-30">
                  <li class="feature-item"><p class="feature-title mb-0">Techniques Agroécologiques</p></li>
                  <li class="feature-item"><p class="feature-title mb-0">Résilience Climatique</p></li>
                </ul>
                <div class="pricing-icon"><i class="icon-garbage-3" aria-hidden="true"></i></div>
              </div>
            </div>
          </div>
          <!-- Item 2 -->
          <div class="pricing-item d-flex">
            <div class="pricing-img">
              <div class="bg-img"><img src="{{ asset('assets/images/banners/eco-cndd.webp') }}" @imgsize('assets/images/banners/eco-cndd.webp') @srcset('assets/images/banners/eco-cndd.webp', '(max-width: 768px) 100vw, 50vw') loading="lazy" decoding="async" alt="Préservation de l'environnement et de la faune" title="Préservation de l'environnement et de la faune"></div>
            </div>
            <div class="pricing-widget">
              <div class="pricing-body">
                <h3 class="pricing-title">Environnement</h3>
                <p class="pricing-desc">Préservation des écosystèmes fragiles comme la forêt de Hlanzoun et restauration des zones humides dégradées.</p>
                <ul class="features-list-layout2 list-unstyled mb-30">
                  <li class="feature-item"><p class="feature-title mb-0">Conservation de la Faune</p></li>
                  <li class="feature-item"><p class="feature-title mb-0">Reboisement Participatif</p></li>
                </ul>
                <div class="pricing-icon"><i class="icon-garbage-truck-3" aria-hidden="true"></i></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>


</div>