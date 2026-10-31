<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BroadcastMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param string $penerima  'alumni' atau 'umum' — dipakai untuk memilih teks penutup di email.
     */
    public function __construct(
        public string $judul,
        public string $isi,
        public string $nama,
        public string $penerima = 'umum',
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->judul);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.broadcast');
    }
}
