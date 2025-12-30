<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Notifications\OrderStatusUpdated; // <--- Import Ini

class OrderController extends Controller
{
    public function index()
    {
        if (request()->has('mark_read')) {
            $notif = auth()->user()->notifications()->find(request('mark_read'));
            if ($notif) { $notif->markAsRead(); }
        }

        $orders = Order::with('user')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $user = auth()->user();

        if($user) {
            // Loop semua notifikasi yang belum dibaca
            foreach ($user->unreadNotifications as $notification) {
                // Cek apakah notifikasi ini membahas Order yang sedang kita buka?
                if (isset($notification->data['order_id']) && $notification->data['order_id'] == $order->id) {
                    $notification->markAsRead(); // Tandai sudah dibaca!
                }
            }
        }
        $order->load(['user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    // === METHOD UPDATE STATUS (Disesuaikan) ===
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
            'tracking_number' => 'nullable|string|max:255',
        ]);

        $order->status = $request->status;

        if ($request->has('tracking_number')) {
            $order->tracking_number = $request->tracking_number;
        }

        $order->save();

        // ======================================================
        // 🔥 KIRIM NOTIFIKASI UPDATE KE CUSTOMER 🔥
        // ======================================================
        try {
            // Mengirim notif sesuai status baru
            $order->user->notify(new OrderStatusUpdated($order, $request->status));
        } catch (\Exception $e) {
            // Skip error email
        }
        // ======================================================

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui menjadi ' . ucfirst($request->status));
    }

    // === 1. MENAMPILKAN HALAMAN KHUSUS PENGIRIMAN ===
    public function shippingIndex()
    {
        $orders = Order::whereIn('status', ['processing', 'shipped'])
                        ->latest()
                        ->paginate(10);

        return view('admin.orders.shipping', compact('orders'));
    }

    // === 2. SIMPAN RESI & UBAH STATUS OTOMATIS ===
    public function updateResi(Request $request, Order $order)
    {
        $request->validate([
            'tracking_number' => 'required|string|max:50|unique:orders,tracking_number,' . $order->id,
        ]);

        $order->update([
            'tracking_number' => $request->tracking_number,
            'status' => 'shipped' // OTOMATIS JADI DIKIRIM
        ]);

        // ======================================================
        // 🔥 KIRIM NOTIFIKASI RESI KE CUSTOMER 🔥
        // ======================================================
        try {
            // Paksa status 'shipped' agar email menampilkan resi
            $order->user->notify(new OrderStatusUpdated($order, 'shipped'));
        } catch (\Exception $e) {
            // Skip error email
        }
        // ======================================================

        return redirect()->back()->with('success', 'Resi berhasil disimpan & Status berubah menjadi DIKIRIM!');
    }
}
