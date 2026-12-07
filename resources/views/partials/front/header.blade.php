@php
    $settings = \App\Support\SiteSettings::all();
    $socials = json_decode($settings['socials'] ?? '{}', true) ?: [];
    $domains = \App\Support\SiteSettings::domains();
@endphp

<header class="header header-layout3">
    <div class="header-topbar">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between">
                        <ul class="contact-list d-flex flex-wrap align-items-center list-unstyled mb-0">
                            <li>
                                <i class="icon-location color-secondary" aria-hidden="true"></i>
                                <span>
                                    <span class="color-secondary">Localisation: </span> <span>{{ $settings['address'] ?? 'Cotonou, République du Bénin' }}</span>
                                </span>
                            </li>
                            <li>
                                <i class="icon-email color-secondary" aria-hidden="true"></i>
                                <a href="mailto:{{ $settings['contact_email'] ?? 'contact@cndd-benin.org' }}">
                                    <span class="color-secondary">Email: </span> <span>{{ $settings['contact_email'] ?? 'contact@cndd-benin.org' }}</span>
                                </a>
                            </li>
                            @if(!empty($settings['phone']))
                            <li>
                                <i class="icon-phone color-secondary" aria-hidden="true"></i>
                                <a href="tel:{{ preg_replace('/[^+0-9]/', '', $settings['phone']) }}">
                                    <span class="color-secondary">Tél : </span> <span>{{ $settings['phone'] }}</span>
                                </a>
                            </li>
                            @endif
                        </ul><!-- /.contact-list -->
                        <p class="promo-text color-white mb-0 d-none d-xl-block">{{ $settings['slogan'] ?? 'Protéger la nature, améliorer la vie.' }}. Rejoignez-nous !</p>
                        <div class="d-flex align-items-center">
                            <ul class="social-icons list-unstyled mb-0">
                                @if(!empty($socials['fb'])) <li><a href="{{ $socials['fb'] }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook (nouvel onglet)"><i class="icon-facebook" aria-hidden="true"></i><span class="social-text"></span></a></li> @endif
                                @if(!empty($socials['tw'])) <li><a href="{{ $socials['tw'] }}" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter) (nouvel onglet)"><i class="icon-twitter" aria-hidden="true"></i><span class="social-text"></span></a></li> @endif
                                @if(!empty($socials['ln'])) <li><a href="{{ $socials['ln'] }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn (nouvel onglet)"><i class="icon-linkedin" aria-hidden="true"></i><span class="social-text"></span></a></li> @endif
                            </ul><!-- /.social-icons -->
                        </div>
                    </div>
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.header-top -->

    <nav class="navbar navbar-expand-lg sticky-navbar" aria-label="Navigation principale">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('front.home') }}">
                @php
                    // Logo par défaut : version WebP 180 px (≈ 6 Ko au lieu de 33 Ko en PNG) ; un logo téléversé en administration est utilisé tel quel.
                    $seoLogo = app(\App\Support\Seo::class)->logoUrl($settings);
                    $headerLogo = str_ends_with($seoLogo, 'assets/images/logo/logo.png') ? asset('assets/images/logo/logo-180.webp') : $seoLogo;
                @endphp
                <img src="{{ $headerLogo }}" width="90" height="85" alt="{{ $settings['website_name'] ?? 'CNDD ONG' }} – retour à l'accueil" title="{{ $settings['website_name'] ?? 'CNDD ONG' }}" decoding="async" fetchpriority="high"> 
            </a>
            <button class="navbar-toggler" type="button" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="mainNavigation">
                <span class="menu-lines" aria-hidden="true"><span></span></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="mainNavigation">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="{{ route('front.home') }}" class="nav-item-link {{ request()->routeIs('front.home') ? 'active' : '' }}" @if(request()->routeIs('front.home')) aria-current="page" @endif>Accueil</a>
                    </li>
                    <li class="nav-item has-dropdown">
                        <a href="{{ route('front.about') }}" aria-haspopup="true" class="dropdown-toggle nav-item-link {{ request()->routeIs('front.about') || request()->routeIs('front.objectives') || request()->routeIs('front.team') || request()->routeIs('front.jobs.index') || request()->routeIs('front.gallery') ? 'active' : '' }}">À Propos</a>
                        <ul class="dropdown-menu">
                            <li class="nav-item"><a href="{{ route('front.about') }}" class="nav-item-link" @if(request()->routeIs('front.about')) aria-current="page" @endif>VISION, MISSION & VALEURS</a></li>
                            <li class="nav-item"><a href="{{ route('front.objectives') }}" class="nav-item-link" @if(request()->routeIs('front.objectives')) aria-current="page" @endif>Nos Objectifs Spécifiques</a></li>
                            <li class="nav-item"><a href="{{ route('front.team') }}" class="nav-item-link" @if(request()->routeIs('front.team')) aria-current="page" @endif>Équipe Dirigeante</a></li>
                            <li class="nav-item"><a href="{{ route('front.jobs.index') }}" class="nav-item-link" @if(request()->routeIs('front.jobs.index')) aria-current="page" @endif>Recrutement</a></li>
                            <li class="nav-item"><a href="{{ route('front.gallery') }}" class="nav-item-link" @if(request()->routeIs('front.gallery')) aria-current="page" @endif>Galerie</a></li>
                            <li class="nav-item"><a href="{{ route('front.testimonials') }}" class="nav-item-link" @if(request()->routeIs('front.testimonials')) aria-current="page" @endif>Avis des communautés</a></li>
                        </ul>
                    </li>
                    <li class="nav-item has-dropdown">
                        <a href="{{ route('front.domains.index') }}" aria-haspopup="true" class="dropdown-toggle nav-item-link {{ request()->routeIs('front.domains.index') || request()->routeIs('front.domains.show') ? 'active' : '' }}">Domaines d'Intervention</a>
                        <ul class="dropdown-menu wide-dropdown-menu">
                            <li class="nav-item">
                                <div class="row mx-0">
                                    <div class="col-sm-6 dropdown-menu-col">
                                        <a href="{{ route('front.domains.index') }}" class="dropdown-title">Nos Domaines</a>
                                        <ul class="nav flex-column">
                                            @foreach($domains->take(6) as $domain)
                                                <li class="nav-item">
                                                    <a href="{{ route('front.domains.show', $domain->slug) }}" class="nav-item-link">{{ $domain->title }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="col-sm-6 dropdown-menu-col">
                                        <a href="{{ route('front.domains.index') }}" class="dropdown-title">Axes Stratégiques</a>
                                        <ul class="nav flex-column">
                                            @foreach($domains->skip(6) as $domain)
                                                <li class="nav-item">
                                                    <a href="{{ route('front.domains.show', $domain->slug) }}" class="nav-item-link">{{ $domain->title }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('front.projects.index') }}" class="nav-item-link {{ request()->routeIs('front.projects.*') ? 'active' : '' }}" @if(request()->routeIs('front.projects.index')) aria-current="page" @endif>Projets</a>
                    </li>
                    <li class="nav-item has-dropdown">
                        <a href="{{ route('front.blog.index') }}" aria-haspopup="true" class="dropdown-toggle nav-item-link {{ request()->routeIs('front.blog.*') || request()->routeIs('front.events.*') ? 'active' : '' }}">Actualités</a>
                        <ul class="dropdown-menu">
                            <li class="nav-item"><a href="{{ route('front.blog.index') }}" class="nav-item-link" @if(request()->routeIs('front.blog.index')) aria-current="page" @endif>Blog & News</a></li>
                            <li class="nav-item"><a href="{{ route('front.events.index') }}" class="nav-item-link" @if(request()->routeIs('front.events.index')) aria-current="page" @endif>Événements</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('front.partners') }}" class="nav-item-link {{ request()->routeIs('front.partners') ? 'active' : '' }}" @if(request()->routeIs('front.partners')) aria-current="page" @endif>Partenaires</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('front.contact') }}" class="nav-item-link {{ request()->routeIs('front.contact') ? 'active' : '' }}" @if(request()->routeIs('front.contact')) aria-current="page" @endif>Contact</a>
                    </li>
                </ul><!-- /.navbar-nav -->
                <ul class="header-actions d-flex align-items-center position-relative list-unstyled mb-0">
                    <li>
                        <a href="{{ route('front.donations') }}" class="btn btn-primary btn-contact">Nous soutenir</a>
                    </li>
                </ul>
                <button class="close-mobile-menu d-block d-lg-none" type="button" aria-label="Fermer le menu"><i class="fas fa-times" aria-hidden="true"></i></button>
            </div><!-- /.navbar-collapse -->
            @if(!empty($settings['phone']))
            <div class="contact-area d-none d-xxl-flex align-items-center h-100 ml-30">
                <a class="contact-phone d-flex align-items-center" href="tel:{{ preg_replace('/[^+0-9]/', '', $settings['phone']) }}">
                    <div class="contact-icon"><i class="icon-phone" aria-hidden="true"></i></div>
                    <div>
                        <span class="d-block color-body">Besoin d'aide ?</span>
                        <span class="phone-number d-block">{{ $settings['phone'] }}</span>
                    </div>
                </a>
            </div>
            @endif
        </div><!-- /.container -->
    </nav>
</header>