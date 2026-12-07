<?php

declare(strict_types=1);

namespace App\Livewire\Front\Concerns;

use Illuminate\Support\Facades\RateLimiter;

/**
 * Protection anti-spam commune aux formulaires publics Livewire :
 *  - un champ « honeypot » (public $website) invisible pour les humains ;
 *  - une limitation de débit par IP (RateLimiter), avec un message clair en cas de dépassement.
 *
 * Utilisation : le composant appelle honeypotTripped() puis throttled() avant validate(),
 * et hitThrottle() une fois les données valides. La vue inclut partials/front/honeypot.
 */
trait GuardsPublicForm
{
    /** Honeypot : champ masqué que seuls les robots remplissent. */
    public string $website = '';

    protected function honeypotTripped(): bool
    {
        return $this->website !== '';
    }

    /**
     * Retourne true (et ajoute une erreur sur $errorField) si l'IP a dépassé $max envois sur la période.
     */
    protected function throttled(string $scope, string $errorField, int $max = 5): bool
    {
        $key = $this->throttleKey($scope);

        if (RateLimiter::tooManyAttempts($key, $max)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));
            $this->addError($errorField, "Vous avez effectué trop de tentatives. Veuillez réessayer dans {$minutes} minute(s).");

            return true;
        }

        return false;
    }

    protected function hitThrottle(string $scope, int $decaySeconds = 3600): void
    {
        RateLimiter::hit($this->throttleKey($scope), $decaySeconds);
    }

    private function throttleKey(string $scope): string
    {
        return $scope . '|' . request()->ip();
    }
}
