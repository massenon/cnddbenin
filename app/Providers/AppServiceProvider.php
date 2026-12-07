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
    }
}
