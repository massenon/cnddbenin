<div>
    <!-- ========================
       page title (Design Wastia Layout 1)
    =========================== -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <h1 class="pagetitle-heading">Nos Objectifs Spécifiques</h1>
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Objectifs</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

<!-- ========================= 
         Nos Objectifs (Style Slider)
    ========================= -->
    <section class="careers carousel-section overflow-x-hidden pt-80 pb-70">
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-8 offset-xl-2">
            <div class="heading text-center mb-50">
              <p class="heading-subtitle color-primary">Nos Objectifs Stratégiques</p>
              <h2 class="heading-title px-xl-5">Nos engagements pour un avenir durable au Bénin</h2>
            </div><!-- /.heading -->
          </div><!-- /.col-lg-10 -->
        </div><!-- /.row -->
        
        <div class="row">
          <div class="col-12">
            <div class="slick-carousel"
              data-carousel-label="Objectifs spécifiques" data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "arrows": false, "dots": true, "autoplay": true, "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 2}}, {"breakpoint": 767, "settings": {"slidesToShow": 2}}, {"breakpoint": 480, "settings": {"slidesToShow": 1}}]}'>
              
              @foreach($objectives as $obj)
              <!-- Objectif item -->
              <div class="job-item">
                <div class="job-meta d-flex align-items-center">
                  <span class="job-type"><i class="{{ $obj->icon ?? 'icon-leaf' }}"></i> Action CNDD</span>
                </div>
                <h3 class="job-title">Objectif {{ $loop->iteration }}</h3>
                <p class="job-desc" style="min-height: 80px;">
                  {{ $obj->content }}
                </p>
                <a href="{{ route('front.contact') }}" class="btn btn-primary-200 btn-outlined mt-3">
                  <span>S'engager avec nous</span>
                  <i class="icon-arrow-right-up" aria-hidden="true"></i>
                </a>
              </div><!-- /.job-item -->
              @endforeach

            </div>
          </div><!-- /.col-lg-12 -->
        </div><!-- /.row -->

        <div class="row">
          <div class="col-md-12 col-lg-8 offset-lg-2 text-center px-xl-5 mt-40">
            <p class="fw-bold px-xl-4 mb-0">
              Chacun de ces objectifs concourt à notre mission de protection de la nature et d'amélioration des conditions de vie des communautés.
            </p>
          </div><!-- /.col-lg-8 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.careers -->

</div>