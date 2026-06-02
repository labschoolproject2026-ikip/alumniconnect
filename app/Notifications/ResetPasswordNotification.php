<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    public function toMail($notifiable)
    {
        $url = url('/reset-password/'.$this->token.'?email='.$notifiable->email);

        return (new MailMessage)
            ->subject('Reset Password AlumniConnect')
            ->greeting('Halo ' . $notifiable->name . ' 👋')
            ->line('Kami menerima permintaan reset password untuk akun kamu.')
            ->action('Reset Password', $url)
            ->line('Link ini hanya berlaku beberapa menit untuk keamanan akun kamu.')
            ->salutation('Salam, AlumniConnect');
    }
}