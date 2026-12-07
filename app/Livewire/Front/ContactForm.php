<?php

declare(strict_types=1);

namespace App\Livewire\Front;

use App\Mail\ContactMessageMail;
use App\Models\ContactMessage;
use App\Support\SiteSettings;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Throwable;

#[Layout('layouts.app')]
#[Title('Contactez-nous')]
class ContactForm extends Component
{
    /** Sujets proposés (valeur enregistrée => libellé affiché). */
    public const SUBJECTS = [
        'Information' => "Demande d'information",
        'Partenariat' => 'Devenir Partenaire',
        'Volontariat' => 'Devenir Volontaire',
        'Projet' => 'Question sur un Projet',
    ];

    private const MAX_PER_HOUR = 5;

    public string $name = '';
    public string $last_name = '';
    public string $email = '';
    public string $phone = '';
    public string $subject = 'Information';
    public string $message = '';

    /** Honeypot : champ masqué que seuls les robots remplissent. */
    public string $website = '';

    /** Message envoyé à l'équipe avec succès. */
    public bool $success = false;

    /** Message enregistré mais notification e-mail en échec (texte à afficher au visiteur). */
    public ?string $warning = null;

    public function sendMessage(): void
    {
        $this->success = false;
        $this->warning = null;

        // Honeypot : on fait semblant d'accepter, sans rien enregistrer ni envoyer.
        if ($this->website !== '') {
            $this->success = true;
            $this->resetForm();

            return;
        }

        $throttleKey = 'contact-form|' . request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_PER_HOUR)) {
            $minutes = (int) ceil(RateLimiter::availableIn($throttleKey) / 60);
            $this->addError('message', "Vous avez envoyé trop de messages. Veuillez réessayer dans {$minutes} minute(s).");

            return;
        }

        $this->validate([
            'name' => 'required|string|min:2|max:100',
            'last_name' => 'nullable|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:30',
            'subject' => 'required|in:' . implode(',', array_keys(self::SUBJECTS)),
            'message' => 'required|string|min:10|max:5000',
        ], [
            'name.required' => 'Veuillez indiquer votre prénom.',
            'name.min' => 'Le prénom doit contenir au moins 2 caractères.',
            'email.required' => 'Veuillez indiquer votre adresse e-mail.',
            'email.email' => 'Cette adresse e-mail ne semble pas valide.',
            'message.required' => 'Veuillez écrire votre message.',
            'message.min' => 'Votre message doit contenir au moins 10 caractères.',
            'message.max' => 'Votre message est trop long (5000 caractères maximum).',
            'subject.in' => 'Veuillez choisir un sujet dans la liste.',
        ]);

        RateLimiter::hit($throttleKey, 3600);

        // 1. Enregistrement en base : le message n'est jamais perdu, même si l'e-mail échoue.
        try {
            $contact = ContactMessage::create([
                'name' => trim($this->name . ' ' . $this->last_name),
                'email' => $this->email,
                'phone' => $this->phone !== '' ? $this->phone : null,
                'subject' => self::SUBJECTS[$this->subject] ?? $this->subject,
                'message' => $this->message,
                'ip' => request()->ip(),
            ]);
        } catch (Throwable $e) {
            Log::error('Contact : enregistrement du message impossible', ['exception' => $e->getMessage()]);
            $this->addError('message', "Une erreur technique est survenue : votre message n'a pas pu être enregistré. Merci de réessayer ou de nous écrire directement par e-mail.");

            return;
        }

        // 2. Notification e-mail à l'équipe (adresse des paramètres du site, sinon expéditeur par défaut).
        $recipient = (string) SiteSettings::get('contact_email', config('mail.from.address'));

        try {
            if ($recipient === '') {
                throw new \RuntimeException('Aucune adresse de réception configurée (paramètre contact_email).');
            }

            Mail::to($recipient)->send(new ContactMessageMail($contact));
        } catch (Throwable $e) {
            Log::error('Contact : envoi de la notification e-mail impossible', [
                'contact_message_id' => $contact->id,
                'exception' => $e->getMessage(),
            ]);

            $this->warning = "Votre message a bien été enregistré, mais la notification n'a pas pu être envoyée à notre équipe par e-mail. "
                . "Il sera traité dès que possible. Vous pouvez aussi nous écrire directement à l'adresse indiquée sur cette page.";
            $this->resetForm();

            return;
        }

        $this->success = true;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['name', 'last_name', 'email', 'phone', 'message', 'website']);
        $this->subject = 'Information';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.front.contact-form', [
            'settings' => SiteSettings::all(),
            'subjects' => self::SUBJECTS,
        ]);
    }
}
