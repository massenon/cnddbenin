<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class NewsletterMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $subjectContent;
    public string $bodyContent;
    public ?string $unsubscribeUrl;

    public function __construct(string $subject, string $content, ?string $unsubscribeUrl = null)
    {
        $this->subjectContent = $subject;
        $this->bodyContent = $content;
        $this->unsubscribeUrl = $unsubscribeUrl;
    }

    /** En-tête List-Unsubscribe : « se désabonner » natif des clients de messagerie. */
    public function headers(): Headers
    {
        return new Headers(
            text: $this->unsubscribeUrl ? ['List-Unsubscribe' => '<' . $this->unsubscribeUrl . '>'] : [],
        );
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectContent,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter', // On va créer cette vue
        );
    }
}