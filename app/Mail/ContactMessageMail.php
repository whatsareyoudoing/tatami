<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Pesan dari form "Hubungi Kami" ke email toko. Admin cukup tekan "Balas" untuk menjawab pengirim.
 */
class ContactMessageMail extends Mailable
{
    public function __construct(
        public string $nama,
        public string $email,
        public string $pesan,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Pesan dari Website: {$this->nama}",
            replyTo: [new Address($this->email, $this->nama)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-message');
    }
}
