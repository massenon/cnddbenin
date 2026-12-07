<div>

    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <h1 class="pagetitle-heading">Avis des communautés</h1>
            <p class="pagetitle-desc">Parce que le changement se construit ensemble, nous donnons la parole à ceux qui vivent la transformation durable au quotidien.</p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('front.contact') }}" class="btn btn-white-style2 mb-10 mx-3">
                <span> Devenir Volontaire </span>
                <i class="icon-arrow-right-up" aria-hidden="true"></i>
              </a>
              <a href="{{ route('front.contact') }}" class="btn btn-white btn-outlined mb-10 mx-3">
                <span> Contactez-nous </span>
              </a>
            </div>
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb d-flex justify-content-center align-items-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Avis des communautés</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================= 
      Testimonials layout 1
      =========================  -->
    <section class="testimonials-layout1 carousel-section pb-100">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 offset-xl-3">
            <div class="heading-layout2 text-center px-xl-5 mb-50">
              <p class="heading-subtitle">Leurs regards sur nos actions</p>
              <h2 class="heading-title">Un impact mesurable à travers la satisfaction des communautés</h2>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <div class="slick-carousel"
              data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "arrows": false, "dots": true, "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 2}}, {"breakpoint": 767, "settings": {"slidesToShow": 1}}]}'>
              
              @foreach($testimonials as $t)
              <!-- Testimonial Item -->
              <div class="testimonial-item">
                <div class="testimonial-rating" role="img" aria-label="Note : {{ (int) $t->rating }} sur 5">
                  @for($i=0; $i < $t->rating; $i++)
                    <i class="fa fa-star active" aria-hidden="true"></i>
                  @endfor
                </div>
                <blockquote class="testimonial-title">"{{ $t->content }}"</blockquote>
                <div class="testimonial-meta d-flex align-items-center">
                  <div class="testimonial-thmb">
                    <img src="{{ $t->photo ? asset('storage/' . $t->photo) : asset('admin_assets/assets/images/avatar/avatar.png') }}" alt="Photo de {{ $t->name }}" title="Photo de {{ $t->name }}" loading="lazy" decoding="async">
                  </div>
                  <div>
                    <p class="testimonial-meta-title">{{ $t->name }}</p>
                    <p class="testimonial-meta-desc">{{ $t->position }}</p>
                  </div>
                </div>
              </div>
              @endforeach

            </div>
          </div>
        </div>
      </div>
    </section>

</div>