<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusUpdated extends Notification
{
    use Queueable;

    public $order;
    public $status;

    public function __construct($order, $status)
    {
        $this->order = $order;
        $this->status = $status;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    // === 1. BAGIAN EMAIL (Bercerita) ===
    public function toMail($notifiable)
    {
        // Teks Notifikasi sesuai Status
        $content = match($this->status) {
            'processing' => [
                'subject' => 'Hore! Pembayaran Diterima 💸',
                'line1'   => 'Pembayaranmu sudah kami terima. Pesanan #' . $this->order->id . ' sedang kami siapkan secepat kilat! ⚡',
                'line2'   => 'Mohon ditunggu ya, kami akan kabari lagi kalau barang sudah jalan.'
            ],
            'shipped' => [
                'subject' => 'Paket Sedang OTW! 🚚',
                'line1'   => 'Yeay! Pesanan #' . $this->order->id . ' sudah diserahkan ke kurir.',
                'line2'   => 'Nomor Resi: ' . ($this->order->tracking_number ?? 'Cek di aplikasi')
            ],
            'completed' => [
                'subject' => 'Terima Kasih Sudah Belanja! ⭐',
                'line1'   => 'Senang banget dengarnya! Pesanan #' . $this->order->id . ' sudah sampai.',
                'line2'   => 'Jangan lupa kasih Bintang 5 dan ulasan ya kak! Dukunganmu sangat berarti buat Cinnamon Handmade. ❤️'
            ],
            'cancelled' => [
                'subject' => 'Status Pesanan Dibatalkan ❌',
                'line1'   => 'Mohon maaf, pesanan #' . $this->order->id . ' harus dibatalkan.',
                'line2'   => 'Silakan hubungi admin jika ada pertanyaan.'
            ],
            default => [
                'subject' => 'Update Status Pesanan',
                'line1'   => 'Status pesanan #' . $this->order->id . ' diperbarui.',
                'line2'   => ''
            ]
        };

        return (new MailMessage)
                    ->subject($content['subject'])
                    ->greeting('Halo ' . $this->order->user->name . ',')
                    ->line($content['line1'])
                    ->line($content['line2'])
                    ->action('Lihat Pesanan', route('orders.show', $this->order->id));
    }

    // === 2. BAGIAN LONCENG / WEB (Singkat & Padat) ===
    // GANTI function toArray yang lama dengan yang ini:
    public function toArray($notifiable)
    {
        // 1. Tentukan Pesan & Judul Default
        $title = 'Status Pesanan';
        $message = 'Status pesanan #' . $this->order->id . ' diperbarui.';
        $link = route('orders.show', $this->order->id); // Default link ke detail pesanan

        // 2. Cek Status untuk CUSTOMER (Review) & ADMIN
        switch ($this->status) {
            case 'completed':
                // 🔥 INI YANG KAMU CARI (Untuk Customer) 🔥
                $title = 'Barang Diterima?';
                $message = 'Hore! Pesanan #' . $this->order->id . ' selesai. Yuk beri ulasan Bintang 5! ⭐';
                break;

            case 'completed_by_customer':
                // Ini untuk Admin (Laporan)
                $title = 'Transaksi Selesai';
                $message = 'Customer telah menerima Pesanan #' . $this->order->id;
                // Khusus Admin, linknya beda
                $link = url('/admin/orders/' . $this->order->id);
                break;

            case 'shipped':
                $title = 'Pesanan Dikirim';
                $message = 'Paket #' . $this->order->id . ' sedang OTW! Cek resi di sini. 🚚';
                break;
        }

        // 3. Pastikan return ada 'title'-nya!
        return [
            'order_id' => $this->order->id,
            'title'    => $title,    // <--- WAJIB ADA BIAR MUNCUL
            'message'  => $message,
            'link'     => $link,
        ];
    }
}
