<div>
    <!-- Page Title -->
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <h1 class="pagetitle-heading">Nos partenaires et bailleurs</h1>
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb d-flex align-items-center justify-content-center mt-90 mb-0">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Partenaires</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>

    <!-- Partenaires -->
    <section class="clients pt-120 pb-50">
      <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="heading-layout2 text-center mb-50">
                    <h2 class="heading-title">Organisations partenaires</h2>
                    <p class="pagetitle-desc">La CNDD collabore avec des organisations internationales et locales pour maximiser l'impact de ses actions de conservation et de développement.</p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            @forelse($partners as $partner)
            <div class="col-6 col-md-4 col-lg-3 mb-4">
                <div class="client border rounded p-4 text-center h-100 d-flex align-items-center justify-content-center bg-white shadow-xs">
                    @if(!empty($partner->link))
                    <a href="{{ $partner->link }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $partner->name }} (site web, nouvel onglet)">
                        <img src="{{ asset('storage/'.$partner->logo) }}" @imgsize('storage/'.$partner->logo) @srcset('storage/'.$partner->logo, '160px') alt="{{ $partner->name }}" title="{{ $partner->name }}" style="max-height: 80px; width: auto;" loading="lazy" decoding="async">
                    </a>
                    @else
                        <img src="{{ asset('storage/'.$partner->logo) }}" @imgsize('storage/'.$partner->logo) @srcset('storage/'.$partner->logo, '160px') alt="{{ $partner->name }}" title="{{ $partner->name }}" style="max-height: 80px; width: auto;" loading="lazy" decoding="async">
                    @endif
                </div>
            </div>
            @empty
                <p class="text-center">En cours de mise à jour.</p>
            @endforelse
        </div>
      </div>
    </section>


    <section class="contact-layout5 pt-120 pb-80">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-3 col-lg-4 col-xl-6">
            <div class="banner-img h-100">
              <!-- Recommandation : Utilisez une belle photo de l'équipe avec les communautés ou d'un reboisement -->
              <div class="bg-img"><img src="{{ asset('assets/images/banners/planting_kids.webp') }}" @imgsize('assets/images/banners/planting_kids.webp') @srcset('assets/images/banners/planting_kids.webp', '(max-width: 768px) 100vw, 50vw') loading="lazy" decoding="async" alt="Action terrain CNDD" title="Action terrain CNDD"></div>
            </div>
          </div><!-- /.col-xl-6 -->
          <div class="col-sm-12 col-md-9 col-lg-8 col-xl-6">
            
            <!-- Zone d'impact (remplace les avis clients) -->
            <div class="rating-area d-flex align-items-center">

              <div class="rating-content">
                <p class="color-white mb-0">
                  <span class="text-underlined-white fw-bold">Un impact local fort et mesurable.</span>
                  Des milliers d'arbres mis en terre, des espèces menacées protégées, et des communautés rurales devenues actrices de leur résilience.
                </p>
              </div>
            </div><!-- /.rating-area -->

            <!-- Call to Action (Appel à l'engagement) -->
            <div class="contact-cta-wrap">
              <div class="contact-cta d-flex flex-column">
                <div class="contact-avatar d-flex flex-fill">
                  <!-- Icône adaptée au monde associatif (coeur ou utilisateurs) -->
                  <div class="phone-icon"><i class="icon-heart" aria-hidden="true"></i></div> 
                </div>
                <div class="contact-text">
                  <p class="fw-600 mb-10">Vous partagez notre vision d'un Bénin vert où la biodiversité et les communautés prospèrent ensemble ? Votre soutien et vos idées sont précieux !</p>
                  <a href="{{ route('front.contact') }}" class="btn btn-primary">
                    <span>S'engager à nos côtés</span>
                    <i class="icon-arrow-right-up" aria-hidden="true"></i>
                  </a>
                </div>
              </div><!-- /.contact-cta -->
            </div><!-- /.contact-cta-wrap -->

          </div><!-- /.col-xl-6 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.contact layout 5 -->

</div>