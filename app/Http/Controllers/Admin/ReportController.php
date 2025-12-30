<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\RawMaterial;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    // === LAPORAN PENJUALAN (WEB) ===
    public function sales(Request $request)
    {
        // 🔥 PERBAIKAN: Hanya ambil yang SUDAH BAYAR (Processing ke atas)
        // Pending dan Cancelled TIDAK diambil
        $orders = Order::whereIn('status', ['processing', 'shipped', 'completed', 'completed_by_customer'])
                        ->latest()
                        ->get();

        $totalRevenue = $orders->sum('total_amount');
        $totalOrders = $orders->count();

        return view('admin.reports.sales', compact('orders', 'totalRevenue', 'totalOrders'));
    }

    // === LAPORAN PENJUALAN (PDF) ===
    public function salesPdf(Request $request)
    {
        $month = now()->month;
        $year = now()->year;

        // 🔥 PERBAIKAN: Filter Pending
        $orders = Order::whereMonth('created_at', $month)
                    ->whereYear('created_at', $year)
                    ->whereIn('status', ['processing', 'shipped', 'completed', 'completed_by_customer'])
                    ->get();

        $totalRevenue = $orders->sum('total_amount');
        $totalOrders = $orders->count();
        $period = now()->format('F Y');

        $pdf = Pdf::loadView('admin.reports.pdf.sales', compact('orders', 'totalRevenue', 'totalOrders', 'period'));

        return $pdf->download('laporan-penjualan-' . now()->format('Y-m') . '.pdf');
    }

    // === LAPORAN BAHAN BAKU (PDF) ===
    public function rawMaterialsPdf()
    {
        $rawMaterials = RawMaterial::orderBy('id', 'asc')->get();
        $date = now()->format('d F Y');

        $totalValue = $rawMaterials->sum(function($item) {
            return $item->stock * $item->price;
        });

        $lowStockThreshold = 20;
        $lowStockItemsCount = $rawMaterials->where('stock', '<', $lowStockThreshold)->count();
        $totalTypes = $rawMaterials->count();

        $pdf = Pdf::loadView('admin.reports.pdf.raw-materials', [
            'rawMaterials' => $rawMaterials,
            'date' => $date,
            'totalValue' => $totalValue,
            'lowStockItemsCount' => $lowStockItemsCount,
            'totalTypes' => $totalTypes,
        ]);

        return $pdf->download('laporan-bahan-baku-' . now()->format('Y-m-d') . '.pdf');
    }

    // === LAPORAN BAHAN BAKU (WEB) ===
    public function rawMaterialsReport()
    {
        $rawMaterials = RawMaterial::all();

        $totalValue = $rawMaterials->sum(function($item) {
            return $item->stock * $item->price;
        });

        $lowStockThreshold = 5;
        $lowStockItems = $rawMaterials->where('stock', '<=', $lowStockThreshold);
        $totalTypes = $rawMaterials->count();

        return view('admin.reports.raw-materials', compact(
            'rawMaterials',
            'totalValue',
            'lowStockItems',
            'totalTypes',
            'lowStockThreshold'
        ));
    }

    // === LAPORAN KEUANGAN (WEB) ===
    public function financialReport(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        // 🔥 PERBAIKAN: Samakan filternya (Processing, Shipped, Completed)
        $onlineIncome = Order::whereMonth('created_at', $month)
                             ->whereYear('created_at', $year)
                             ->whereIn('status', ['processing', 'shipped', 'completed', 'completed_by_customer'])
                             ->sum('total_amount');

        $offlineIncome = \App\Models\OfflineSale::whereMonth('transaction_date', $month)
                                                ->whereYear('transaction_date', $year)
                                                ->sum('total_price');

        $materialExpense = RawMaterial::whereMonth('created_at', $month)
                                      ->whereYear('created_at', $year)
                                      ->get()
                                      ->sum(function($item) {
                                          return $item->price * $item->stock;
                                      });

        $totalRevenue = $onlineIncome + $offlineIncome;
        $netProfit = $totalRevenue - $materialExpense;

        return view('admin.reports.financial', compact(
            'month', 'year', 'onlineIncome', 'offlineIncome', 'materialExpense', 'totalRevenue', 'netProfit'
        ));
    }

    // === LAPORAN KEUANGAN (PDF) ===
    public function financialPdf(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));
        $dateLabel = date('F Y', mktime(0, 0, 0, $month, 1, $year));

        // 🔥 PERBAIKAN: Samakan filternya
        $onlineIncome = Order::whereMonth('created_at', $month)
                            ->whereYear('created_at', $year)
                            ->whereIn('status', ['processing', 'shipped', 'completed', 'completed_by_customer'])
                            ->sum('total_amount');

        $offlineIncome = \App\Models\OfflineSale::whereMonth('transaction_date', $month)
                                                ->whereYear('transaction_date', $year)
                                                ->sum('total_price');

        $materialExpense = RawMaterial::whereMonth('created_at', $month)
                                      ->whereYear('created_at', $year)
                                      ->get()
                                      ->sum(function($item) { return $item->price * $item->stock; });

        $totalRevenue = $onlineIncome + $offlineIncome;
        $netProfit = $totalRevenue - $materialExpense;

        $pdf = Pdf::loadView('admin.reports.pdf.financial', compact(
            'month', 'year', 'dateLabel', 'onlineIncome', 'offlineIncome', 'materialExpense', 'totalRevenue', 'netProfit'
        ));

        return $pdf->download('laporan-keuangan-'.$month.'-'.$year.'.pdf');
    }
}
