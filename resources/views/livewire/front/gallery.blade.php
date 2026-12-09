<div>

    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <h1 class="pagetitle-heading">Médiathèque photos</h1>
            <p class="pagetitle-desc">Immersion visuelle au cœur de nos projets de conservation et de développement durable auprès des communautés locales du Bénin.</p>
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Médiathèque</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================
     gallery 
    =========================== -->
    <section class="gallery pt-130 pb-90">
      <div class="container">
        <div class="row">
          @forelse($allImages as $index => $imagePath)
                    <div class="col-sm-6 col-md-4 col-lg-4">
            <div class="gallery-img">
              <a class="popup-gallery-item" href="{{ asset('storage/' . $imagePath) }}" aria-label="Agrandir la photo n°{{ $allImages->firstItem() + $index }} de la médiathèque">
                <i class="fas fa-plus" aria-hidden="true"></i>
              </a>
              <img src="{{ asset('storage/' . $imagePath) }}" @imgsize('storage/'.$imagePath) @srcset('storage/'.$imagePath, '(max-width: 576px) 100vw, (max-width: 992px) 50vw, 400px') alt="Photo n°{{ $allImages->firstItem() + $index }} de la médiathèque CNDD : action de terrain au Bénin" title="Photo n°{{ $allImages->firstItem() + $index }} de la médiathèque CNDD" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif width="400" height="300" decoding="async">
            </div>
          </div>
          @empty
          <div class="col-12 text-center py-5">
              <p class="h4 text-muted">Pas de médiathèque. Revenez bientôt !</p>
          </div>
          @endforelse
        </div>

        @if($allImages->hasPages())
        <div class="row">
          <div class="col-12 d-flex justify-content-center mt-30">{{ $allImages->links() }}</div>
        </div>
        @endif
      </div>
    </section>

</div>