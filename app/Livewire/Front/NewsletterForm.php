<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Livewire\Front\Concerns\GuardsPublicForm;
use App\Models\Newsletter;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use Livewire\Component;

class NewsletterForm extends Component
{
    use GuardsPublicForm;

    /**
     * Message volontairement identique que l'adresse soit nouvelle, déjà inscrite ou réactivée :
     * il ne permet pas de deviner si une adresse figure dans la liste (pas d'énumération).
     */
    private const NEUTRAL_MESSAGE = "Merci ! Votre demande d'inscription a bien été prise en compte.";

    public string $email = '';

    /** Message de confirmation affiché dans la zone annoncée aux lecteurs d'écran. */
    public ?string $status = null;

    public function subscribe(): void
    {
        $this->status = null;

        // Honeypot : on fait semblant d'accepter, sans rien enregistrer.
        if ($this->honeypotTripped()) {
            $this->reset(['email', 'website']);
            $this->status = self::NEUTRAL_MESSAGE;

            return;
        }

        if ($this->throttled('newsletter', 'email')) {
            return;
        }

        $this->validate([
            'email' => 'required|email|max:150',
        ], [
            'email.required' => 'Veuillez saisir votre adresse e-mail.',
            'email.email' => 'Cette adresse e-mail ne semble pas valide.',
            'email.max' => 'Cette adresse e-mail est trop longue.',
        ]);

        $this->hitThrottle('newsletter');

        $email = Str::lower(trim($this->email));
        $subscriber = Newsletter::where('email', $email)->first();

        try {
            if ($subscriber === null) {
                Newsletter::create([
                    'email' => $email,
                    'token' => self::newToken(),
                    'is_active' => true,
                ]);
            } else {
                $changes = [];
                // Réinscription volontaire d'une adresse précédemment désabonnée.
                if (! $subscriber->is_active) {
                    $changes['is_active'] = true;
                }
                // Jeton nécessaire au lien de désinscription.
                if (empty($subscriber->token)) {
                    $changes['token'] = self::newToken();
                }
                if ($changes !== []) {
                    $subscriber->update($changes);
                }
            }
        } catch (QueryException) {
            // Course : l'adresse vient d'être inscrite par une autre requête (index unique). Rien à faire.
        }

        $this->reset(['email', 'website']);
        $this->status = self::NEUTRAL_MESSAGE;
    }

    /** Jeton aléatoire unique (utilisé dans les liens de désinscription signés). */
    public static function newToken(): string
    {
        do {
            $token = Str::random(40);
        } while (Newsletter::where('token', $token)->exists());

        return $token;
    }

    public function render()
    {
        return view('livewire.front.newsletter-form');
    }
}
