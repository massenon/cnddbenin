<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Notification envoyée à l'équipe quand un visiteur utilise le formulaire de contact.
 * Le Reply-To est l'adresse du visiteur : « Répondre » écrit directement à la personne.
 */
class ContactMessageMail extends Mailable
{
    public function __construct(public ContactMessage $contact)
    {
    }

    public function envelope(): Envelope
    {
        $subject = trim((string) $this->contact->subject) !== ''
            ? $this->contact->subject
            : 'Nouveau message';

        return new Envelope(
            subject: '[Site CNDD] ' . $subject . ' — ' . $this->contact->name,
            replyTo: [new Address($this->contact->email, $this->contact->name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-message');
    }
}
