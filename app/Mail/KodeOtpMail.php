<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Sengaja tidak di-queue: terkirim langsung, tidak perlu menjalankan queue worker. */
class KodeOtpMail extends Mailable
{
    public function __construct(
        public User $user,
        public string $kode,
        public string $tujuan,
        public int $menit,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: "{$this->kode} adalah kode verifikasi Mooya kamu");
    }

    public function content(): Content
    {
        return new Content(view: 'emails.otp');
    }
}
