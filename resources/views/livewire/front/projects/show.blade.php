<div>
    <!-- ========================
       page title 
    =========================== -->
    <section class="page-title-layout4 page-title-light text-center bg-overlay bg-parallax">
      <div class="bg-img"><img src="{{ asset('storage/'.$project->thumbnail) }}" @imgsize('storage/'.$project->thumbnail) @srcset('storage/'.$project->thumbnail, '(max-width: 992px) 100vw, 800px') alt="{{ $project->title }}" title="{{ $project->title }}"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-10 offset-xl-1">
            <div class="pagetitle-categorey">
                <span>{{ $project->category->name ?? 'Impact' }}</span> 
                <span>{{ $project->project_number }}</span>
            </div>
            <h1 class="pagetitle-heading">{{ $project->title }}</h1>
          </div>
        </div>
      </div>
    </section>

<!-- ========================
        Breadcrumb
    =========================== -->
    <section class="breadcrumb-area pt-20 pb-20 border-bottom bg-white">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item"><a href="{{ route('front.projects.index') }}">Projets</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $project->title }}</li>
              </ol>
            </nav>
          </div><!-- /.col-12 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section>

    <!-- ========================
        Project Details
    =========================== -->
    <section class="pb-80 pt-60">
      <div class="container">
        <div class="row">
              <div class="col-sm-12 col-md-6">
              <!-- Contexte et Enjeux -->
              <div class="row">
                <div class="col-md-12 col-lg-8 offset-lg-2">
                  <div class="text-block mb-50">
                    <h2 class="text-block-title">Contexte et Enjeux</h2>
                    <p class="text-block-desc mb-20">{{ $project->description }}</p>
                  </div><!-- /.text-block -->
                </div><!-- /.col-lg-8 -->
              </div><!-- /.row -->

              <!-- Objectifs du Projet -->
              <div class="row">
                <div class="col-md-12 col-lg-8 offset-lg-2">
                  <div class="text-block mb-50">
                    <h2 class="text-block-title">Objectifs du Projet</h2>
                    <p class="text-block-desc mb-20">{{ $project->objectives }}</p>
                  </div><!-- /.text-block -->
                </div><!-- /.col-lg-8 -->
              </div><!-- /.row -->

              <!-- Partenariat & Financement -->
              <div class="row">
                <div class="col-md-12 col-lg-8 offset-lg-2">
                  <div class="text-block mb-50">
                    <h2 class="text-block-title">Partenariat & Financement</h2>
                    <p class="text-block-desc mb-20">
                      Ce projet est réalisé avec l'appui stratégique de de nos partenaires. 
                      Il s'inscrit dans notre volonté de renforcer la résilience locale à travers une gestion durable des ressources.
                    </p>
                  </div><!-- /.text-block -->
                </div><!-- /.col-lg-8 -->
              </div><!-- /.row -->

              <!-- Accordéon pour les Zones d'intervention -->
              <div class="row">
                <div class="col-md-12 col-lg-8 offset-lg-2">
                  <div class="accordion mb-50" id="accordionProject">
                    <div class="accordion-item">
                      <h3 class="accordion-header">
                    <button class="accordion-title" type="button" data-bs-toggle="collapse" data-bs-target="#collapseZones" aria-expanded="true" aria-controls="collapseZones">Zones d'impact direct</button>
                  </h3>
                      <div id="collapseZones" class="collapse show" data-bs-parent="#accordionProject">
                        <div class="accordion-body">
                          <div class="d-flex flex-wrap gap-2 mt-2">
                            @foreach($project->intervention_zones ?? [] as $zone)
                                <span class="badge bg-primary text-white px-3 py-2 rounded-pill" style="font-size: 14px; font-weight: 500;">
                                  <i class="fi fi-rr-marker me-1" aria-hidden="true"></i> {{ $zone }}
                                </span>
                            @endforeach
                          </div>
                        </div><!-- /.accordion-body -->
                      </div>
                    </div><!-- /.accordion-item -->
                  </div><!-- /.accordion -->
                </div><!-- /.col-lg-8 -->
              </div><!-- /.row -->

              </div><!-- /.col-md-6 -->
              <div class="col-sm-12 col-md-6">
                <img src="{{ asset('storage/'.$project->thumbnail) }}" @imgsize('storage/'.$project->thumbnail) @srcset('storage/'.$project->thumbnail, '(max-width: 992px) 100vw, 800px') alt="{{ $project->title }}" title="{{ $project->title }}" fetchpriority="high" decoding="async">
              </div><!-- /.col-md-6 -->
            </div>

        <!-- Galerie du Projet (Conservée et intégrée à la grille) -->
        @if($project->gallery && count($project->gallery) > 0)
        <div class="row mt-20">
            <div class="col-md-12 col-lg-8 offset-lg-2">
              <h2 class="text-block-title mb-30">Galerie du Terrain</h2>
              <div class="row">
                @foreach($project->gallery as $img)
                <div class="col-6 col-md-4 mb-30">
                    <a class="popup-gallery-item" href="{{ asset('storage/'.$img) }}" aria-label="Agrandir la photo {{ $loop->iteration }} du projet {{ $project->title }}">
                        <img src="{{ asset('storage/'.$img) }}" @imgsize('storage/'.$img) @srcset('storage/'.$img, '(max-width: 576px) 100vw, (max-width: 992px) 50vw, 400px') class="img-fluid rounded shadow-sm" style="height: 200px; width: 100%; object-fit: cover;" alt="Photo {{ $loop->iteration }} du projet {{ $project->title }}" title="Photo {{ $loop->iteration }} du projet {{ $project->title }}" loading="lazy" decoding="async">
                    </a>
                </div>
                @endforeach
              </div>
            </div>
        </div>
        @endif
      </div><!-- /.container -->
    </section>

    <!-- ========================
        Autres Projets (Services Layout 1)
    =========================== -->
    <section class="services-layout1 bg-gray-700 pt-80 pb-50">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="heading-layout1">
              <h2 class="heading-title mb-30">Autres Projets</h2>
            </div><!-- /heading -->
          </div><!-- /.col-12 -->
        </div><!-- /.row -->
        <div class="row">
          @foreach(\App\Models\Project::where('id', '!=', $project->id)->latest()->take(2)->get() as $recent)
          <!-- service item -->
          <div class="col-sm-12 col-md-12 col-lg-6">
            <div class="service-item d-flex shadow-sm">
              <div class="service-img">
                <div class="bg-img">
                  <img src="{{ asset('storage/'.$recent->thumbnail) }}" @imgsize('storage/'.$recent->thumbnail) @srcset('storage/'.$recent->thumbnail, '(max-width: 576px) 100vw, (max-width: 992px) 50vw, 400px') loading="lazy" decoding="async" alt="{{ $recent->title }}" title="{{ $recent->title }}">
                </div>
              </div><!-- /.service-img -->
              <div class="service-body">
                <div class="service-category">
                  <span>Projet CNDD</span>
                </div>
                <h3 class="service-title">
                  <a href="{{ route('front.projects.show', $recent->public_slug) }}">{{ Str::limit($recent->title, 45) }}</a>
                </h3>
                <p class="service-desc">
                  {{ Str::limit($recent->description ?? 'Découvrez les détails et l\'impact de ce projet sur nos communautés.', 100) }}
                </p>
                <div class="divider"></div>
                <a href="{{ route('front.projects.show', $recent->public_slug) }}" class="btn btn-primary-200 btn-link btn-underlined" aria-label="En savoir plus sur le projet : {{ $recent->title }}">
                  <span>En savoir plus</span>
                  <i class="icon-arrow-right-up" aria-hidden="true"></i>
                </a>
              </div><!-- /.service-body -->
            </div><!-- /.service-item -->
          </div><!-- /.col-lg-6 -->
          @endforeach
        </div><!-- /.row -->
        <div class="row"><div class="col-12">
          @include('partials.front.related-links', ['links' => \App\Support\InternalLinks::forProject($project)])
        </div></div>
      </div><!-- /.container -->
    </section><!-- /.Services Layout 1 -->


</div>