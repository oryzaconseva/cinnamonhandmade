<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log; // Penting untuk mencatat error notifikasi
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Cart;
use App\Models\User;
use App\Notifications\NewOrderNotification;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong untuk checkout!');
        }
        return view('checkout.index', compact('cartItems'));
    }

    public function process(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_address' => 'required|string',
            'customer_phone' => 'required|string|max:20',
            'payment_method' => 'required|string',
            'shipping_method' => 'required|string|in:J&T Express,SiCepat,Anteraja,JNE',
        ]);

        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();

        if ($cartItems->isEmpty()) {
             return redirect()->route('home')->with('error', 'Keranjang kosong.');
        }

        $totalAmount = $cartItems->sum(fn($item) => $item->price * $item->quantity);

        // 2. Cek Stok Produk
        foreach ($cartItems as $item) {
            if ($item->product_id && $item->product) {
                if ($item->product->stock < $item->quantity) {
                    return redirect()->route('cart.index')->with('error', 'Stok produk "' . $item->product->name . '" tidak mencukupi. Sisa stok: ' . $item->product->stock);
                }
            }
        }

        // 3. Mulai Transaksi Database
        DB::beginTransaction();
        try {
            // Buat Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $request->customer_name,
                'customer_address' => $request->customer_address,
                'customer_phone' => $request->customer_phone,
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'payment_method' => $request->payment_method,
                'shipping_method' => $request->shipping_method,
            ]);

            // Pindahkan Item Keranjang ke Order Items
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'description' => $item->description,
                ]);

                // Kurangi Stok
                if ($item->product_id) {
                    $item->product->decrement('stock', $item->quantity);
                }
            }

            // Hapus Keranjang
            Cart::where('user_id', Auth::id())->delete();

            // Commit Transaksi (Simpan Permanen)
            DB::commit();

            // ======================================================
            // 🔥 LOGIKA NOTIFIKASI KE ADMIN (AMAN DARI ERROR) 🔥
            // ======================================================
            // Kita taruh di dalam try-catch terpisah, jadi kalau gagal kirim email,
            // orderan TETAP BERHASIL tersimpan.
            try {
                // Cari admin (bisa lewat email khusus atau role)
                $admins = User::where('email', 'admin@cinnamon.com')
                              ->orWhere('role', 'admin')
                              ->get();

                if ($admins->isNotEmpty()) {
                    Notification::send($admins, new NewOrderNotification($order));
                } else {
                    Log::warning('Checkout: Tidak ada admin ditemukan untuk dikirim notifikasi.');
                }

            } catch (\Exception $notifError) {
                // Catat error ke log biar programmer tau, tapi user tetap happy
                Log::error('Checkout Warning: Gagal kirim notifikasi email. Order #' . $order->id . '. Error: ' . $notifError->getMessage());
            }
            // ======================================================

            return redirect()->route('orders.show', $order)->with('success', 'Pesanan berhasil dibuat!');

        } catch (\Exception $e) {
            // Jika error saat simpan ke database (bukan error email), baru kita rollback
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())->withInput();
        }
    }
}
