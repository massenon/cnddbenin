<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Métadonnées SEO de la requête courante (une instance par requête, partagée composant <-> layout).
        $this->app->scoped(\App\Support\Seo::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Les requêtes Livewire (actions des composants) repassent par le contrôle de rôle de la route d'origine.
        \Livewire\Livewire::addPersistentMiddleware([
            \App\Http\Middleware\EnsureRole::class,
            \App\Http\Middleware\EnsureUnlocked::class,
        ]);

        // @imgsize('storage/partners/logo.png') => width="…" height="…" (dimensions réelles, anti-décalage de mise en page).
        // @srcset('storage/blog/photo.jpg', '(max-width: 576px) 100vw, 400px') => srcset + sizes (variantes WebP si elles existent).
        \Illuminate\Support\Facades\Blade::directive('srcset', fn (string $expression) => "<?php echo \\App\\Support\\ImageInfo::srcset({$expression}); ?>");
        \Illuminate\Support\Facades\Blade::directive('imgsize', fn (string $expression) => "<?php echo \\App\\Support\\ImageInfo::attrs({$expression}); ?>");
    }
}
