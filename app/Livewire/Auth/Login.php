<?php

declare(strict_types=1);

namespace App\Livewire\Auth;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin-auth')]
#[Title('Connexion - CNDD Admin')]
class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    /**
     * Gère l'authentification sécurisée
     */
    public function login(): void
    {
        $this->validate([
            // Pas de règle « exists:users,email » : elle révélait quelles adresses ont un compte.
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $this->ensureIsNotRateLimited();

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password, 'status' => true], $this->remember)) {
            // Incrémente les compteurs de tentatives en cas d'échec
            RateLimiter::hit($this->throttleKey(), 600); // Bloque pendant 10 min après X essais (email + IP)
            RateLimiter::hit($this->ipThrottleKey(), 600); // Compteur par IP seule : varier l'email ne contourne plus la limite

            // Message générique : identique que le compte n'existe pas, que le mot de passe soit faux
            // ou que le compte soit suspendu.
            throw ValidationException::withMessages([
                'email' => 'Identifiants incorrects ou compte indisponible.',
            ]);
        }

        // 1. Protection contre le vol de session (Session Fixation)
        session()->regenerate();

        // 2. Réinitialisation du limiteur après succès
        RateLimiter::clear($this->throttleKey());

        // 2 bis. Trace de la dernière connexion (colonnes users.last_login_at / last_login_ip).
        // Une erreur ici ne doit jamais empêcher la connexion.
        try {
            Auth::user()->forceFill([
                'last_login_at' => now(),
                'last_login_ip' => request()->ip(),
            ])->save();
        } catch (\Throwable $e) {
            Log::warning('Login : mise à jour de la dernière connexion impossible', ['exception' => $e->getMessage()]);
        }

        // 3. Journal d'audit : connexion réussie (consultable dans Administration > Journal d'audit)
        try {
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'login',
                'model' => User::class,
                'model_id' => (int) Auth::id(),
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Login : écriture du journal d’audit impossible', ['exception' => $e->getMessage()]);
        }

        $this->redirectIntended(route('admin.dashboard'));
    }

    /**
     * Vérifie si l'utilisateur n'abuse pas des tentatives (Anti-Brute Force)
     */
    protected function ensureIsNotRateLimited(): void
    {
        $byEmail = RateLimiter::tooManyAttempts($this->throttleKey(), 5);
        $byIp = RateLimiter::tooManyAttempts($this->ipThrottleKey(), 20);

        if (!$byEmail && !$byIp) {
            return;
        }

        $seconds = max(
            $byEmail ? RateLimiter::availableIn($this->throttleKey()) : 0,
            $byIp ? RateLimiter::availableIn($this->ipThrottleKey()) : 0,
        );

        throw ValidationException::withMessages([
            'email' => "Trop de tentatives. Veuillez réessayer dans {$seconds} secondes.",
        ]);
    }

    /**
     * Clé unique pour le throttle basée sur l'IP et l'email
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }

    /**
     * Clé de throttle par IP seule (limite plus large, contre les essais en variant l'email)
     */
    protected function ipThrottleKey(): string
    {
        return 'login-ip|' . request()->ip();
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}