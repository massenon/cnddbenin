<div>
    <!-- Page Title -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <h1 class="pagetitle-heading">{{ $pageTitle }}</h1>
            <p class="pagetitle-desc">La CNDD s'engage dans une démarche de transparence totale envers ses partenaires, ses donateurs et les communautés locales.</p>
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $pageTitle }}</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <!-- Documents Grid -->
    <section class="services-layout4 pt-130 pb-100">
      <div class="container">
        <div class="row">
          @forelse($documents as $doc)
          <div class="col-sm-6 col-md-6 col-lg-4">
            <div class="service-item shadow-sm border-0 rounded-4 mb-4">
              <div class="service-body">
                <div class="service-icon">
                  <i class="btn-icon icon-file-pdf text-danger" aria-hidden="true"></i>
                </div>
                <h2 class="service-title">
                  <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" rel="noopener noreferrer">{{ $doc->title }}<span class="visually-hidden"> (PDF, nouvel onglet)</span></a>
                </h2>
                <p class="service-desc">
                    Document officiel publié le {{ $doc->created_at->format('d/m/Y') }}.<br>
                    Format: <strong>PDF</strong>
                </p>
                <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-link btn-underlined" aria-label="Télécharger : {{ $doc->title }} (PDF, nouvel onglet)">
                  <span>Télécharger</span> <i class="icon-arrow-right-up" aria-hidden="true"></i>
                </a>
              </div><!-- /.service-body -->
              
              <div class="service-overlay bg-overlay bg-overlay-primary">
                <div class="bg-img"><img src="{{ asset('assets/images/backgrounds/process_cndd.webp') }}" @imgsize('assets/images/backgrounds/process_cndd.webp') @srcset('assets/images/backgrounds/process_cndd.webp', '100vw') loading="lazy" decoding="async" alt="Méthode d'intervention de CNDD Bénin auprès des communautés" title="Méthode d'intervention de CNDD Bénin auprès des communautés"></div>
              </div>
            </div>
          </div>
          @empty
          <div class="col-12 text-center py-5">
              <p class="h4 text-muted">Aucun document disponible dans cette section.</p>
          </div>
          @endforelse
        </div>

        <div class="row mt-4">
          <div class="col-12 text-center">
            {{ $documents->links() }}
          </div>
        </div>
      </div>
    </section>
</div>