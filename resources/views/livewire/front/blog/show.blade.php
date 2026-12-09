<div>

    <section class="page-title-layout5 py-0">
      <div class="breadcrumb-area">
        <div class="container">
          <nav aria-label="Fil d'Ariane">
            <ol class="breadcrumb d-flex justify-content-center mb-0">
              <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
              <li class="breadcrumb-item"><a href="{{ route('front.blog.index') }}">Actualités</a></li>
              <li class="breadcrumb-item active" aria-current="page">{{ $post->title }}</li>
            </ol>
          </nav>
        </div>
      </div>
    </section>

    <section class="blog blog-single pt-0 pb-80">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-8">
            <div class="post-item post-item-single">
              <div class="post-img">
                <div class="post-meta-cat">
                  <a href="{{ route('front.blog.index', ['category' => $post->category->slug]) }}">{{ $post->category->name }}</a>
                </div>
                <img src="{{ asset('storage/' . $post->image) }}" @imgsize('storage/'.$post->image) @srcset('storage/'.$post->image, '(max-width: 992px) 100vw, 800px') alt="{{ $post->title }}" title="{{ $post->title }}" fetchpriority="high" decoding="async">
              </div>
              <div class="post-body">
                <div class="post-meta d-flex align-items-center mt-0 pt-0 border-0">
                  <span class="post-meta-date">{{ $post->published_at->format('d M, Y') }}</span>
                  <a class="post-meta-comments" href="#comments">Commentaires: {{ $post->comments->count() }}</a>
                </div>
                <h1 class="post-title">{{ $post->title }}</h1>
                <div class="post-desc">
                  {!! \App\Support\HtmlSanitizer::clean($post->content, 2) !!}
                </div>
                @include('partials.front.related-links', ['links' => \App\Support\InternalLinks::forPost($post)])
                
                <!-- Share & Tags -->
                <div class="d-flex flex-wrap justify-content-between align-items-center border-top pt-30 mt-40">
                  <div class="blog-share">
                    <strong class="d-block mb-10 color-heading">Partager cet article :</strong>
                    <ul class="list-unstyled social-icons d-flex mb-10">
                      <li><a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" aria-label="Partager cet article sur Facebook (nouvel onglet)"><i class="icon-facebook" aria-hidden="true"></i></a></li>
                      <li><a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" aria-label="Partager cet article sur X (Twitter) (nouvel onglet)"><i class="icon-twitter" aria-hidden="true"></i></a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>

            <!-- Section Commentaires -->
            <div id="comments" class="blog-comments mb-70">
              <h2 class="blog-widget-title">{{ $post->comments->count() }} Commentaires</h2>
              <ul class="comments-list list-unstyled">
                @foreach($post->comments as $comment)
                <li class="comment-item">
                  <div class="comment-avatar">
                    <img src="{{ asset('admin_assets/assets/images/avatar/avatar.png') }}" alt="Avatar de {{ $comment->name }}" title="Avatar de {{ $comment->name }}" loading="lazy" decoding="async">
                  </div>
                  <div class="comment-content">
                    <h3 class="comment-author">{{ $comment->name }}</h3>
                    <span class="comment-date">{{ $comment->created_at->format('d M, Y - H:i') }}</span>
                    <p class="comment-desc">{{ $comment->comment }}</p>
                  </div>
                  
                  @if($comment->replies->count() > 0)
                  <ul class="nested-comment list-unstyled">
                    @foreach($comment->replies as $reply)
                    <li class="comment-item">
                      <div class="comment-avatar">
                        <img src="{{ asset('admin_assets/assets/images/avatar/avatar.png') }}" alt="Avatar de {{ $reply->name }}" title="Avatar de {{ $reply->name }}" loading="lazy" decoding="async">
                      </div>
                      <div class="comment-content">
                        <h3 class="comment-author">{{ $reply->name }}</h3>
                        <p class="comment-desc">{{ $reply->comment }}</p>
                      </div>
                    </li>
                    @endforeach
                  </ul>
                  @endif
                </li>
                @endforeach
              </ul>
            </div>

            <!-- Formulaire de commentaire Livewire -->
            @livewire('front.comment-form', ['postId' => $post->id])

          </div>

          <!-- SIDEBAR -->
          <div class="col-sm-12 col-md-12 col-lg-4">
            <aside class="sidebar has-marign-start">
              <!-- Recherche -->
              <div class="widget widget-search">
                <h2 class="widget-title">Recherche</h2>
                <div class="widget-content">
                  <form class="widget-form-search" action="{{ route('front.blog.index') }}" method="GET">
                    <label for="blog-widget-search" class="visually-hidden">Rechercher un article</label>
                    <input type="search" id="blog-widget-search" name="search" class="form-control border-0" placeholder="Rechercher...">
                    <button class="btn" type="submit" aria-label="Lancer la recherche"><i class="icon-search" aria-hidden="true"></i></button>
                  </form>
                </div>
              </div>
              
              <!-- Articles Récents -->
              <div class="widget widget-posts">
                <h2 class="widget-title">Articles Récents</h2>
                <div class="widget-content">
                  @foreach($recentPosts as $recent)
                  <div class="widget-post-item d-flex align-items-center">
                    <div class="widget-post-img">
                      <a href="{{ route('front.blog.show', $recent->slug) }}"><img src="{{ asset('storage/' . $recent->image) }}" @imgsize('storage/'.$recent->image) @srcset('storage/'.$recent->image, '(max-width: 576px) 100vw, (max-width: 992px) 50vw, 400px') alt="{{ $recent->title }}" title="{{ $recent->title }}" loading="lazy" decoding="async"></a>
                    </div>
                    <div class="widget-post-content">
                      <span class="widget-post-date">{{ $recent->published_at->format('d M, Y') }}</span>
                      <h3 class="widget-post-title"><a href="{{ route('front.blog.show', $recent->slug) }}">{{ Str::limit($recent->title, 40) }}</a></h3>
                    </div>
                  </div>
                  @endforeach
                </div>
              </div>

              <!-- Catégories -->
              <div class="widget widget-categories">
                <h2 class="widget-title">Catégories</h2>
                <div class="widget-content">
                  <ul class="list-unstyled mb-0">
                    @foreach($categories as $cat)
                    <li>
                      <a href="{{ route('front.blog.index', ['category' => $cat->slug]) }}">
                        <span class="cat-title">{{ $cat->name }}</span><span class="cat-count">{{ $cat->posts_count }}</span>
                      </a>
                    </li>
                    @endforeach
                  </ul>
                </div>
              </div>
            </aside>
          </div>
        </div>
      </div>
    </section>


</div>