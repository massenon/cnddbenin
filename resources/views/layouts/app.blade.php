@php
    $settings = \App\Support\SiteSettings::all();
    $siteName = $settings['website_name'] ?? 'CNDD ONG';
    $defaultDesc = $settings['mission'] ?? 'ONG CNDD - Protecting Nature, Improving Lives au Bénin.';
    $defaultKeywords = $settings['keywords'] ?? 'ONG, Bénin, Développement Durable, Environnement, Hlanzoun';
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    
    {{-- SEO : title, description, canonical, Open Graph, Twitter Card, JSON-LD (voir App\Support\Seo) --}}
    @include('partials.front.seo', ['livewireTitle' => $title ?? null, 'defaultKeywords' => $defaultKeywords])

    <!-- Favicon Dynamique -->
    @if(!empty($settings['favicon']))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $settings['favicon']) }}">
    @else
        <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon/favicon.png') }}">
    @endif

    <!-- Google Analytics (Global Site Tag) -->
    @if(!empty($settings['google_analytics_id']))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings['google_analytics_id'] }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $settings['google_analytics_id'] }}');
        </script>
    @endif

    <!-- Polices auto-hébergées (plus d'appel à Google Fonts / Font Awesome) : préchargement des fontes du texte courant -->
    <link rel="preload" href="{{ asset('assets/fonts/web/FiraSans-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/web/FiraSans-700.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/icomoon.woff2') }}" as="font" type="font/woff2" crossorigin>

    {{-- CSS regroupé et minifié : fonts + libraries + style + icons + a11y (sources conservées ; voir `npm run build`).
         Accessibilité (WCAG 2.2 AA) : focus visible, contrastes, cibles tactiles, mouvement réduit = a11y.css. --}}
    <link rel="stylesheet" href="{{ asset('assets/css/app.min.css') }}?v={{ filemtime(public_path('assets/css/app.min.css')) }}">

    @stack('head')

    @livewireStyles
</head>

<body>
    <a class="skip-link" href="#contenu">Aller au contenu</a>
    <div class="wrapper">
        @include('partials.front.header')

        <main id="contenu" tabindex="-1">
            {{ $slot }}
        </main>

        @include('partials.front.footer')
    </div>

    {{-- jQuery 3.7.1 + plugins + main.js regroupés et minifiés ; defer = ne bloque plus le rendu. --}}
    <script src="{{ asset('assets/js/app.min.js') }}?v={{ filemtime(public_path('assets/js/app.min.js')) }}" defer></script>
    @livewireScripts
</body>
</html>