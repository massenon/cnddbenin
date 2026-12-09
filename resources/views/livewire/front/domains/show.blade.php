<div>

<section class="page-title page-title-layout5">
    <div class="bg-img"><img src="{{ $domain->image_url }}" @imgsize($domain->image_url) alt="{{ $domain->title }} : CNDD Bénin" title="{{ $domain->title }}"></div>
    <div class="container">
        <nav aria-label="Fil d'Ariane">
            <ol class="breadcrumb mb-20">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('front.domains.index') }}">Domaines</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $domain->title }}</li>
            </ol>
        </nav>
        <h1 class="pagetitle-heading">{{ $domain->title }}</h1>
    </div>
</section>

<section class="pb-80 pt-60">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 col-md-4 col-lg-4">
        <aside class="sidebar has-marign-end sticky-top mb-50">
          
          <div class="widget widget-categories">
            <h2 class="widget-title">Nos Domaines d'Action</h2>
            <div class="widget-content">
              <ul class="list-unstyled mb-0">
                <li>
                  <a href="{{ route('front.domains.show', $domain->slug) }}" class="active" aria-current="page">
                    <span class="cat-title">{{ $domain->title }}</span><i class="icon-arrow-right-up" aria-hidden="true"></i>
                  </a>
                </li>
                @foreach($otherDomains as $other)
                <li>
                  <a href="{{ route('front.domains.show', $other->slug) }}"><span class="cat-title">{{ $other->title }}</span><i class="icon-arrow-right-up" aria-hidden="true"></i></a>
                </li>
                @endforeach
              </ul>
            </div>
          </div>

        </aside>
      </div>

      <div class="col-sm-12 col-md-8 col-lg-8">
        
        <div class="text-block">
          <h2 class="text-block-title">Présentation du domaine</h2>
          <p class="text-block-desc mb-20">{{ $domain->description }}</p>
          
          <div class="video-banner mb-50 mt-30 rounded-3 overflow-hidden shadow-sm">
            <img src="{{ $domain->image_url }}" @imgsize($domain->image_url) alt="{{ $domain->title }}" title="{{ $domain->title }}" class="w-100" style="object-fit: cover; max-height: 400px;" fetchpriority="high" decoding="async">
          </div>
        </div>

        {{-- 
        <div class="slick-carousel carousel-section overflow-x-hidden mb-50"
          data-slick='{"slidesToShow": 2, "slidesToScroll": 1, "autoplay": true, "arrows": false, "dots": false, "responsive": [ {"breakpoint": 767, "settings": {"slidesToShow": 1}}]}'>
          @foreach($domain->gallery as $img)
          <div class="gallery-item">
            <div class="gallery-img">
              <a class="popup-gallery-item" href="{{ asset('storage/'.$img) }}"><i class="fas fa-plus" aria-hidden="true"></i></a>
              <img src="{{ asset('storage/'.$img) }}" @imgsize('storage/'.$img) @srcset('storage/'.$img, '(max-width: 576px) 100vw, (max-width: 992px) 50vw, 400px') alt="gallery img" title="gallery img" loading="lazy" decoding="async">
            </div>
          </div>
          @endforeach
        </div> 
        --}}

        <div class="text-block mt-40">
          <h2 class="text-block-title">Nos interventions clés</h2>
          <p class="text-block-desc mb-20">Dans ce domaine stratégique, la CNDD mobilise son expertise terrain et technique à travers plusieurs axes d'action concrets :</p>
        </div>

        <div class="accordion accordion-bordered mb-50" id="accordionInterventions">
          
          <div class="accordion-item">
            <h3 class="accordion-header">
                    <button class="accordion-title" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">Diagnostic participatif et analyse des besoins</button>
                  </h3>
            <div id="collapse1" class="collapse show" data-bs-parent="#accordionInterventions">
              <div class="accordion-body">
                <p>Nous commençons toujours par une immersion totale sur le terrain pour identifier les besoins réels avec les bénéficiaires directs, garantissant ainsi l'adhésion des communautés locales.</p>
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header">
                    <button class="accordion-title collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">Mise en œuvre de solutions technologiques</button>
                  </h3>
            <div id="collapse2" class="collapse" data-bs-parent="#accordionInterventions">
              <div class="accordion-body">
                <p>Nous développons et appliquons des outils numériques et des techniques de recherche-action adaptées aux réalités environnementales, comme le suivi scientifique par caméras ou les cartographies GPS.</p>
              </div>
            </div>
          </div>

          <div class="accordion-item">
            <h3 class="accordion-header">
                    <button class="accordion-title collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">Renforcement des capacités des acteurs</button>
                  </h3>
            <div id="collapse3" class="collapse" data-bs-parent="#accordionInterventions">
              <div class="accordion-body">
                <p>Pour assurer la pérennité de nos actions, nous formons les jeunes, les femmes et les autorités locales afin qu'ils deviennent les gestionnaires autonomes de leurs ressources naturelles.</p>
              </div>
            </div>
          </div>

        </div>

        <div class="row mt-50">
          <div class="col-sm-12 col-md-6">
            <div class="text-block">
              <h2 class="text-block-title">Impacts & Résultats</h2>
              <p class="text-block-desc mb-20">Nos interventions dans ce domaine visent à créer un impact mesurable et durable. Nous évaluons régulièrement nos résultats à travers des indicateurs stricts de développement écologique et social.</p>
              <p class="text-block-desc mb-20">En travaillant main dans la main avec les communes et les partenaires techniques, nous assurons une gestion résiliente des terres face aux changements climatiques, tout en luttant contre la pauvreté.</p>
            </div>
          </div>
          <div class="col-sm-12 col-md-6">
            <img src="{{ asset('assets/images/backgrounds/process_cndd.webp') }}" alt="Impact CNDD" title="Impact CNDD" class="rounded-3 shadow-sm w-100" loading="lazy" decoding="async" width="1280" height="960">
          </div>
        </div>

        @include('partials.front.related-links', ['links' => \App\Support\InternalLinks::forDomain($domain)])
      </div>
    </div>
  </div>
</section>


<div>