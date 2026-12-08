<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Order $order,
        public bool $isNewOrder = true,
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
        $totalFormatted = 'Rp '.number_format((float) $this->order->total_price, 0, ',', '.');

        if ($this->isNewOrder) {
            $mail = (new MailMessage)
                ->subject('Konfirmasi Pesanan '.$this->order->order_number.' | GAMA MART')
                ->greeting('Halo, '.($notifiable->name ?? 'Pelanggan').'!')
                ->line('Terima kasih telah berbelanja di GAMA MART. Pesanan Anda telah kami terima.')
                ->line('Nomor Pesanan: '.$this->order->order_number)
                ->line('Total Pembayaran: '.$totalFormatted)
                ->line('Metode Pembayaran: '.$this->order->payment_method)
                ->line('Status Saat Ini: '.$this->order->status);
        } else {
            $mail = (new MailMessage)
                ->subject('Pembaruan Status Pesanan '.$this->order->order_number.' | GAMA MART')
                ->greeting('Halo, '.($notifiable->name ?? 'Pelanggan').'!')
                ->line('Status pesanan Anda di GAMA MART telah diperbarui.')
                ->line('Nomor Pesanan: '.$this->order->order_number)
                ->line('Status Terbaru: '.$this->order->status)
                ->line('Total Pembayaran: '.$totalFormatted);

            if ($this->order->status === Order::STATUS_CANCELLED && $this->order->cancellation_reason) {
                $mail->line('Alasan Pembatalan: '.$this->order->cancellation_reason);
            }
        }

        return $mail
            ->action('Lihat Detail Pesanan', route('account.orders.show', $this->order))
            ->line('Terima kasih telah menggunakan GAMA MART.');
    }
}
