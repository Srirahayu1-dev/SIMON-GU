<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetSandiAdmin extends Notification
{
    public function __construct(public string $token)
    {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $tautan = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        $menit = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);

        return (new MailMessage)
            ->subject('Reset kata sandi Admin SIMON-GU')
            ->greeting('Halo, ' . $notifiable->name . '.')
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun Admin SIMON-GU Anda.')
            ->action('Atur kata sandi baru', $tautan)
            ->line('Tautan ini berlaku selama ' . $menit . ' menit dan hanya dapat dipakai sekali.')
            ->line('Jika Anda tidak merasa memintanya, abaikan email ini. Kata sandi Anda tidak berubah.')
            ->salutation('Salam, SIMON-GU Kantor Pertanahan Kabupaten Majalengka');
    }
}