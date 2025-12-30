<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfflineSale;
use Illuminate\Http\Request;
use PDF; // Pastikan package PDF sudah terinstall

class OfflineSaleController extends Controller
{
    // 1. Tampilkan Daftar Penjualan Offline
    public function index()
    {
        $sales = OfflineSale::latest('transaction_date')->paginate(10);

        // Hitung total bulan ini untuk ringkasan di atas tabel
        $totalMonth = OfflineSale::whereMonth('transaction_date', date('m'))
                        ->whereYear('transaction_date', date('Y'))
                        ->sum('total_price');

        return view('admin.offline-sales.index', compact('sales', 'totalMonth'));
    }

    // 2. Simpan Data Baru
    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
        ]);

        OfflineSale::create([
            'item_name' => $request->item_name,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'total_price' => $request->quantity * $request->price,
            'transaction_date' => $request->transaction_date,
            'notes' => $request->notes,
        ]);

        return redirect()->back()->with('success', 'Penjualan offline berhasil dicatat! 💰');
    }

    // 3. Hapus Data
    public function destroy($id)
    {
        OfflineSale::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }

    // 4. Cetak PDF
    public function cetakPdf()
    {
        // Ambil data dari tabel OfflineSale
        $data = OfflineSale::orderBy('transaction_date', 'desc')->get();

        // Hitung Total Pendapatan
        $totalPendapatan = $data->sum('total_price');

        // Load View PDF
        $pdf = PDF::loadView('pdf.laporan_offline', compact('data', 'totalPendapatan'));

        // Tampilkan PDF
        return $pdf->stream('Laporan-Offline.pdf');
    }
}
