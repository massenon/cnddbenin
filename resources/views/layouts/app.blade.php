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
    @include('partials.favicons')

    {{-- Google Analytics : la file d'attente gtag() est prête tout de suite, mais le script (~150 Ko) ne se charge
         qu'au premier geste du visiteur ou 6 s après le chargement de la page, pour ne pas bloquer le rendu. --}}
    @if(!empty($settings['google_analytics_id']))
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $settings['google_analytics_id'] }}');
            (function () {
                var started = false;
                function start() {
                    if (started) { return; }
                    started = true;
                    var s = document.createElement('script');
                    s.async = true;
                    s.src = 'https://www.googletagmanager.com/gtag/js?id={{ $settings['google_analytics_id'] }}';
                    document.head.appendChild(s);
                }
                ['pointerdown', 'keydown', 'touchstart', 'scroll'].forEach(function (ev) {
                    window.addEventListener(ev, start, {once: true, passive: true});
                });
                window.addEventListener('load', function () { setTimeout(start, 6000); }, {once: true});
            })();
        </script>
    @endif

    <!-- Polices auto-hébergées (plus d'appel à Google Fonts / Font Awesome) : préchargement des fontes du texte courant -->
    {{-- Fontes réellement affichées au premier rendu (Fira Sans 500/700 = titres et menu, Roboto variable 400-700 = texte) :
         préchargées en parallèle du CSS pour éviter une seconde mise en page au moment du remplacement de police. --}}
    <link rel="preload" href="{{ asset('assets/fonts/web/FiraSans-500.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/web/FiraSans-700.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/web/Roboto-var.woff2') }}" as="font" type="font/woff2" crossorigin>

    {{-- CSS regroupé et minifié : fonts + libraries + style + icons + a11y (sources conservées ; voir `npm run build`).
         Accessibilité (WCAG 2.2 AA) : focus visible, contrastes, cibles tactiles, mouvement réduit = a11y.css.
         Feuille sur mesure de la page (scripts/build-critical-css.mjs, docs/PERFORMANCE.md) insérée en ligne : aucune requête
         bloquante et seulement les règles utiles à la page. Une page sans fichier (erreurs, route non couverte) et toute page
         affichée avec des erreurs de validation ou d'anciennes saisies gardent la feuille complète app.min.css. --}}
    @php
        $pageCssFile = ($routeName = request()->route()?->getName()) ? public_path('assets/css/pages/'.$routeName.'.css') : null;
        $hasMessage = $errors->any() || session()->hasOldInput();
        $pageCss = ($pageCssFile && ! $hasMessage && is_file($pageCssFile))
            ? str_replace('url(/assets/', 'url('.asset('assets').'/', (string) file_get_contents($pageCssFile))
            : null;
    @endphp
    @if($pageCss)
    <style>{!! $pageCss !!}</style>
    @else
    <link rel="stylesheet" href="{{ asset('assets/css/app.min.css') }}?v={{ filemtime(public_path('assets/css/app.min.css')) }}">
    @endif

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
    @include('partials.front.livewire-lazy')
</body>
</html>