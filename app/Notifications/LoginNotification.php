<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $method,
        public string $ipAddress,
        public string $loggedInAt,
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
            ->subject('Notifikasi Login Akun GAMA MART')
            ->greeting('Halo, '.($notifiable->name ?? 'Pelanggan').'!')
            ->line('Kami mendeteksi aktivitas login baru pada akun GAMA MART Anda.')
            ->line('Metode Login: '.$this->method)
            ->line('Waktu: '.$this->loggedInAt)
            ->line('Alamat IP: '.$this->ipAddress)
            ->line('Jika ini bukan Anda, segera ubah password akun Anda melalui fitur Lupa Password.')
            ->action('Buka GAMA MART', route('home'));
    }
}
