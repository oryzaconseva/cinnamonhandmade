<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User; // <--- PENTING: Untuk cari admin
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification; // <--- PENTING: Untuk kirim notif
use App\Notifications\OrderStatusUpdated; // <--- PENTING: Class Notifikasi

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
                        ->latest()
                        ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    // Menampilkan halaman detail pesanan & form upload
    public function show(Order $order)
    {
        // 1. Keamanan
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        // 2. Logika Normal: Hapus notifikasi (mark as read) saat dibuka
        // Kita balikin ini supaya notifikasi "Shipped" dll bisa hilang angka merahnya kalau udah dilihat
        $user = Auth::user();
        if ($user) {
            foreach ($user->unreadNotifications as $notification) {
                if (isset($notification->data['order_id']) && $notification->data['order_id'] == $order->id) {
                    $notification->markAsRead();
                }
            }
        }

        return view('orders.show', compact('order'));
    }

    // Memproses upload bukti pembayaran
    public function pay(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = $request->file('payment_proof')->store('proofs', 'public');

        $order->update([
            'payment_proof' => $imagePath,
        ]);

        return redirect()->back()->with('success', 'Terima kasih! Bukti pembayaran Anda telah diunggah dan akan segera kami verifikasi.');
    }

    // Memproses Konfirmasi Terima Barang
    public function receive(Order $order)
    {
        if ($order->user_id !== Auth::id()) { abort(403, 'Akses ditolak.'); }

        if ($order->status === 'shipped') {

            $order->update(['status' => 'completed']);

            // 1. KIRIM NOTIF KE ADMIN (Laporan)
            try {
                $admins = User::where('email', 'admin@cinnamon.com')->orWhere('role', 'admin')->get();
                if ($admins->isNotEmpty()) {
                    Notification::send($admins, new OrderStatusUpdated($order, 'completed_by_customer'));
                }
            } catch (\Exception $e) {}

            // 2. 🔥 KIRIM NOTIF BALIK KE CUSTOMER (Ajak Review) 🔥
            try {
                // Kirim ke diri sendiri (Customer yang sedang login)
                // Pakai status 'completed' biar pesannya: "Barang sampai? Yuk kasih Bintang 5..."
                $order->user->notify(new OrderStatusUpdated($order, 'completed'));
            } catch (\Exception $e) {}

            return redirect()->back()->with('success', 'Terima kasih telah mengonfirmasi. Pesanan telah selesai. Jangan lupa beri ulasan ya! ⭐');
        }

        return redirect()->back()->with('error', 'Status pesanan tidak dapat diubah.');
    }
}
