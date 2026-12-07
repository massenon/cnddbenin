<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#316AFF">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title ?? 'Authentification' }} | CNDD Admin</title>

    <!-- GXON Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('admin_assets/assets/images/favicon.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <!-- GXON Required Stylesheet -->
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/flaticon/css/all/all.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/lucide/lucide.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/simplebar/simplebar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/node-waves/waves.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/css/styles.css') }}">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    @livewireStyles
</head>

<body>
    <div class="page-layout">
        <div class="auth-wrapper min-vh-100 px-2" style="background-image: url({{ asset('admin_assets/assets/images/auth/auth.webp') }}); background-size: cover; background-position: center;">
            <div class="row g-0 min-vh-100">
                <div class="col-xl-5 col-lg-6 ms-auto px-sm-4 align-self-center py-4">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('admin_assets/assets/libs/global/global.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/appSettings.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/main.js') }}"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    @livewireScripts
</body>
</html>