<div>

    <section class="page-title-layout1 page-title-light bg-overlay text-center">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <h1 class="pagetitle-heading">Événements & Webinaires</h1>
            <p class="pagetitle-desc">Conférences, webinaires et commémorations pour sensibiliser et mobiliser autour de la protection de la nature.</p>
          </div>
        </div>
        <nav aria-label="Fil d'Ariane">
          <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
            <li class="breadcrumb-item active" aria-current="page">Événements</li>
          </ol>
        </nav>
      </div>
    </section>

    <section class="blog-layout1 pt-130 pb-70">
      <div class="container">
        <div class="row">
          @forelse($events as $event)
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="post-item">
              <div class="post-img">
                <div class="post-meta-cat"><span>{{ strtoupper($event->type) }}</span></div>
                <img src="{{ asset('storage/'.$event->banner) }}" @imgsize('storage/'.$event->banner) @srcset('storage/'.$event->banner, '(max-width: 576px) 100vw, (max-width: 992px) 50vw, 400px') alt="{{ $event->title }}" title="{{ $event->title }}" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif decoding="async">
              </div>
              <div class="post-body">
                <h2 class="post-title">
                  @if($event->registration_link)
                    <a href="{{ $event->registration_link }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $event->title }} : lien d'inscription (nouvel onglet)">{{ $event->title }}</a>
                  @else
                    {{ $event->title }}
                  @endif
                </h2>
                <p class="post-desc">{{ Str::limit($event->description, 120) }}</p>
                <div class="post-meta d-flex align-items-center">
                  <span class="post-meta-date">{{ $event->event_date->format('d M, Y') }}</span>
                  <span class="ms-3 small"><i class="icon-location me-1" aria-hidden="true"></i>{{ $event->location }}</span>
                </div>
              </div>
            </div>
          </div>
          @empty
          <div class="col-12 text-center py-5">
              <p>Aucun événement programmé pour le moment.</p>
          </div>
          @endforelse
        </div>
        <div class="row">
            <div class="col-12 text-center">
                {{ $events->links() }}
            </div>
        </div>
      </div>
    </section>
</div>