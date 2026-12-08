<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $token,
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
        $resetUrl = route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);

        return (new MailMessage)
            ->subject('Permintaan Reset Password | GAMA MART')
            ->greeting('Halo, '.($notifiable->name ?? 'Pelanggan').'!')
            ->line('Kami menerima permintaan untuk mereset password akun GAMA MART Anda.')
            ->action('Reset Password Sekarang', $resetUrl)
            ->line('Tautan reset password ini berlaku selama '.config('auth.passwords.users.expire', 60).' menit.')
            ->line('Jika Anda tidak merasa meminta reset password, abaikan email ini.');
    }
}
