<div>
    <section class="page-title-layout3 page-title-light bg-overlay">
      <div class="bg-img"><img src="{{ $page->banner_image && (is_file(public_path('storage/' . $page->banner_image)) || \Illuminate\Support\Facades\Storage::disk('public')->exists($page->banner_image)) ? asset('storage/' . $page->banner_image) : asset('assets/images/page-titles/banner-page-cndd.webp') }}" alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <nav aria-label="Fil d'Ariane">
          <ol class="breadcrumb mb-20">
            <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
          </ol>
        </nav>
        <h1 class="pagetitle-heading">{{ $page->title }}</h1>
      </div>
    </section>

    <section class="pb-80 pt-80">
      <div class="container">
        <div class="row">
          <div class="col-md-12 col-lg-10 offset-lg-1">
            <div class="text-block">
              <div class="text-block-desc" style="color: #444; line-height: 1.8;">
                  {!! \App\Support\HtmlSanitizer::clean($page->content, 2) !!}
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
</div>