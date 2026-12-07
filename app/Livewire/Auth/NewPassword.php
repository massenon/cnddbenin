<?php

declare(strict_types=1);

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin-auth')]
#[Title('Nouveau Mot de passe - CNDD Admin')]
class NewPassword extends Component
{
    public string $token;
    public string $email;
    public string $password = '';
    public string $password_confirmation = '';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->email = request()->query('email', '');
    }

    public function resetPassword(): void
    {
        $this->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::broker()->reset(
            [
                'token' => $this->token,
                'email' => $this->email,
                'password' => $this->password,
                'password_confirmation' => $this->password_confirmation,
            ],
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60))->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            session()->flash('status', 'Mot de passe réinitialisé !');
            $this->redirect(route('admin.login'));
        } else {
            // Message volontairement neutre (lien invalide/expiré ou adresse inconnue : même texte).
            $message = $status === Password::RESET_THROTTLED
                ? 'Trop de tentatives. Veuillez patienter une minute avant de réessayer.'
                : 'Ce lien de réinitialisation est invalide ou a expiré. Veuillez faire une nouvelle demande.';

            $this->addError('password', $message);
        }
    }

    public function render()
    {
        return view('livewire.auth.new-password');
    }
}