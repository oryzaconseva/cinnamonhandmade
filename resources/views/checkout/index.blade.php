@extends('layouts.app')

@section('title', 'Checkout')

@push('styles')
<style>
    /* --- 1. Style Dasar Halaman Checkout --- */
    .checkout-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 40px;
        align-items: start;
    }

    /* --- 2. Memperbaiki Input & Dropdown (Biar Seragam Besar) --- */
    .form-control, .form-select {
        padding: 12px 15px; /* Padding biar input terlihat 'gemuk' enak dilihat */
        border: 1px solid #ced4da;
        border-radius: 8px;
        font-size: 1rem;
        width: 100%; /* MEMAKSA LEBAR 100% */
        box-shadow: none;
        transition: border-color 0.2s;
    }

    .form-control:focus, .form-select:focus {
        border-color: #8d6e63; /* Warna fokus coklat */
        box-shadow: 0 0 0 0.2rem rgba(141, 110, 99, 0.25);
    }

    /* Khusus label biar rapi */
    .form-label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #495057;
    }

    /* --- 3. Style Ringkasan Pesanan (Kanan) --- */
    .order-summary {
        background-color: #fff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        position: sticky;
        top: 20px;
        border: 1px solid #f0f0f0;
    }
    .order-summary h3 {
        margin-top: 0;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
        font-size: 1.3rem;
        color: #333;
    }
    .summary-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 0.95rem;
        color: #555;
    }
    .summary-total {
        margin-top: 20px;
        padding-top: 15px;
        border-top: 1px solid #eee;
        font-size: 1.2rem;
        font-weight: 700;
        color: #8d6e63;
    }

    /* --- 4. Style Kartu Pembayaran --- */
    .payment-options .card {
        padding: 20px;
        border: 2px solid #eee;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-bottom: 10px;
        background-color: #fff;
    }
    .payment-options .card:hover {
        border-color: #8d6e63;
        background-color: #fffbf5;
    }
    .payment-options input[type="radio"] {
        display: none;
    }
    .payment-options input[type="radio"]:checked + .card {
        border-color: #8d6e63;
        background-color: #fcf4e8;
        box-shadow: 0 4px 10px rgba(141, 110, 99, 0.15);
    }

    /* --- 5. STYLE BARU: Info Box COD (Tema Cinnamon) --- */
    .info-box-cod {
        background-color: #fffbf0; /* Cream lembut */
        border: 1px solid #eaddcf;
        border-left: 5px solid #8d6e63; /* Coklat Cinnamon */
        border-radius: 8px;
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-top: 30px;
        margin-bottom: 25px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        transition: transform 0.2s;
    }
    .info-box-cod .icon-area {
        background-color: #8d6e63;
        color: white;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .info-box-cod .text-area h6 {
        color: #5d4037; /* Coklat tua */
        font-weight: 700;
        margin-bottom: 5px;
        font-size: 1rem;
    }
    .info-box-cod .text-area p {
        color: #6d6d6d;
        font-size: 0.9rem;
        line-height: 1.5;
        margin: 0;
    }
    .highlight-text {
        color: #d32f2f; /* Merah bata untuk penekanan */
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="container mb-5">
    <h1 class="fw-bold text-dark mt-4">Checkout</h1>
    <p class="text-muted">Silakan lengkapi detail pengiriman dan pilih metode pembayaran Anda.</p>
    <hr style="border: none; border-top: 1px solid #eee; margin: 20px 0 40px 0;">

    {{-- Error Handling --}}
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops! Ada beberapa masalah:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="checkout-grid">
            {{-- === KOLOM KIRI: FORM === --}}
            <div class="shipping-form">

                {{-- Bagian 1: Alamat --}}
                <h4 class="fw-bold mb-3 text-dark">1. Alamat Pengiriman</h4>
                <div class="form-group mb-3">
                    <label for="customer_name" class="form-label">Nama Penerima</label>
                    <input type="text" id="customer_name" name="customer_name" class="form-control" value="{{ old('customer_name', Auth::user()->name) }}" required>
                </div>
                <div class="form-group mb-3">
                    <label for="customer_address" class="form-label">Alamat Lengkap</label>
                    <textarea id="customer_address" name="customer_address" class="form-control" rows="4" placeholder="Jalan, No Rumah, Kecamatan, Kota, Kode Pos..." required>{{ old('customer_address') }}</textarea>
                </div>
                <div class="form-group mb-3">
                    <label for="customer_phone" class="form-label">Nomor Telepon</label>
                    <input type="text" id="customer_phone" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" placeholder="08xxxxxxxx" required>
                </div>

                {{-- Bagian 2: Jasa Pengiriman (SUDAH DIPERBAIKI UKURANNYA) --}}
                <h4 class="fw-bold mb-3 mt-5 text-dark">2. Jasa Pengiriman</h4>
                <div class="form-group mb-3">
                    <label for="shipping_method" class="form-label">Pilih Ekspedisi</label>
                    {{-- class="form-select" dan style width:100% menjamin dropdown ini lebar --}}
                    <select name="shipping_method" id="shipping_method" class="form-select" style="width: 100%; height: 50px; cursor: pointer;" required>
                        <option value="" disabled selected>-- Pilih Ekspedisi --</option>
                        <option value="J&T Express" @if(old('shipping_method') == 'J&T Express') selected @endif>J&T Express</option>
                        <option value="SiCepat" @if(old('shipping_method') == 'SiCepat') selected @endif>SiCepat</option>
                        <option value="Anteraja" @if(old('shipping_method') == 'Anteraja') selected @endif>Anteraja</option>
                        <option value="JNE" @if(old('shipping_method') == 'JNE') selected @endif>JNE</option>
                    </select>
                </div>

                {{-- Bagian 3: Pembayaran --}}
                <h4 class="fw-bold mb-3 mt-5 text-dark">3. Metode Pembayaran</h4>
                <div class="payment-options">
                    @php
                        $total = $cartItems->sum(fn($item) => $item->price * $item->quantity);
                    @endphp

                    @if($total <= 500000)
                    <label style="display: block;">
                        <input type="radio" name="payment_method" value="qris" checked>
                        <div class="card">
                            <div class="d-flex align-items-center gap-3">
                                <i class="fas fa-qrcode text-dark fs-3"></i>
                                <div>
                                    <strong style="font-size: 1.1rem;">QRIS</strong>
                                    <p style="font-size: 0.85rem; margin: 0; color: #666;">Pembayaran instan (GoPay, OVO, Dana). Untuk < Rp 500rb.</p>
                                </div>
                            </div>
                        </div>
                    </label>
                    @endif

                    @if($total > 500000)
                    <label style="display: block;">
                        <input type="radio" name="payment_method" value="transfer" checked>
                        <div class="card">
                            <div class="d-flex align-items-center gap-3">
                                <i class="fas fa-university text-dark fs-3"></i>
                                <div>
                                    <strong style="font-size: 1.1rem;">Transfer Bank</strong>
                                    <p style="font-size: 0.85rem; margin: 0; color: #666;">Transfer manual Bank Nagari. Untuk > Rp 500rb.</p>
                                </div>
                            </div>
                        </div>
                    </label>
                    @endif
                </div>

                {{-- INFO BOX (TEMA CINNAMON BARU) --}}
                <div class="info-box-cod">
                    <div class="icon-area">
                        <i class="fas fa-truck-fast"></i>
                    </div>
                    <div class="text-area">
                        <h6>Info Pengiriman (Ongkir COD)</h6>
                        <p>
                            Total yang Anda bayar sekarang hanya <strong>HARGA PRODUK</strong>.
                            Biaya Ongkos Kirim ditanggung pembeli dan <span class="highlight-text">dibayar tunai ke kurir</span> saat paket sampai.
                        </p>
                    </div>
                </div>

                <button type="submit" class="btn shadow-sm" style="width: 100%; padding: 15px; font-size: 1.1rem; border-radius: 8px; font-weight: bold; background-color: #8d6e63; color: white; border: none; transition: 0.3s;">
                    <i class="fas fa-lock me-2"></i> Buat Pesanan & Bayar Produk
                </button>
            </div>

            {{-- === KOLOM KANAN: RINGKASAN === --}}
            <div class="order-summary">
                <h3>Ringkasan Pesanan</h3>
                @foreach($cartItems as $item)
                    <div class="summary-item">
                        <span>{{ \Illuminate\Support\Str::limit($item->description, 25) }} (x{{ $item->quantity }})</span>
                        <strong>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
                <div class="summary-item summary-total">
                    <span>Total Produk</span>
                    <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
