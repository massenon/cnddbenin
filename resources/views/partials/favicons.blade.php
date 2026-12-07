{{-- Jeu complet d'icônes : onglet, favoris, écran d'accueil iOS/Android, couleur de la barre du navigateur. --}}
@php
    // Favicon personnalisé (réglage admin) : utilisé seulement si le fichier existe réellement.
    $customFavicon = !empty($settings['favicon'] ?? null) && is_file(public_path('storage/' . $settings['favicon']))
        ? asset('storage/' . $settings['favicon']) : null;
@endphp
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ $customFavicon ?? asset('favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
<link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<meta name="theme-color" content="#1a5d1a">
