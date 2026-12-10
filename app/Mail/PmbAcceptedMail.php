<?php

namespace App\Mail;

use App\Models\PmbRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PmbAcceptedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public PmbRegistration $registration,
        public ?string $initialPassword = null,
        public ?string $waGroupLabel = null,
        public ?string $waGroupUrl = null,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pemberitahuan Penerimaan PMB Matla Islamic Academy - ' . $this->registration->registration_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            text: 'emails.pmb-accepted',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
