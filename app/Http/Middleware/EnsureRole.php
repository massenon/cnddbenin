<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restreint une route à certains rôles (colonne users.role).
 *
 * Usage : ->middleware('role:admin,manager')
 * Le rôle « admin » est toujours autorisé. Un compte suspendu (users.status = false) est refusé.
 */
class EnsureRole
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        abort_unless($user !== null, 403);
        abort_unless((bool) $user->status, 403, 'Compte suspendu.');

        if ($user->role !== 'admin' && !in_array($user->role, $roles, true)) {
            abort(403, 'Accès réservé.');
        }

        return $next($request);
    }
}
