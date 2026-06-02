<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends VerifyEmail
{
    /**
     * Override URL agar kompatibel dengan akses via IP lokal.
     * Hapus signed parameter agar link tidak expire/invalid saat diakses via IP berbeda.
     */
    protected function verificationUrl($notifiable)
    {
        $id   = $notifiable->getKey();
        $hash = sha1($notifiable->getEmailForVerification());

        // Gunakan route sederhana tanpa signed parameter
        return url("/email/verify/{$id}/{$hash}");
    }

    public function toMail($notifiable)
    {
        $url = $this->verificationUrl($notifiable);

        return (new MailMessage)
            ->subject('Verifikasi Email AlumniConnect')
            ->greeting('Selamat datang di AlumniConnect 🎓')
            ->line('Klik tombol di bawah untuk mengaktifkan akun kamu.')
            ->action('Verifikasi Akun', $url)
            ->line('Jika kamu tidak merasa mendaftar, abaikan email ini.')
            ->salutation('Tim AlumniConnect');
    }
}