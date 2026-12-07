<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Verrouillage de session de l'admin (écran « Session verrouillée »).
 *
 * La session est verrouillée soit à la demande (lien « Verrouiller »), soit après une période
 * d'inactivité (config('admin.lock_after_minutes'), 0 = désactivé). Tant qu'elle l'est, toute page ou
 * action Livewire de l'espace admin renvoie vers l'écran de déverrouillage.
 */
class EnsureUnlocked
{
    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->session();
        $minutes = (int) config('admin.lock_after_minutes', 30);

        if (!$session->get('locked') && $minutes > 0) {
            $last = (int) $session->get('last_activity', time());
            if (time() - $last > $minutes * 60) {
                $session->put('locked', true);
            }
        }

        if ($session->get('locked')) {
            // Requête Livewire (XHR) : on évite une redirection HTML, la page se rechargera sur l'écran de verrouillage.
            if ($request->expectsJson() || $request->header('X-Livewire')) {
                abort(423, 'Session verrouillée.');
            }

            return redirect()->route('admin.lock');
        }

        $session->put('last_activity', time());

        return $next($request);
    }
}
