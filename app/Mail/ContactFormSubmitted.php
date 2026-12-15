<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactFormSubmitted extends Mailable
{
    public function __construct(
        public string $name,
        public string $email,
        public string $messageBody,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [
                new Address($this->email, $this->name),
            ],
            subject: 'Formularz kontaktowy z Ed Investment',
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'mail.contact-form-submitted',
        );
    }
}
