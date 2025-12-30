<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Tag;
use App\Models\Category; // <-- Tambahkan ini untuk sidebar kategori
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan halaman katalog produk untuk customer.
     */
    public function index(Request $request)
    {
        // 1. Query dasar: Produk visible & tipe single/bundle
        $query = Product::where('is_visible', true)
                        ->whereIn('type', ['single', 'bundle']);

        // 2. Filter Kategori (Jika user klik menu Kategori)
        if ($request->has('category')) {
            $slug = $request->category; // Asumsi inputnya nama/slug kategori
            $query->whereHas('category', function($q) use ($slug) {
                $q->where('name', $slug);
            });
        }

        // 3. 🔥 LOGIKA BARU: FILTER TAG OTOMATIS (Implicit Tagging) 🔥
        // Daripada cari relasi database, kita cari kata kuncinya di Nama/Deskripsi Produk
        if ($request->has('tags')) {
            $tagIds = $request->tags; // Array ID tag yang dicentang user

            // Ambil Nama Tag aslinya (Misal: "Aesthetic", "Amethyst", "Gelang")
            $tagNames = Tag::whereIn('id', $tagIds)->pluck('name');

            if ($tagNames->isNotEmpty()) {
                $query->where(function ($q) use ($tagNames) {
                    foreach ($tagNames as $name) {
                        // A. Cari produk yang NAMANYA mengandung kata Tag tersebut
                        $q->orWhere('name', 'LIKE', '%' . $name . '%')

                          // B. Atau DESKRIPSINYA mengandung kata Tag tersebut
                          ->orWhere('description', 'LIKE', '%' . $name . '%')

                          // C. Atau KATEGORINYA mengandung kata Tag tersebut
                          // (Berguna kalau kamu iseng bikin tag "Gelang" padahal itu kategori)
                          ->orWhereHas('category', function($cat) use ($name) {
                              $cat->where('name', 'LIKE', '%' . $name . '%');
                          });
                    }
                });
            }
        }

        // 4. Urutkan & Paginate
        $products = $query->latest()->paginate(12)->withQueryString();

        // 5. Data untuk Sidebar Filter
        $tags = Tag::all()->groupBy('type'); // Tag dikelompokkan (Gaya, Energi, dll)
        $categories = Category::all();       // List Kategori

        return view('products.index', compact('products', 'tags', 'categories'));
    }

    /**
     * Menampilkan halaman detail untuk satu produk.
     */
    public function show(Product $product)
    {
        if (!$product->is_visible) {
            abort(404);
        }

        // Memuat relasi review dan user yang membuat review
        $product->load('reviews.user');

        // Jika produk yang dibuka adalah tipe 'bundle', muat juga relasi isi produknya
        if ($product->type === 'bundle') {
            $product->load('bundledProducts');
        }

        // Opsional: Rekomendasi Produk Serupa (Berdasarkan Kategori yang sama)
        $relatedProducts = Product::where('category_id', $product->category_id)
                                  ->where('id', '!=', $product->id)
                                  ->where('is_visible', true)
                                  ->limit(4)
                                  ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
