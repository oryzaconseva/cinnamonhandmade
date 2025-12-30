<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // Import Model Product
use App\Models\Tag;     // Import Model Tag

class HomeController extends Controller
{
    public function index()
    {
        // 1. AMBIL PRODUK TERBARU
        // Kita ambil 8 produk terakhir yang statusnya visible (muncul)
        // Pakai take() dan get(), bukan paginate() agar tidak error link halaman di home
        $products = Product::where('is_visible', true)
                           ->latest()
                           ->take(8)
                           ->get();

        // 2. AMBIL KOLEKSI (BATU & ENERGI)
        // Menggunakan whereIn agar bisa mengambil dua tipe sekaligus: 'Batu' dan 'Energi'
        // Ini penting agar tag seperti 'Kuarsa Mawar' (Batu) dan 'Ketenangan' (Energi) muncul semua
        $stoneCollections = Tag::whereIn('type', ['Batu', 'Energi'])->get();

        // 3. KIRIM DATA KE VIEW
        // Pastikan nama file view kamu adalah 'home.blade.php' di folder resources/views
        return view('home', compact('products', 'stoneCollections'));
    }
}
