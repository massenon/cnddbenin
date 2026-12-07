<?php

declare(strict_types=1);

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin-auth')]
#[Title('Session Verrouillée - CNDD Admin')]
class LockScreen extends Component
{
    public string $password = '';

    /** Arriver sur cet écran verrouille la session (lien « Verrouiller » ou délai d'inactivité). */
    public function mount(): void
    {
        session()->put('locked', true);
    }

    public function unlock(): void
    {
        $this->validate([
            'password' => ['required', 'string'],
        ]);

        $this->ensureIsNotRateLimited();

        if (!Hash::check($this->password, auth()->user()->password)) {
            RateLimiter::hit($this->throttleKey(), 300);

            throw ValidationException::withMessages([
                'password' => 'Mot de passe incorrect.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        // Déverrouillage : on enlève le drapeau et on relance le compteur d'inactivité
        session()->forget('locked');
        session()->put('last_activity', time());

        $this->redirect(route('admin.dashboard'));
    }

    protected function throttleKey(): string
    {
        return 'lock:' . auth()->id() . '|' . request()->ip();
    }

    /** 5 essais par 5 minutes : l'écran de verrouillage ne doit pas permettre de deviner le mot de passe. */
    protected function ensureIsNotRateLimited(): void
    {
        if (RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            $seconds = RateLimiter::availableIn($this->throttleKey());

            throw ValidationException::withMessages([
                'password' => 'Trop de tentatives. Réessayez dans ' . ceil($seconds / 60) . ' minute(s).',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.auth.lock-screen');
    }
}