<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\CustomOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductBuilderController extends Controller
{
    /**
     * Menampilkan halaman product builder interaktif.
     */
    public function index()
    {
        // 1. Ambil Bahan Kerangka (Langkah 2)
        $bahanKerangka = RawMaterial::where('material_type', 'Kerangka')
                                    ->where('stock', '>', 0)
                                    ->get();

        // 2. Ambil Batu Alam (Langkah 3)
        $batuAlam = RawMaterial::where('material_type', 'Batu')
                               ->where('stock', '>', 0)
                               ->get();

        // 3. Ambil Opsi Tambahan (Langkah 4)
        try {
            $customOptions = CustomOption::all();
        } catch (\Exception $e) {
            $customOptions = collect([]);
        }

        return view('product_builder.index', compact('bahanKerangka', 'batuAlam', 'customOptions'));
    }

    /**
     * Menambahkan produk custom ke keranjang belanja.
     */
    public function addToCart(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'kerangka_id' => 'required|exists:raw_materials,id',
            'batu_id'     => 'required|exists:raw_materials,id',
            'addon_details.*' => 'nullable|string|max:100'
        ], [
            'kerangka_id.required' => 'Anda harus memilih bahan kerangka.',
            'batu_id.required'     => 'Anda harus memilih batu alam.',
        ]);

        // 2. Logika Produk Induk (Template)
        $customProductTemplate = Product::where('name', 'Produk Custom Rakitan')->first();

        if (!$customProductTemplate) {
            $cat = \App\Models\Category::first();

            $customProductTemplate = Product::create([
                'name' => 'Produk Custom Rakitan',
                'type' => 'single',
                'description' => 'Produk sistem untuk pesanan custom',
                'price' => 0,
                'stock' => 99999,
                'is_visible' => 0,
                'category_id' => $cat ? $cat->id : null
            ]);
        }

        // 3. Hitung Harga & Buat Deskripsi
        $totalPrice = 0;
        $description = "Custom Order:\n";

        // Tambah Harga Kerangka
        $kerangka = RawMaterial::find($request->kerangka_id);
        $totalPrice += $kerangka->price;
        $description .= "- Kerangka: " . $kerangka->name . "\n";

        // Tambah Harga Batu
        $batu = RawMaterial::find($request->batu_id);
        $totalPrice += $batu->price;
        $description .= "- Batu Alam: " . $batu->name . "\n";

        // Tambah Harga Opsi (Jika ada)
        if ($request->has('custom_options')) {
            $description .= "\nTambahan:\n";
            foreach ($request->custom_options as $optionId) {
                $option = CustomOption::find($optionId);
                if ($option) {
                    $totalPrice += $option->price;
                    $detailText = $request->input("addon_details.{$optionId}");

                    if ($detailText) {
                        $description .= "- " . $option->name . ": \"" . e($detailText) . "\"\n";
                    } else {
                        $description .= "- " . $option->name . "\n";
                    }
                }
            }
        }

        // Bersihkan spasi kosong di awal/akhir deskripsi
        $finalDescription = trim($description);

        // =========================================================
        // 4. MASUKKAN KE KERANJANG (LOGIKA ANTI-DUPLICATE ERROR)
        // =========================================================

        // Cek apakah user ini SUDAH punya produk ini dengan DESKRIPSI YANG SAMA?
        $existingCartItem = Cart::where('user_id', Auth::id())
                                ->where('product_id', $customProductTemplate->id)
                                ->where('description', $finalDescription) // Cek kesamaan racikan
                                ->first();

        if ($existingCartItem) {
            // SKENARIO A: Racikannya SAMA PERSIS dengan yang sudah ada di keranjang.
            // Solusi: Jangan buat baru, tapi tambahkan quantity-nya saja.
            $existingCartItem->increment('quantity');
        } else {
            // SKENARIO B: Racikannya BEDA (atau belum ada sama sekali).
            // Solusi: Buat baris baru.
            // Note: Ini akan berhasil jika kamu sudah menghapus "Unique Index" di database.
            Cart::create([
                'user_id'     => Auth::id(),
                'product_id'  => $customProductTemplate->id,
                'quantity'    => 1,
                'price'       => $totalPrice,
                'description' => $finalDescription,
                'image'       => $batu->image
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk custom berhasil masuk keranjang!');
    }
}
