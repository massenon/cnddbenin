<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#316AFF">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title ?? '' }} @yield('title') | CNDD ONG</title>

    <link rel="icon" type="image/png" href="{{ asset('admin_assets/assets/images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    <!-- GXON Required Stylesheets -->
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/flaticon/css/all/all.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/lucide/lucide.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/simplebar/simplebar.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/node-waves/waves.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/bootstrap-select/css/bootstrap-select.min.css') }}">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- GXON Theme Styles -->
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/css/admin-extra.css') }}">
    
    @stack('styles')
    @livewireStyles
</head>

<body>
    <div class="page-layout">

        @include('partials.admin.topbar')
        @include('partials.admin.sidebar')
        @include('partials.admin.sidebar-right')
        <livewire:admin.global-search />

        <main class="app-wrapper">
            <div class="container">
                <!-- Page Head -->
                <div class="app-page-head d-flex align-items-center justify-content-between">
                    <div class="clearfix">
                        <h1 class="app-page-title">@yield('page-title')</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                                @yield('breadcrumb')
                            </ol>
                        </nav>
                    </div>
                    <div class="app-page-head-end">
                        @yield('actions')
                    </div>
                </div>

                <!-- Page Content -->
                @if(isset($slot))
                    {{ $slot }}
                @else
                    @yield('content')
                @endif
            </div>
        </main>

        <footer class="footer-wrapper bg-body">
            <div class="container">
                <div class="row g-2">
                    <div class="col-lg-6 text-center text-md-start">
                        <p class="mb-0">© {{ date('Y') }} <strong>CNDD - Communautés Nature & Développement Durable</strong>.</p>
                    </div>
                </div>
            </div>
        </footer>

    </div>

    <!-- GXON Scripts -->
    <script src="{{ asset('admin_assets/assets/libs/global/global.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/appSettings.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/main.js') }}"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    @livewireScripts
    @include('partials.admin.scripts')
    @stack('scripts')
</body>
</html>