<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\User;
use App\Models\RawMaterial;
use App\Models\OfflineSale;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

        // 1. HITUNG PENDAPATAN (Income)
        // a. Online (Hanya yang Processing, Shipped, Completed)
        $onlineIncome = Order::whereMonth('created_at', $now->month)
                             ->whereYear('created_at', $now->year)
                             // 🔥 PERBAIKAN: Masukkan 'processing' (Sudah Bayar), Hapus 'paid' (jika tidak dipakai), Hapus 'pending'
                             ->whereIn('status', ['processing', 'shipped', 'completed', 'completed_by_customer'])
                             ->sum('total_amount');

        // b. Offline
        $offlineIncome = OfflineSale::whereMonth('transaction_date', $now->month)
                                    ->whereYear('transaction_date', $now->year)
                                    ->sum('total_price');

        $income = $onlineIncome + $offlineIncome;

        // 2. HITUNG STATUS LAINNYA
        $newOrdersCount = Order::where('status', 'pending')->count();

        // Shipping Count (Perlu Dikirim) = Status Processing
        $shippingCount = Order::where('status', 'processing')->count();

        $usersCount = User::where('role', '!=', 'admin')->count();

        // 3. DATA TAMBAHAN (Untuk Tabel)
        $lowStockMaterials = RawMaterial::where('stock', '<=', 10)->get();
        $recentCustomers = User::where('role', 'customer')
                               ->withCount('orders')
                               ->latest()
                               ->take(5)
                               ->get();

        return view('admin.dashboard.index', compact(
            'income',
            'newOrdersCount',
            'shippingCount',
            'usersCount',
            'lowStockMaterials',
            'recentCustomers'
        ));
    }
}
