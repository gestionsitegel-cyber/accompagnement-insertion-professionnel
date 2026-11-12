<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $contactData;

    /**
     * Créer une nouvelle instance du message.
     */
    public function __construct(array $contactData)
    {
        $this->contactData = $contactData;
    }

    /**
     * Définir l'objet et l'expéditeur de réponse.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouvelle demande de contact - GEL Sud Bénin',
            replyTo: [
                new Address(
                    $this->contactData['email'],
                    $this->contactData['name']
                ),
            ],
        );
    }

    /**
     * Définir la vue du message.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact.message',
            with: [
                'contactData' => $this->contactData,
            ],
        );
    }

    /**
     * Définir les pièces jointes.
     */
    public function attachments(): array
    {
        return [];
    }
}
