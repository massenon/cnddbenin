<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Page Expirée | CNDD ONG</title>
    <link rel="icon" type="image/png" href="{{ asset('admin_assets/assets/images/favicon.png') }}">
    
    <!-- GXON Styles -->
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/libs/flaticon/css/all/all.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/css/styles.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="page-layout">
        <div class="error-cover-wrapper">
            <div class="row g-0">
                <div class="col-lg-6 align-self-center">
                    <div class="error-wrapper text-center">
                        <div class="error-status">419</div>
                        <h2 class="error-heading">Page Expirée</h2>
                        <p class="error-text mb-4">Désolé, la page a expiré en raison d'une longue période d'inactivité. Veuillez rafraîchir et réessayer.</p>
                        <a href="{{ url()->previous() }}" class="btn btn-primary">
                            <i class="fi fi-rr-arrow-small-left scale-4x me-1"></i> Retour à la page précédente
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="error-cover" style="background-image: url({{ asset('admin_assets/assets/images/auth/auth-cover-bg.png') }});">
                        <img src="{{ asset('admin_assets/assets/images/error/vector.png') }}" alt="419" class="img-fluid cover-img">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('admin_assets/assets/libs/global/global.min.js') }}"></script>
</body>
</html>