<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\RawMaterialController as AdminRawMaterialController;
use App\Http\Controllers\Admin\CustomOptionController as AdminCustomOptionController;
use App\Http\Controllers\ProductBuilderController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\OfflineSaleController; // Saya tambahkan import ini biar rapi

/*
|--------------------------------------------------------------------------
| Rute Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/custom-product', [ProductBuilderController::class, 'index'])->name('builder.index');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::get('/galeri-cerita', [GalleryController::class, 'index'])->name('gallery.index');

/*
|--------------------------------------------------------------------------
| Rute Tamu
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);

    Route::get('lupa-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('lupa-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Rute Terotentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('keranjang')->name('cart.')->group(function () {
        Route::post('/tambah', [CartController::class, 'add'])->name('add');
        Route::post('/update/{id}', [CartController::class, 'update'])->name('update');
        Route::post('/hapus/{id}', [CartController::class, 'remove'])->name('remove');
    });

    Route::post('/custom-product/add-to-cart', [ProductBuilderController::class, 'addToCart'])->name('builder.addToCart');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan/{order}/bayar', [OrderController::class, 'pay'])->name('orders.pay');
    Route::get('/pesanan-saya', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/pesanan/{order}/terima', [OrderController::class, 'receive'])->name('orders.receive');
    Route::get('/review/create/{product}/{order}', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/review/store', [ReviewController::class, 'store'])->name('reviews.store');
});

/*
|--------------------------------------------------------------------------
| Rute Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // === BAGIAN YANG DIPERBAIKI ===

    // 1. Route Cetak PDF (Ditaruh SEBELUM resource biar aman)
    // Perhatikan: namanya cukup 'offline-sales.pdf', nanti otomatis jadi 'admin.offline-sales.pdf'
    Route::get('offline-sales/cetak-pdf', [OfflineSaleController::class, 'cetakPdf'])->name('offline-sales.pdf');

    // 2. Resource Route Offline Sales
    Route::resource('offline-sales', OfflineSaleController::class);

    // ==============================

    Route::resource('products', AdminProductController::class);

    Route::get('orders/shipping', [AdminOrderController::class, 'shippingIndex'])->name('orders.shipping');
    Route::patch('orders/{order}/resi', [AdminOrderController::class, 'updateResi'])->name('orders.update_resi');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update_status');
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);

    Route::resource('categories', AdminCategoryController::class);
    Route::resource('raw-materials', AdminRawMaterialController::class);
    Route::resource('custom-options', AdminCustomOptionController::class);
    Route::resource('tags', AdminTagController::class)->except(['show']);
    Route::resource('users', UserController::class)->only(['index', 'destroy']);

    // Reports
    Route::get('reports', [ReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/raw-materials/pdf', [ReportController::class, 'rawMaterialsPdf'])->name('reports.raw-materials.pdf');
    Route::get('reports/sales/pdf', [ReportController::class, 'salesPdf'])->name('reports.sales.pdf');
    Route::get('reports/raw-materials', [ReportController::class, 'rawMaterialsReport'])->name('reports.raw-materials');
    Route::get('reports/financial', [ReportController::class, 'financialReport'])->name('reports.financial');
    Route::get('reports/financial/pdf', [ReportController::class, 'financialPdf'])->name('reports.financial.pdf');

    Route::resource('reviews', AdminReviewController::class)->only(['index', 'destroy']);
    Route::post('reviews/{review}/toggle-visibility', [AdminReviewController::class, 'toggleVisibility'])->name('reviews.toggleVisibility');
});

// Route Redirect Dashboard
Route::get('/dashboard', function () {
    if (!auth()->check()) { return redirect()->route('login'); }
    if (auth()->user()->role === 'admin' || auth()->user()->is_admin) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('orders.index');
})->name('dashboard');

// Route Test
Route::get('/test-notif', function () {
    $user = auth()->user();
    $dummyOrder = (object) [
        'id' => 999,
        'user' => (object) ['name' => 'Tes User'],
        'total_amount' => 50000
    ];
    $user->notify(new \App\Notifications\NewOrderNotification($dummyOrder));
    return "Notifikasi Terkirim!";
})->middleware('auth');

Route::get('/cek-admin', function () {
    $admins = \App\Models\User::where('email', 'admin@cinnamon.com')
                  ->orWhere('role', 'admin')
                  ->get();
    return [
        'JUMLAH_ADMIN' => $admins->count(),
        'DAFTAR_ADMIN' => $admins->pluck('email', 'role'),
        'SAYA_LOGIN_SEBAGAI' => auth()->user()->email
    ];
});
