<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;
    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    // UBAH DISINI: Tambahkan 'database'
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('🔔 Pesanan Baru #' . $this->order->id)
                    ->greeting('Halo Admin!')
                    ->line('Pesanan baru dari ' . $this->order->user->name)
                    ->action('Cek Pesanan', route('admin.orders.show', $this->order->id));
    }

    // TAMBAHKAN INI: Data yang akan muncul di Lonceng
    public function toArray($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'message' => 'Pesanan baru #' . $this->order->id . ' dari ' . $this->order->user->name,
            'link' => route('admin.orders.show', $this->order->id)
        ];
    }
}
