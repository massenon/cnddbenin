<div>
    <section class="page-title-layout1 text-center bg-gray py-5">
        <div class="container">
            <h1 class="pagetitle-heading">Plan du site</h1>
            <nav aria-label="Fil d'Ariane">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('front.home') }}">Accueil</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Plan du site</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="pt-80 pb-80">
        <div class="container">
            <div class="row">
                <!-- L'ONG -->
                <div class="col-sm-6 col-lg-3 mb-4">
                    <h2 class="h5 text-primary border-bottom pb-2">L'ONG</h2>
                    <ul class="list-unstyled sitemap-links">
                        <li><a href="{{ route('front.home') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Accueil</a></li>
                        <li><a href="{{ route('front.about') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Qui sommes-nous ?</a></li>
                        <li><a href="{{ route('front.team') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Notre équipe</a></li>
                        <li><a href="{{ route('front.objectives') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Nos objectifs</a></li>
                        <li><a href="{{ route('front.partners') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Nos partenaires</a></li>
                        <li><a href="{{ route('front.testimonials') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Avis des communautés</a></li>
                        <li><a href="{{ route('front.donations') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Faire un don</a></li>
                        <li><a href="{{ route('front.contact') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Contact</a></li>
                    </ul>

                    <h2 class="h5 text-primary border-bottom pb-2 mt-4">Recrutement</h2>
                    <ul class="list-unstyled sitemap-links">
                        <li><a href="{{ route('front.jobs.index') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Toutes les offres</a></li>
                        @foreach($jobs as $job)
                            <li><a href="{{ route('front.jobs.show', $job->public_slug) }}"><i class="icon-arrow-right" aria-hidden="true"></i> {{ Str::limit($job->title, 30) }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- Domaines -->
                <div class="col-sm-6 col-lg-3 mb-4">
                    <h2 class="h5 text-primary border-bottom pb-2">Domaines</h2>
                    <ul class="list-unstyled sitemap-links">
                        <li><a href="{{ route('front.domains.index') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Tous nos domaines</a></li>
                        @foreach($domains as $d)
                            <li><a href="{{ route('front.domains.show', $d->slug) }}"><i class="icon-arrow-right" aria-hidden="true"></i> {{ $d->title }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- Projets -->
                <div class="col-sm-6 col-lg-3 mb-4">
                    <h2 class="h5 text-primary border-bottom pb-2">Impact</h2>
                    <ul class="list-unstyled sitemap-links">
                        <li><a href="{{ route('front.projects.index') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Tous nos projets</a></li>
                        @foreach($projects as $p)
                            <li><a href="{{ route('front.projects.show', $p->public_slug) }}"><i class="icon-arrow-right" aria-hidden="true"></i> {{ Str::limit($p->title, 30) }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <!-- Actualités, ressources et pages légales -->
                <div class="col-sm-6 col-lg-3 mb-4">
                    <h2 class="h5 text-primary border-bottom pb-2">Actualités &amp; médias</h2>
                    <ul class="list-unstyled sitemap-links">
                        <li><a href="{{ route('front.blog.index') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Toutes les actualités</a></li>
                        @foreach($posts as $post)
                            <li><a href="{{ route('front.blog.show', $post->slug) }}"><i class="icon-arrow-right" aria-hidden="true"></i> {{ Str::limit($post->title, 30) }}</a></li>
                        @endforeach
                        <li><a href="{{ route('front.events.index') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Événements et webinaires</a></li>
                        <li><a href="{{ route('front.gallery') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Médiathèque</a></li>
                    </ul>

                    <h2 class="h5 text-primary border-bottom pb-2 mt-4">Ressources &amp; légal</h2>
                    <ul class="list-unstyled sitemap-links">
                        <li><a href="{{ route('front.reports') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Rapports d'activités</a></li>
                        <li><a href="{{ route('front.legal') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Documents légaux</a></li>
                        <li><a href="{{ route('front.faq') }}"><i class="icon-arrow-right" aria-hidden="true"></i> Questions fréquentes</a></li>
                        @foreach($pages as $page)
                            <li><a href="{{ route('front.page.show', $page->slug) }}"><i class="icon-arrow-right" aria-hidden="true"></i> {{ $page->title }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>
</div>
