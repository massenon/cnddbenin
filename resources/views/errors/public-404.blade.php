@php
    // Page 404 publique : noindex, titre dédié. (La 404 de l'espace /admin reste errors/404.blade.php.)
    app(\App\Support\Seo::class)->set([
        'title' => 'Page introuvable',
        'description' => "La page demandée n'existe pas ou a été déplacée. Retrouvez nos actualités, nos projets et nos domaines d'intervention depuis l'accueil du site.",
        'noindex' => true,
    ]);
@endphp
@component('layouts.app')
<div>
    <section class="page-title-layout1 page-title-light text-center bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/page-titles/banner-page-cndd.webp') }}" @imgsize('assets/images/page-titles/banner-page-cndd.webp') @srcset('assets/images/page-titles/banner-page-cndd.webp', '100vw') alt="Forêt béninoise et communautés : bannière de CNDD Bénin" title="Forêt béninoise et communautés : bannière de CNDD Bénin"></div>
      <div class="container">
        <div class="row">
          <div class="col-12 col-xl-6 offset-xl-3">
            <p class="pagetitle-desc mb-0">Erreur 404</p>
            <h1 class="pagetitle-heading">Page introuvable</h1>
            <p class="pagetitle-desc">La page que vous cherchez n'existe pas ou a été déplacée. Vous pouvez poursuivre votre visite depuis l'une des pages ci-dessous.</p>
            <div class="d-flex flex-wrap align-items-center justify-content-center">
              <a href="{{ route('front.home') }}" class="btn btn-white-style2 mb-10 mx-3">
                <span>Retour à l'accueil</span>
                <i class="icon-arrow-right-up" aria-hidden="true"></i>
              </a>
              <a href="{{ route('front.blog.index') }}" class="btn btn-white btn-outlined mb-10 mx-3">
                <span>Nos actualités</span>
              </a>
            </div>
            <nav aria-label="Autres pages utiles">
              <ul class="list-inline mt-50 mb-0">
                <li class="list-inline-item mx-2"><a href="{{ route('front.projects.index') }}" class="color-white">Nos projets</a></li>
                <li class="list-inline-item mx-2"><a href="{{ route('front.domains.index') }}" class="color-white">Nos domaines</a></li>
                <li class="list-inline-item mx-2"><a href="{{ route('front.contact') }}" class="color-white">Contact</a></li>
                <li class="list-inline-item mx-2"><a href="{{ route('front.sitemap') }}" class="color-white">Plan du site</a></li>
              </ul>
            </nav>
          </div>
        </div>
      </div>
    </section>
</div>
@endcomponent
