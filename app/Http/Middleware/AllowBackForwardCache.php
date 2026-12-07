<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Livewire\Features\SupportDisablingBackButtonCache\SupportDisablingBackButtonCache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Livewire ajoute « Cache-Control: no-store » à chaque page contenant un composant, ce qui interdit le
 * cache de navigation (bouton Précédent instantané) et fait échouer l'audit Lighthouse « bf-cache ».
 *
 * Les pages publiques en lecture seule n'ont aucune raison d'en être privées : on rétablit le cache de
 * navigation pour elles (GET/HEAD seulement). Les pages d'administration gardent le comportement de Livewire.
 */
class AllowBackForwardCache
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethodSafe() && ! $response->isRedirection()) {
            SupportDisablingBackButtonCache::$disableBackButtonCache = false;
        }

        return $response;
    }
}
