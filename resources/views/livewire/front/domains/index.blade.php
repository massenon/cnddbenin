<div>

    <!-- Page Title -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <h1 class="pagetitle-heading">Nos domaines d'intervention</h1>
            <p class="pagetitle-desc">Découvrez nos 8 piliers d'intervention pour construire une résilience communautaire durable et protéger le patrimoine naturel du Bénin.</p>
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb d-flex align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Domaines</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <!-- Services Layout 4 -->
    <section class="services-layout4 pt-130 pb-100">
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <div class="heading-layout2 text-center mb-50">
              <p class="heading-subtitle">Protéger la nature, améliorer la vie</p>
              <h2 class="heading-title">Un impact mesurable sur chaque levier du développement</h2>
            </div>
          </div>
        </div>
        <div class="row">
          @foreach($domains as $domain)
          <div class="col-sm-6 col-md-6 col-lg-4">
            <div class="service-item">
              <div class="service-body">
                <div class="service-icon">
                  <i class="{{ $domain->icon }}"></i>
                </div>
                <h3 class="service-title">
                  <a href="{{ route('front.domains.show', $domain->slug) }}">{{ $domain->title }}</a>
                </h3>
                <p class="service-desc">{{ $domain->description }}</p>
                
                {{-- On affiche quelques objectifs liés au domaine (simulés ici par les objectifs globaux pour le design) --}}
                <ul class="features-list-layout1 list-unstyled">
                  <li class="feature-item"><p class="feature-title mb-0">Action Communautaire</p></li>
                  <li class="feature-item"><p class="feature-title mb-0">Solutions Durables</p></li>
                </ul>

                <a href="{{ route('front.domains.show', $domain->slug) }}" class="btn btn-primary btn-link btn-underlined" aria-label="En savoir plus sur le domaine : {{ $domain->title }}">
                  <span>Plus d'infos</span> <i class="icon-arrow-right-up" aria-hidden="true"></i>
                </a>
              </div>
              <div class="service-overlay bg-overlay bg-overlay-primary">
                <div class="bg-img"><img src="{{ $domain->image_url }}" @imgsize($domain->image_url) loading="lazy" decoding="async" alt="{{ $domain->title }} : CNDD Bénin" title="{{ $domain->title }}"></div>
              </div>
              <span class="service-category">CNDD</span>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </section>

</div>