<?php

declare(strict_types=1);

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;

#[Layout('layouts.admin-auth')]
#[Title('Récupération - CNDD Admin')]
class ForgotPassword extends Component
{
    private const MAX_ATTEMPTS = 3;
    private const DECAY_SECONDS = 900; // 15 minutes

    public string $email = '';
    public ?string $status = null;

    public function sendResetLink(): void
    {
        $this->validate(['email' => 'required|email']);

        $this->ensureIsNotRateLimited();

        // Chaque demande compte, qu'elle aboutisse ou non : sans cela le compteur
        // restait à 0 et la limite ne se déclenchait jamais.
        RateLimiter::hit($this->throttleKey(), self::DECAY_SECONDS);

        try {
            // Le résultat (envoyé / compte inconnu / trop rapproché) n'est volontairement pas
            // exposé : on ne révèle jamais si une adresse correspond à un compte.
            Password::broker()->sendResetLink(['email' => $this->email]);
        } catch (Throwable $e) {
            Log::error('Réinitialisation du mot de passe : envoi impossible', ['exception' => $e->getMessage()]);
        }

        $this->status = "Si un compte correspond à cette adresse, un lien de réinitialisation vient d'être envoyé. Pensez à vérifier vos courriers indésirables.";
        $this->email = '';
    }

    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_ATTEMPTS)) {
            return;
        }

        $minutes = (int) ceil(RateLimiter::availableIn($this->throttleKey()) / 60);

        throw ValidationException::withMessages([
            'email' => "Trop de demandes. Veuillez réessayer dans {$minutes} minute(s).",
        ]);
    }

    protected function throttleKey(): string
    {
        return Str::transliterate('forgot-password|' . request()->ip());
    }

    public function render()
    {
        return view('livewire.auth.forgot-password');
    }
}
