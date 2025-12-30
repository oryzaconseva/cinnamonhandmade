@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-0">
    <div class="mb-4">
        <h2 class="fw-bold text-dark mb-1">Halo, Admin Owner! 👋</h2>
        <p class="text-muted">Inilah ringkasan aktivitas toko Cinnamon Handmade hari ini.</p>
    </div>

    {{-- KARTU RINGKASAN --}}
    <div class="row g-4 mb-4">
        {{-- Pendapatan --}}
        <div class="col-md-3">
            <div class="card text-white border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #A07855 0%, #8a6648 100%); border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="opacity-75 small text-uppercase fw-bold">Pendapatan (Bln Ini)</span>
                        <i class="fas fa-coins fa-lg opacity-50"></i>
                    </div>
                    <h3 class="fw-bold mb-0">Rp {{ number_format($income ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        {{-- Pesanan Baru --}}
        <div class="col-md-3">
            <div class="card text-white border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%); border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="opacity-75 small text-uppercase fw-bold">Pesanan Baru</span>
                        <i class="fas fa-shopping-bag fa-lg opacity-50"></i>
                    </div>
                    <h3 class="fw-bold mb-0">{{ $newOrdersCount ?? 0 }} <span class="fs-6 fw-normal">Pesanan</span></h3>
                </div>
            </div>
        </div>

        {{-- Perlu Dikirim --}}
        <div class="col-md-3">
            <div class="card text-white border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="opacity-75 small text-uppercase fw-bold">Perlu Dikirim</span>
                        <i class="fas fa-truck fa-lg opacity-50"></i>
                    </div>
                    <h3 class="fw-bold mb-0">{{ $shippingCount ?? 0 }} <span class="fs-6 fw-normal">Paket</span></h3>
                </div>
            </div>
        </div>

        {{-- Total User --}}
        <div class="col-md-3">
            <div class="card text-white border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="opacity-75 small text-uppercase fw-bold">Pelanggan</span>
                        <i class="fas fa-users fa-lg opacity-50"></i>
                    </div>
                    <h3 class="fw-bold mb-0">{{ $usersCount ?? 0 }} <span class="fs-6 fw-normal">Orang</span></h3>
                </div>
            </div>
        </div>
    </div>

    {{-- TOMBOL AKSES CEPAT --}}
    <h5 class="fw-bold text-dark mb-3">Akses Cepat</h5>
    <div class="row g-3">
        <div class="col-md-4">
            <a href="{{ route('admin.orders.index') }}" class="card border-0 shadow-sm p-3 text-decoration-none text-dark hover-zoom">
                <div class="d-flex align-items-center">
                    <div class="bg-light rounded-circle p-3 me-3 text-primary">
                        <i class="fas fa-receipt fa-lg" style="color: var(--primary-brown);"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Kelola Pesanan</h6>
                        <small class="text-muted">Cek pesanan yang baru masuk</small>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.offline-sales.index') }}" class="card border-0 shadow-sm p-3 text-decoration-none text-dark hover-zoom">
                <div class="d-flex align-items-center">
                    <div class="bg-light rounded-circle p-3 me-3 text-success">
                        <i class="fas fa-cash-register fa-lg text-success"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Kasir Toko</h6>
                        <small class="text-muted">Input penjualan offline</small>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.products.create') }}" class="card border-0 shadow-sm p-3 text-decoration-none text-dark hover-zoom">
                <div class="d-flex align-items-center">
                    <div class="bg-light rounded-circle p-3 me-3">
                        <i class="fas fa-plus fa-lg text-danger"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">Tambah Produk</h6>
                        <small class="text-muted">Upload produk baru ke katalog</small>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<style>
    .hover-zoom { transition: transform 0.2s; }
    .hover-zoom:hover { transform: translateY(-3px); }
</style>
@endsection
