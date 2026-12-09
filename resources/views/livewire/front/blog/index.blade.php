<div>

    <!-- Page Title -->
    <section class="page-title-layout3 page-title-light bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 text-center">
            <h1 class="pagetitle-heading">Actualités & Impact</h1>
            <nav aria-label="Fil d'Ariane">
              <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Actualités</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </section>


    <section class="blog-filters pt-50 pb-0" aria-label="Rechercher et filtrer les articles">
      <div class="container">
        <form class="row g-3 align-items-end" role="search" wire:submit.prevent>
          <div class="col-12 col-md-6">
            <label for="blog-search" class="form-label fw-bold">Rechercher un article</label>
            <input type="search" id="blog-search" wire:model.live.debounce.400ms="search" class="form-control" placeholder="Mot du titre" autocomplete="off">
          </div>
          <div class="col-12 col-md-4">
            <label for="blog-category" class="form-label fw-bold">Catégorie</label>
            <select id="blog-category" wire:model.live="category" class="form-control">
              <option value="">Toutes les catégories</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-12 col-md-2">
            <button type="button" wire:click="resetFilters" class="btn btn-primary-200 btn-outlined btn-sm w-100">Réinitialiser</button>
          </div>
        </form>
        <p class="mt-3 mb-0 small" role="status" aria-live="polite">{{ $posts->total() }} article{{ $posts->total() > 1 ? 's' : '' }} trouvé{{ $posts->total() > 1 ? 's' : '' }}.</p>
      </div>
    </section>

    <section class="blog-layout1">
      <div class="container">
        <div class="row">
          @forelse($posts as $post)
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="post-item">
              <div class="post-img">
                <div class="post-meta-cat">
                  <a href="{{ route('front.blog.index', ['category' => $post->category->slug]) }}">{{ $post->category->name }}</a>
                </div>
                <a href="{{ route('front.blog.show', $post->slug) }}">
                  <img src="{{ asset('storage/' . $post->image) }}" @imgsize('storage/'.$post->image) @srcset('storage/'.$post->image, '(max-width: 576px) 100vw, (max-width: 992px) 50vw, 400px') alt="{{ $post->title }}" title="{{ $post->title }}" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif decoding="async">
                </a>
                <a href="{{ route('front.blog.show', $post->slug) }}" class="btn btn-primary btn-more">
                  <span>Lire la suite</span><i class="icon-arrow-right-up" aria-hidden="true"></i>
                </a>
              </div>
              <div class="post-body">
                <h2 class="post-title">
                    <a href="{{ route('front.blog.show', $post->slug) }}">{{ $post->title }}</a>
                </h2>
                <p class="post-desc">{{ Str::limit(strip_tags($post->content), 120) }}</p>
                <div class="post-meta d-flex align-items-center">
                  <span class="post-meta-date">{{ $post->published_at->format('d M, Y') }}</span>
                  <span class="post-meta-author ml-2">Par CNDD</span>
                </div>
              </div>
            </div>
          </div>
          @empty
          <div class="col-12 text-center py-5">
              <p class="h4">Aucun article ne correspond à votre recherche.</p>
              <a href="{{ route('front.blog.index') }}" class="btn btn-primary mt-3">Voir tous les articles</a>
          </div>
          @endforelse
        </div>

        <div class="row">
          <div class="col-12 text-center">
             {{ $posts->links() }}
          </div>
        </div>
      </div>
    </section>


</div>