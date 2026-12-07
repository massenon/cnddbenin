<div>
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <h1 class="pagetitle-heading">Questions fréquentes</h1>
          </div>
        </div>
        <nav aria-label="Fil d'Ariane">
          <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
            <li class="breadcrumb-item active" aria-current="page">FAQ</li>
          </ol>
        </nav>
      </div>
    </section>

    <section class="faq pt-120 pb-70">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-8 offset-lg-2">
            <div class="accordion" id="accordionFaq">
              @forelse($faqs as $index => $faq)
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-title {{ $index === 0 ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $faq->id }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="collapse{{ $faq->id }}">{{ $faq->question }}</button>
                </h2>
                <div id="collapse{{ $faq->id }}" class="collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#accordionFaq">
                  <div class="accordion-body">
                    <p>{!! nl2br(e($faq->answer)) !!}</p>
                  </div>
                </div>
              </div>
              @empty
                <p class="text-center">Notre FAQ est en cours de rédaction. Contactez-nous pour toute question.</p>
              @endforelse
            </div>
          </div>
        </div>
      </div>
    </section>
</div>