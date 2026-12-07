<div>
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <h1 class="pagetitle-heading">Recrutement et carrières</h1>
            <p class="pagetitle-desc">Rejoignez une équipe passionnée et contribuez activement à la protection de la nature et au développement des communautés au Bénin.</p>
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Recrutement</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <section class="services-layout1 pt-130 pb-90">
      <div class="container">
        <div class="row">
          @forelse($jobs as $job)
          <div class="col-sm-12 col-md-12 col-lg-6">
            <div class="service-item d-flex shadow-sm rounded-0 mb-4 bg-white">
              <div class="service-body p-4">
                <div class="service-category">
                  <span>{{ $job->department->name }}</span>
                </div>
                <h2 class="service-title">
                  <a href="{{ route('front.jobs.show', $job->public_slug) }}">{{ $job->title }}</a>
                </h2>
                <p class="service-desc">Type: <strong>{{ strtoupper($job->job_type) }}</strong> | Lieu: <strong>{{ $job->location }}</strong></p>
                <div class="divider"></div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted"><i class="icon-calendar mr-1" aria-hidden="true"></i>Date limite : {{ $job->deadline->format('d/m/Y') }}</span>
                    <a href="{{ route('front.jobs.show', $job->public_slug) }}" class="btn btn-primary btn-link btn-underlined" aria-label="Consulter l'offre et postuler : {{ $job->title }}">
                        <span>Consulter & Postuler</span>
                        <i class="icon-arrow-right-up" aria-hidden="true"></i>
                    </a>
                </div>
              </div>
            </div>
          </div>
          @empty
          <div class="col-12 text-center py-5">
              <p class="h4 text-muted">Aucune offre n'est disponible pour le moment. Revenez bientôt !</p>
          </div>
          @endforelse
        </div>
        <div class="row mt-4">
            <div class="col-12 text-center">{{ $jobs->links() }}</div>
        </div>
      </div>
    </section>
</div>