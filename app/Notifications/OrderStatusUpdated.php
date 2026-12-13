<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Email #2 - KONDISI CUSTOM (studi kasus Kantinku).
 * Dikirim ke pelanggan ketika admin mengubah STATUS pesanannya
 * (Pending -> Diproses -> Selesai / Dibatalkan).
 *
 * Penerima adalah tabel customers (bukan users), jadi dikirim sebagai
 * on-demand notification: Notification::route('mail', ...)->notify(...)
 */
class OrderStatusUpdated extends Notification
{
    use Queueable;

    public function __construct(
        public string $customerName,
        public int|string $orderId,
        public string $productName,
        public int $quantity,
        public float|string $totalPrice,
        public string $oldStatus,
        public string $newStatus,
    ) {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Status Pesanan #' . $this->orderId . ' : ' . $this->newStatus)
            ->greeting('Halo, ' . $this->customerName . '!')
            ->line('Status pesanan Anda telah diperbarui.')
            ->line('Pesanan: #' . $this->orderId)
            ->line('Menu: ' . $this->productName . ' x ' . $this->quantity)
            ->line('Total: Rp ' . number_format((float) $this->totalPrice, 0, ',', '.'))
            ->line('Status: ' . $this->oldStatus . ' → ' . $this->newStatus);

        // Pesan tambahan sesuai status baru
        $mail->line(match ($this->newStatus) {
            'Diproses'   => 'Pesanan Anda sedang kami siapkan.',
            'Selesai'    => 'Pesanan Anda sudah selesai. Selamat menikmati!',
            'Dibatalkan' => 'Mohon maaf, pesanan Anda dibatalkan. Hubungi kami jika ada pertanyaan.',
            default      => 'Pesanan Anda menunggu untuk diproses.',
        });

        return $mail->salutation('Salam, Sistem Management');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id'   => $this->orderId,
            'old_status' => $this->oldStatus,
            'new_status' => $this->newStatus,
        ];
    }
}
