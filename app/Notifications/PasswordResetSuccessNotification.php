<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordResetSuccessNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $resetAt,
        public string $ipAddress,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Konfirmasi Reset Password Berhasil | GAMA MART')
            ->greeting('Halo, '.($notifiable->name ?? 'Pelanggan').'!')
            ->line('Password akun GAMA MART Anda telah berhasil diubah.')
            ->line('Waktu Perubahan: '.$this->resetAt)
            ->line('Alamat IP: '.$this->ipAddress)
            ->action('Masuk ke Akun Anda', route('login'))
            ->line('Jika Anda tidak melakukan perubahan ini, segera hubungi administrator GAMA MART.');
    }
}
