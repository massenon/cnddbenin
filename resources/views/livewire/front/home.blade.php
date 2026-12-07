<div>
    {{-- Précharge l'image du premier slide (LCP) : sans cela elle n'est découverte qu'après l'exécution de main.js (conversion en fond CSS). --}}
    @push('head')
        @php
            $lcpPath = isset($sliders[0]) ? 'storage/'.$sliders[0]->image : 'assets/images/page-titles/banner-page-cndd.webp';
            $lcpSet = \App\Support\ImageInfo::srcsetValue($lcpPath);
        @endphp
        <link rel="preload" as="image" href="{{ asset($lcpPath) }}" @if($lcpSet) imagesrcset="{{ $lcpSet }}" imagesizes="100vw" @endif fetchpriority="high">
    @endpush

    <!-- ============================
        SLIDER HERO (Design Wastia Layout 2)
    ============================== -->
    {{-- Le <h1> de la page reste hors du diaporama : les diapositives inactives sont masquées aux technologies d'assistance. --}}
    <h1 class="visually-hidden">CNDD Bénin – Protéger la nature, améliorer la vie</h1>

    <section class="slider slider-layout2" aria-label="Présentation de l'ONG">
      <div class="slick-carousel carousel-dots-light m-slides-0" data-carousel-label="Diaporama de présentation"
        data-slick='{"slidesToShow": 1,"autoplay": true, "arrows": true, "dots": true, "speed": 700,"fade": true,"cssEase": "linear"}'>
        @forelse($sliders as $slide)
        <div class="slide-item bg-overlay align-v-h">
          <div class="bg-img"><img src="{{ asset('storage/'.$slide->image) }}" @imgsize('storage/'.$slide->image) @srcset('storage/'.$slide->image, '100vw') alt="{{ $slide->title }}" title="{{ $slide->title }}" decoding="async" @if($loop->first) fetchpriority="high" @else fetchpriority="low" loading="lazy" @endif></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-12 col-xl-7">
                <div class="slide-content">
                  {{-- Titre de diapositive : <div> au rendu identique (voir .slider .slide-title) ; le <h1> est ci-dessus. --}}
                  <div class="slide-title">{{ $slide->title }}</div>
                  <p class="slide-desc">{{ $slide->description }}</p>
                  <div class="d-flex flex-wrap align-items-center">
                    @if($slide->btn1_text)
                    <a href="{{ $slide->btn1_link }}" class="btn btn-white-style2 btn-xl btn-xhight mr-30">
                      <span>{{ $slide->btn1_text }}</span>
                      <i class="icon-arrow-right-up" aria-hidden="true"></i>
                    </a>
                    @endif
                    @if($slide->btn2_text)
                    <a href="{{ $slide->btn2_link }}" class="btn btn-white btn-outlined btn-xhight">
                      <span>{{ $slide->btn2_text }}</span>
                    </a>
                    @endif
                  </div>
                </div><!-- /.slide-content -->
              </div><!-- /.col-xl-7 -->
            </div><!-- /.row -->
          </div><!-- /.container -->
        </div><!-- /.slide-item -->
        @empty
        {{-- Aucune diapositive en base : slide par défaut (le <h1> de la page reste présent). --}}
        <div class="slide-item bg-overlay align-v-h">
          <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin" fetchpriority="high"></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-12 col-xl-7">
                <div class="slide-content">
                  <div class="slide-title">CNDD Bénin – Protéger la nature, améliorer la vie</div>
                  <p class="slide-desc">Communautés Nature et Développement Durable agit aux côtés des communautés rurales du Bénin.</p>
                  <div class="d-flex flex-wrap align-items-center">
                    <a href="{{ route('front.about') }}" class="btn btn-white-style2 btn-xl btn-xhight mr-30">
                      <span>Découvrir l'ONG</span>
                      <i class="icon-arrow-right-up" aria-hidden="true"></i>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforelse
      </div><!-- /.carousel -->
    </section><!-- /.slider -->


    <section class="about-layout2 overflow-x-hidden pb-90" style="margin-bottom: 120px;">
          <div class="container">
            <div class="row align-items-center">
              <div class="col-sm-12 col-md-12 col-lg-6 col-xl-5">
                <div class="heading-layout2">
                  <p class="heading-subtitle">Protéger la nature, améliorer la vie</p>
                  <h2 class="heading-title mb-50">Agir ensemble pour des communautés rurales résilientes et prospères</h2>
                </div><!-- /heading -->
                <div class="about-text">
                  <p class="color-primary-200 mb-30">
                    ONG Communautés Nature & Développement Durable (CNDD) travaille au quotidien pour bâtir un avenir où les communautés vivent dignement dans un environnement sain et protégé.
                  </p>
                  <p class="mb-30">
                    Notre mission est de contribuer, aux côtés des acteurs locaux, à un développement durable et inclusif. Nous protégeons la nature tout en renforçant la sécurité alimentaire et les conditions de vie des populations les plus vulnérables.
                  </p>
                  <div class="d-flex flex-wrap align-items-center">
                    <a href="{{ route('front.about') }}" class="btn btn-primary mr-30">
                      <span>En savoir plus sur nous</span>
                      <i class="icon-arrow-right-up" aria-hidden="true"></i>
                    </a>
                  </div>
                </div>
              </div><!-- /.col-12 -->
              <div class="col-sm-12 col-md-12 col-lg-6 col-xl-7">
                <div class="about-img">
                  <img src="{{ asset('assets/images/about/cnndd-ong-apropos.webp') }}" @srcset('assets/images/about/cnndd-ong-apropos.webp', '(max-width: 768px) 100vw, 50vw') alt="Communauté CNDD" title="Communauté CNDD" class="w-100" loading="lazy" decoding="async" width="550" height="650">
                  <div class="banner-statistics">
                    <h3 class="statistics-title">Notre engagement sur le terrain</h3>
                    <p class="statistics-desc">Nous plaçons les femmes, les jeunes et les groupes vulnérables au centre de chaque projet de préservation.
                    </p>
                    <ul class="features-list-layout1 features-light list-unstyled mb-0">
                      <li class="feature-item">
                        <p class="feature-title mb-0">Gestion durable des ressources</p>
                      </li>
                      <li class="feature-item">
                        <p class="feature-title mb-0">Agriculture respectueuse du climat</p>
                      </li>
                      <li class="feature-item">
                        <p class="feature-title mb-0">Inclusion sociale et genre</p>
                      </li>
                    </ul>
                  </div><!-- /.banner-statistics -->
                </div>
              </div><!-- /.col-lg-6 -->
            </div><!-- /.row -->
          </div><!-- /.container -->
        </section>

        <!-- ========================
        Domaines d'Intervention
    =========================== -->
    <section class="services-layout6 services-carousel services-carousel-wide bg-overlay bg-overlay-primary-200-gradient pb-90 overflow-x-hidden">
      <div class="bg-img"><img src="{{ asset('assets/images/backgrounds/actions_cndd.webp') }}" @imgsize('assets/images/backgrounds/actions_cndd.webp') @srcset('assets/images/backgrounds/actions_cndd.webp', '100vw') loading="lazy" decoding="async" alt="Actions de terrain de CNDD Bénin pour la nature et les communautés" title="Actions de terrain de CNDD Bénin pour la nature et les communautés"></div>
      <div class="container" style="margin-top: -90px;">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 offset-xl-3">
            <div class="heading-light text-center px-xl-3 mb-60">
              <p class="heading-subtitle color-secondary">Nos Domaines d'Intervention</p>
              <h2 class="heading-title">Des solutions concrètes pour un développement durable au Bénin</h2>
            </div>
          </div><!-- /.col-xl-6 -->
        </div><!-- /.row -->
        <div class="row">
          <div class="col-12">
            <div class="slick-carousel carousel-container carousel-dots-secondary"
              data-carousel-label="Domaines d'intervention" data-slick='{"slidesToShow": 4, "slidesToScroll": 1, "arrows": false, "dots": true, "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 2}}, {"breakpoint": 767, "settings": {"slidesToShow": 2}}, {"breakpoint": 480, "settings": {"slidesToShow": 1}}]}'>
              
              @foreach($domains as $domain)
              <div class="service-item">
                <div class="service-body">
                  <div class="service-icon">
                    <i class="{{ $domain->icon }}"></i>
                  </div>
                  <h3 class="service-title">
                    <a href="{{ route('front.domains.show', $domain->slug) }}">{{ $domain->title }}</a>
                  </h3>
                  <p class="service-desc">{{ $domain->description }}</p>
                </div><!-- /.service-body -->
                <span class="service-category">Impact CNDD</span>
              </div><!-- /.service-item -->
              @endforeach

            </div><!-- /.carousel -->
          </div><!-- /.col-12 -->
        </div><!-- /.row -->
        <div class="row align-items-center">
          <div class="col-12 col-xl-6 offset-xl-3 text-center">
            <p class="px-xl-5 fw-bold color-white mt-40 mb-0">
              Chaque intervention est pensée pour renforcer les capacités locales et instaurer un dialogue durable entre tous les acteurs.
              <a href="{{ route('front.domains.index') }}" class="btn btn-secondary btn-underlined btn-link">
                <span>Voir tous nos domaines</span> <i class="icon-arrow-right-up" aria-hidden="true"></i>
              </a>
            </p>
          </div><!-- /.col-xl-6 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.Services Layout 6 -->


<section class="banner-layout7 section-with-space-end pt-140 pb-0">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-7 col-xl-6 order-2 order-xl-1">
        <div class="banner-img">
          <img src="{{ asset('assets/images/banners/projet_cnnd.webp') }}" @srcset('assets/images/banners/projet_cnnd.webp', '(max-width: 768px) 100vw, 50vw') alt="Projet forêt Hlanzoun" title="Projet forêt Hlanzoun" loading="lazy" decoding="async" width="810" height="1080">
          <div class="banner-statistics">
            <h3 class="statistics-title">Implication Communautaire</h3>
            <p class="statistics-desc">Nos projets en cours dans la forêt marécageuse d'Hlanzoun s'appuient sur une collaboration étroite avec les populations riveraines.
            </p>
            <ul class="features-list-layout1 features-light list-unstyled mb-0">
              <li class="feature-item">
                <p class="feature-title mb-0">Conservation des espèces rares</p>
              </li>
              <li class="feature-item">
                <p class="feature-title mb-0">Protection des animaux</p>
              </li>
              <li class="feature-item">
                <p class="feature-title mb-0">Résilience des riverains</p>
              </li>
            </ul>
          </div><!-- /.banner-statistics -->
        </div>
      </div>
      <div class="col-sm-12 col-md-12 col-lg-5 col-xl-6 order-1 order-xl-2">
        <div class="heading heading-layout2 mb-50">
          <h2 class="heading-title">Contribuer activement à la protection de notre patrimoine naturel</h2>
        </div>
        <div class="banner-text">
          <div class="banner-text-inner">
            <p class="color-primary-200 fw-bold">
              Nous soutenons la gouvernance locale et le dialogue multi-acteurs pour intégrer l'environnement et le genre dans les politiques de développement.
            </p>
            <p class="color-primary-200">
              Notre priorité est de valoriser le leadership des femmes et des jeunes, tout en sensibilisant les collectivités à l'urgence du développement durable par l'éducation et la formation.
            </p>
            <a href="{{ route('front.projects.index') }}" class="btn btn-primary-200 mt-20">
              <span>Découvrir nos projets</span>
              <i class="icon-arrow-right-up rotate-right-45" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>



<section class="clients pt-40 pb-40 bg-white border-top">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-12">
        <div class="slick-carousel"
          data-carousel-label="Logos de nos partenaires" data-slick='{"slidesToShow": 6, "arrows": false, "dots": false, "autoplay": true,"autoplaySpeed": 2000, "infinite": true, "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 3}}, {"breakpoint": 767, "settings": {"slidesToShow": 2}}, {"breakpoint": 480, "settings": {"slidesToShow": 2}}]}'>
          @foreach(\App\Models\Partner::all() as $partner)
          <div class="client">
            <img src="{{ asset('storage/'.$partner->logo) }}" @imgsize('storage/'.$partner->logo) @srcset('storage/'.$partner->logo, '160px') alt="{{ $partner->name }}" title="{{ $partner->name }}" loading="lazy" decoding="async">
          </div><!-- /.client -->
          @endforeach
        </div><!-- /.carousel -->
      </div><!-- /.col-xl-8 -->
    </div><!-- /.row -->
  </div><!-- /.container -->
</section>


<section class="services-layout9 services-carousel services-carousel-wide bg-overlay bg-overlay-primary-200-gradient section-with-space-start overflow-x-hidden pt-130">
  <div class="bg-img"><img src="{{ asset('assets/images/backgrounds/actions_cndd.webp') }}" @imgsize('assets/images/backgrounds/actions_cndd.webp') @srcset('assets/images/backgrounds/actions_cndd.webp', '100vw') loading="lazy" decoding="async" alt="Actions de terrain de CNDD Bénin pour la nature et les communautés" title="Actions de terrain de CNDD Bénin pour la nature et les communautés"></div>
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-4 col-xl-4">
        <div class="heading heading-light mb-50">
          <p class="heading-subtitle color-secondary">Actions concrètes</p>
          <h2 class="heading-title mb-100">Nos Projets phares pour la biodiversité</h2>
          <p class="heading-desc mb-30">Nous déployons des solutions de terrain pour restaurer les écosystèmes fragiles et renforcer durablement la résilience des populations rurales au Bénin.
          </p>
          <a href="{{ route('front.projects.index') }}" class="btn btn-white btn-wide btn-xhight">
            <span> Explorer tous nos projets</span>
            <i class="icon-arrow-right-up" aria-hidden="true"></i>
          </a>
        </div><!-- /.heading-layout2 -->
      </div><!-- /.col-xl-4 -->
      <div class="col-sm-12 col-md-12 col-lg-8 col-xl-8">
        <div class="slick-carousel carousel-container carousel-dots-secondary"
          data-carousel-label="Projets en cours" data-slick='{"slidesToShow": 3, "slidesToScroll": 3, "arrows": false, "dots": true, "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 2}}, {"breakpoint": 767, "settings": {"slidesToShow": 1}}, {"breakpoint": 480, "settings": {"slidesToShow": 1}}]}'>
          
          @foreach(\App\Models\Project::where('status', 'En cours')->get() as $project)
          <!-- Projet Item -->
          <div class="service-item">
            <div class="service-img">
              <img src="{{ asset('storage/'.$project->thumbnail) }}" @imgsize('storage/'.$project->thumbnail) @srcset('storage/'.$project->thumbnail, '(max-width: 576px) 100vw, (max-width: 992px) 50vw, 400px') alt="{{ $project->title }}" title="{{ $project->title }}" loading="lazy" decoding="async">
            </div><!-- /.service-img -->
            <div class="service-body mb-3" style="margin-top: 20px;">
              <h3 class="service-title">
                <a href="{{ route('front.projects.show', $project->public_slug) }}">{{ $project->title }}</a>
              </h3>
              <p class="service-desc">{{ Str::limit($project->description, 100) }}</p>
              <div class="divider"></div>
              <a href="{{ route('front.projects.show', $project->public_slug) }}" class="btn btn-primary-200 btn-link btn-underlined" aria-label="Détails du projet : {{ $project->title }}">
                <span>Détails du projet</span>
                <i class="icon-arrow-right-up" aria-hidden="true"></i>
              </a>
            </div><!-- /.service-body -->
          </div><!-- /.service-item -->
          @endforeach

        </div><!-- /.carousel -->
      </div><!-- /.col-xl-8 -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
  <div class="section-secondary-bg bg-overlay bg-overlay-primary-gradient">
    <div class="bg-img"><img src="{{ asset('assets/images/backgrounds/projects_cndd.webp') }}" @imgsize('assets/images/backgrounds/projects_cndd.webp') @srcset('assets/images/backgrounds/projects_cndd.webp', '100vw') loading="lazy" decoding="async" alt="Projets de conservation et de développement durable de CNDD Bénin" title="Projets de conservation et de développement durable de CNDD Bénin"></div>
  </div><!-- /.section-secondary-bg -->
</section>




@php $event = \App\Models\Event::where('is_published', true)->latest()->first(); @endphp
@if($event)
<section class="blog-layout1 pb-70">
  <div class="container" style="margin-bottom: 70px;">
    <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 offset-xl-3">
        <div class="heading-layout2 text-center mb-50">
          <p class="heading-subtitle">Agenda de l'Impact</p>
          <h2 class="heading-title">Prochains Événements & Webinaires</h2>
        </div>
      </div>
    </div>
    <div class="row">
      @foreach(\App\Models\Event::where('is_published', true)->orderBy('event_date')->take(3)->get() as $event)
      {{-- JSON-LD Event pour chaque événement affiché --}}
      @php app(\App\Support\Seo::class)->schema(\App\Support\Seo::eventSchema($event)); @endphp
      <div class="col-sm-12 col-md-6 col-lg-4">
        <div class="post-item">
          <div class="post-img">
            <div class="post-meta-cat">
              <span>{{ $event->type }}</span>
            </div>
              <img src="{{ asset('storage/'.$event->banner) }}" @imgsize('storage/'.$event->banner) @srcset('storage/'.$event->banner, '(max-width: 576px) 100vw, (max-width: 992px) 50vw, 400px') alt="{{ $event->title }} - Communautés Nature & Développement Durable CNDD" title="{{ $event->title }} - Communautés Nature & Développement Durable CNDD" loading="lazy" decoding="async">
          </div>
          <div class="post-body">
            <h3 class="post-title">{{ $event->title }}</h3>
            <p class="post-desc">{{ Str::limit($event->description, 100) }}</p>
            <div class="post-meta d-flex align-items-center">
              <span class="post-meta-date">{{ $event->event_date->format('d M, Y') }}</span>
              <span class="post-meta-author"><i class="fi fi-rr-marker me-1" aria-hidden="true"></i>{{ $event->location }}</span>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif



<section class="work-process-layout1 pt-130 pb-130">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-6 d-none d-lg-block">
        <div class="work-process-banner-wrap sticky-top">
          <!-- Image 1 & 2 (Liées à l'étape 1) : Éducation et enfants -->
          <div class="work-process-banner active" data-target="1">
            <img src="{{ asset('assets/images/banners/planting_kids.webp') }}" @srcset('assets/images/banners/planting_kids.webp', '(max-width: 768px) 100vw, 50vw') class="image" alt="Éducation environnementale" title="Éducation environnementale" loading="lazy" decoding="async" width="720" height="1280">
          </div>
          <!-- Image 3, 4 & 5 (Liées à l'étape 2) : Pose de caméras en forêt -->
          <div class="work-process-banner" data-target="2">
            <img src="{{ asset('assets/images/banners/research_field.webp') }}" @srcset('assets/images/banners/research_field.webp', '(max-width: 768px) 100vw, 50vw') class="image" alt="Suivi scientifique par caméra" title="Suivi scientifique par caméra" loading="lazy" decoding="async" width="810" height="1080">
          </div>
          <!-- images représentatives de l'ONG (Liées aux étapes 3 et 4) -->
          <div class="work-process-banner" data-target="3">
            <img src="{{ asset('assets/images/banners/community_dialogue.webp') }}" @srcset('assets/images/banners/community_dialogue.webp', '(max-width: 768px) 100vw, 50vw') class="image" alt="Dialogue communautaire et genre" title="Dialogue communautaire et genre" loading="lazy" decoding="async" width="960" height="1280">
          </div>
          <div class="work-process-banner" data-target="4">
            <img src="{{ asset('assets/images/banners/restoration_result.webp') }}" @srcset('assets/images/banners/restoration_result.webp', '(max-width: 768px) 100vw, 50vw') class="image" alt="Agriculture durable et résilience" title="Agriculture durable et résilience" loading="lazy" decoding="async" width="810" height="1080">
          </div>
        </div>
      </div>
      <div class="col-sm-12 col-md-12 col-lg-6">
        <div class="work-process-text" data-target="1">
          <div class="heading heading-layout2">
            <p class="heading-subtitle">Notre Approche Terrain</p>
            <h2 class="heading-title mb-20">Une méthodologie inclusive pour des résultats durables</h2>
            <p class="heading-desc mb-30">ONG Communautés Nature & Développement Durable (CNDD) ne se contente pas d'intervenir sur le terrain, elle bâtit des solutions écologiques en cocréation avec les acteurs ruraux. Notre démarche garantit que chaque action favorise un développement juste et résilient pour tous.
            </p>
            <a href="{{ route('front.about') }}" class="btn btn-primary btn-wide align-self-start">
              <span>Notre Mission</span>
              <i class="icon-arrow-right-up" aria-hidden="true"></i>
            </a>
          </div>
        </div>

        <!-- Étape 1 : Correspond aux images avec les enfants -->
        <div class="work-process-text" data-target="1">
          <div class="process-item d-flex">
            <span class="process-number">01</span>
            <div>
              <div class="process-icon"><i class="btn-icon icon-users" aria-hidden="true"></i></div>
              <h3 class="process-title">Éducation et Sensibilisation</h3>
              <p class="process-desc">Nous initions la jeune génération aux pratiques écologiques à travers des ateliers d'échanges et des séances pratiques de reboisement. Cette transmission de savoirs forge une conscience environnementale forte pour préserver nos écosystèmes.</p>
            </div>
          </div>
        </div>

        <!-- Étape 2 : Correspond aux images avec les caméras dans la forêt -->
        <div class="work-process-text" data-target="2">
          <div class="process-item d-flex">
            <span class="process-number">02</span>
            <div>
              <div class="process-icon"><i class="btn-icon icon-camera" aria-hidden="true"></i></div>
              <h3 class="process-title">Recherche et Innovations</h3>
              <p class="process-desc">Nos équipes déploient des pièges photographiques et des outils numériques pour assurer un monitoring précis de la biodiversité. Ces données scientifiques de recherche-action guident nos stratégies de conservation des espèces menacées.</p>
            </div>
          </div>
        </div>

        <!-- Étape 3 : Inspiré des statuts (Objectifs 7 et 8) -->
        <div class="work-process-text" data-target="3">
          <div class="process-item d-flex">
            <span class="process-number">03</span>
            <div>
              <div class="process-icon"><i class="btn-icon icon-settings" aria-hidden="true"></i></div>
              <h3 class="process-title">Gouvernance et Inclusion</h3>
              <p class="process-desc">Nous facilitons le dialogue multi-acteurs afin d'intégrer pleinement les enjeux climatiques dans les politiques de développement local. Dans cette dynamique, nous valorisons systématiquement le leadership des femmes et des jeunes.</p>
            </div>
          </div>
        </div>

        <!-- Étape 4 : Inspiré des statuts (Vision et Mission) -->
        <div class="work-process-text" data-target="4">
          <div class="process-item d-flex">
            <span class="process-number">04</span>
            <div>
              <div class="process-icon"><i class="btn-icon icon-stats" aria-hidden="true"></i></div>
              <h3 class="process-title">Résilience et Autonomisation</h3>
              <p class="process-desc">Nous accompagnons les populations vers une agriculture durable qui garantit leur sécurité alimentaire face aux risques climatiques. Ce transfert de compétences permet aux communautés de gérer elles-mêmes la prospérité de leur territoire.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>






@php $featured = \App\Models\Post::where('is_published', true)->latest()->first(); @endphp
@if($featured)
<section class="blog-layout2 pt-50 pb-50">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="heading-layout2">
          <h2 class="heading-title mb-50">Dernières Actualités</h2>
        </div>
      </div>
    </div>
    <div class="row">
      
      @if($featured)
      <div class="col-sm-12 col-md-12 col-lg-12 col-xl-7">
        <div class="post-item featured-post">
          <div class="bg-img"><img src="{{ asset('storage/'.$featured->image) }}" @imgsize('storage/'.$featured->image) @srcset('storage/'.$featured->image, '(max-width: 576px) 100vw, (max-width: 992px) 50vw, 400px') loading="lazy" decoding="async" alt="{{ $featured->title }}" title="{{ $featured->title }}"></div>
          <div class="post-body">
            <div class="post-meta-cat">
              <a href="{{ route('front.blog.index', ['category' => $featured->category->slug]) }}">{{ $featured->category->name }}</a>
            </div>
            <h3 class="post-title">
              <a href="{{ route('front.blog.show', $featured->slug) }}">{{ $featured->title }}</a>
            </h3>
            <p class="post-desc">{{ Str::limit(strip_tags($featured->content), 150) }}</p>
            <div class="post-meta d-flex align-items-center mt-0">
              <span class="post-meta-date">{{ $featured->created_at->format('d M, Y') }}</span>
            </div>
          </div>
        </div>
      </div>
      @endif

      <div class="col-sm-12 col-md-12 col-lg-12 col-xl-5">
        <div class="posts-wrap">
          @foreach(\App\Models\Post::where('is_published', true)->latest()->skip(1)->take(3)->get() as $post)
          <div class="post-item">
            <div class="post-body">
              <div class="post-meta-cat">
                <a href="{{ route('front.blog.index', ['category' => $post->category->slug]) }}">{{ $post->category->name }}</a>
              </div>
              <h3 class="post-title">
                <a href="{{ route('front.blog.show', $post->slug) }}">{{ $post->title }}</a>
              </h3>
              <div class="post-meta d-flex align-items-center border-top-0 pt-0 mt-0">
                <span class="post-meta-date">{{ $post->created_at->format('d M, Y') }}</span>
              </div>
            </div>
          </div>
          @endforeach
          <a href="{{ route('front.blog.index') }}" class="btn btn-primary btn-wide mt-20">
            <span>Lire toutes les actualités</span>
            <i class="icon-arrow-right-up rotate-right-45" aria-hidden="true"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>
@endif




<section class="work-process-layout2 section-with-space-start pt-140 pb-0 bg-overlay">
  <!-- Recommandation : Utilisez ici une photo de la foule d'enfants sous l'arbre comme fond -->
  <div class="bg-img"><img src="{{ asset('assets/images/backgrounds/process_cndd.webp') }}" @imgsize('assets/images/backgrounds/process_cndd.webp') @srcset('assets/images/backgrounds/process_cndd.webp', '100vw') loading="lazy" decoding="async" alt="Éducation Environnementale Bénin" title="Éducation Environnementale Bénin"></div>
  <div class="container-fluid" style="margin-bottom: 70px;">
    <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-5 col-xl-4">
        <div class="heading heading-layout2 heading-light mb-50">
          <p class="heading-subtitle">Notre Démarche Participative</p>
          <h2 class="heading-title">Éduquer et impliquer les générations futures</h2>
        </div>
      </div>
    </div>
    <div class="row align-items-center">
      <div class="col-sm-12 col-md-12 col-lg-12 col-xl-4">
        <div class="heading heading-layout2 heading-light mw-350">
          <p class="heading-desc fw-bold">Nous croyons que la protection de notre biodiversité passe avant tout par l'éducation. Nous engageons un dialogue direct avec les communautés riveraines.
          </p>
          <a href="{{ route('front.about') }}" class="btn btn-white-style2 btn-wide mt-20 mb-30">
            <span>Découvrir notre vision</span>
            <i class="icon-arrow-right-up rotate-right-45" aria-hidden="true"></i>
          </a>
        </div>
      </div>
      <div class="col-sm-12 col-md-12 col-lg-12 col-xl-8">
        <div class="highlights-banner">
          <div class="row align-items-center">
            <div class="col-sm-12 col-md-6">
              <nav class="nav process-tabs flex-column mw-350">
                <a class="nav-link active" data-bs-toggle="tab" href="#step1">Proximité Communautaire</a>
                <a class="nav-link" data-bs-toggle="tab" href="#step2">Pédagogie Visuelle</a>
                <a class="nav-link" data-bs-toggle="tab" href="#step3">Dialogue Inclusif</a>
                <a class="nav-link" data-bs-toggle="tab" href="#step4">Action Pratique</a>
              </nav>
            </div>
            <div class="col-sm-12 col-md-6">
              <div class="tab-content">
                <div class="tab-pane fade show active" id="step1">
                  <div class="process-item">
                    <h3 class="process-title">Aller à la rencontre des locaux</h3>
                    <p class="process-desc">Nos équipes se déplacent au cœur des villages riverains de la forêt pour rassembler les habitants et instaurer un climat de confiance.</p>
                    <div class="process-icon"><i class="fi fi-rr-users" aria-hidden="true"></i></div>
                  </div>
                </div>
                <div class="tab-pane fade" id="step2">
                  <div class="process-item">
                    <h3 class="process-title">Transmettre par l'image</h3>
                    <p class="process-desc">Nous utilisons des supports visuels simples pour capter l'attention des enfants et leur apprendre à reconnaître les espèces menacées de leur région.</p>
                    <div class="process-icon"><i class="fi fi-rr-eye" aria-hidden="true"></i></div> <!-- Icône visuelle -->
                  </div>
                </div>
                <div class="tab-pane fade" id="step3">
                  <div class="process-item">
                    <h3 class="process-title">Donner la parole aux jeunes</h3>
                    <p class="process-desc">L'apprentissage est bilatéral. Nous encourageons les enfants à s'exprimer, à poser des questions et à s'approprier les enjeux écologiques.</p>
                    <div class="process-icon"><i class="fi fi-rr-comment" aria-hidden="true"></i></div> <!-- Icône dialogue -->
                  </div>
                </div>
                <div class="tab-pane fade" id="step4">
                  <div class="process-item">
                    <h3 class="process-title">Planter pour l'avenir</h3>
                    <p class="process-desc">La théorie laisse place à la pratique : nous distribuons de jeunes plants et initions les écoliers aux techniques concrètes de reboisement.</p>
                    <div class="process-icon"><i class="fi fi-rr-leaf" aria-hidden="true"></i></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>




<section class="fancybox-layout2 pb-100">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-md-12 col-lg-12 col-xl-6 offset-xl-3">
        <div class="heading-layout2 text-center mb-50">
          <p class="heading-subtitle">Nos priorités d'action</p>
          <h2 class="heading-title">Des objectifs précis pour un changement durable</h2>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="fancybox-wrap d-flex flex-wrap">
          <!-- Item 1 -->
          <div class="fancybox-item">
            <div class="fancybox-body">
              <h3 class="fancybox-title">Préservation des Écosystèmes</h3>
              <p class="fancybox-desc">Nous agissons pour la protection des forêts et des zones humides afin de garantir une gestion saine des ressources naturelles au profit de tous.</p>
              <a href="{{ route('front.about') }}" class="btn btn-primary-200" aria-label="Détails : Préservation des Écosystèmes">
                <i class="icon-arrow-right-up" aria-hidden="true"></i><span>Détails</span>
              </a>
            </div>
          </div>
          <!-- Item 2 -->
          <div class="fancybox-item">
            <div class="fancybox-body">
              <h3 class="fancybox-title">Agriculture Résiliente</h3>
              <p class="fancybox-desc">Soutenir le développement de modèles agricoles respectueux de l'environnement pour assurer la sécurité alimentaire des ménages ruraux.</p>
              <a href="{{ route('front.about') }}" class="btn btn-primary-200" aria-label="Détails : Agriculture Résiliente">
                <i class="icon-arrow-right-up" aria-hidden="true"></i><span>Détails</span>
              </a>
            </div>
          </div>
          <!-- Item 3 -->
          <div class="fancybox-item">
            <div class="fancybox-body">
              <h3 class="fancybox-title">Résilience Climatique</h3>
              <p class="fancybox-desc">Accompagner les communautés face aux risques climatiques et aux inondations pour sécuriser leurs terres et leurs moyens de subsistance.</p>
              <a href="{{ route('front.about') }}" class="btn btn-primary-200" aria-label="Détails : Résilience Climatique">
                <i class="icon-arrow-right-up" aria-hidden="true"></i><span>Détails</span>
              </a>
            </div>
          </div>
          <!-- Item 4 -->
          <div class="fancybox-item">
            <div class="fancybox-body">
              <h3 class="fancybox-title">Inclusion & Équité</h3>
              <p class="fancybox-desc">Promouvoir l’égalité de genre en valorisant le leadership des femmes et des jeunes dans toutes nos interventions stratégiques de terrain.</p>
              <a href="{{ route('front.about') }}" class="btn btn-primary-200" aria-label="Détails : Inclusion & Équité">
                <i class="icon-arrow-right-up" aria-hidden="true"></i><span>Détails</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div>