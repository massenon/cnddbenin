<div>
    <section class="page-title-layout3 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <h1 class="pagetitle-heading">Nos projets sur le terrain</h1>
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Projets</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <section class="services-layout1 pt-130 pb-90">
      <div class="container">
        <div class="row">
          @forelse($projects as $project)
          <!-- Projet Item -->
          <div class="col-sm-12 col-md-12 col-lg-6">
            <div class="service-item d-flex flex-column flex-sm-row shadow-sm rounded-4 mb-4 overflow-hidden bg-white">
              <div class="service-img" style="min-width: 200px;">
                <img src="{{ asset('storage/'.$project->thumbnail) }}" @imgsize('storage/'.$project->thumbnail) @srcset('storage/'.$project->thumbnail, '(max-width: 576px) 100vw, (max-width: 992px) 50vw, 400px') alt="{{ $project->title }}" title="{{ $project->title }}" style="height: 100%; width: 100%; object-fit: cover;" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif decoding="async">
              </div>
              <div class="service-body p-4">
                <div class="service-category">
                  <span>{{ $project->category->name ?? 'Impact' }}</span>
                </div>
                <h2 class="service-title" style="font-size: 1.2rem; line-height: 1.4;">
                  <a href="{{ route('front.projects.show', $project->public_slug) }}">{{ $project->title }}</a>
                </h2>
                <p class="service-desc" style="font-size: 0.9rem;">{{ Str::limit($project->description, 130) }}</p>
                <div class="divider"></div>
                <a href="{{ route('front.projects.show', $project->public_slug) }}" class="btn btn-primary-200 btn-link btn-underlined" aria-label="En savoir plus sur le projet : {{ $project->title }}">
                  <span>En savoir plus</span>
                  <i class="icon-arrow-right-up" aria-hidden="true"></i>
                </a>
              </div>
            </div>
          </div>
          @empty
          <div class="col-12 text-center py-5">
              <p class="h4 text-muted">Aucun projet n'est listé pour le moment.</p>
          </div>
          @endforelse
        </div>

        <div class="row">
          <div class="col-12 text-center mt-40">
             {{ $projects->links() }}
          </div>
        </div>
      </div>
    </section>
</div>