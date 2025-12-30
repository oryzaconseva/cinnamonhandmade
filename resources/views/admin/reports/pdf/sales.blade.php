@extends('admin.layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="container-fluid px-0">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Laporan Penjualan</h2>
            <p class="text-muted mb-0">Ringkasan kinerja penjualan bersih (Lunas) bulan ini.</p>
        </div>
        <a href="{{ route('admin.reports.sales.pdf') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
            <i class="fas fa-file-pdf me-2"></i>Cetak PDF Bulan Ini
        </a>
    </div>

    {{-- Ringkasan Kartu --}}
    <div class="row mb-4">
        {{-- Total Pendapatan --}}
        <div class="col-md-6">
            <div class="card text-white border-0 shadow-sm" style="background: linear-gradient(135deg, #A07855 0%, #6e5036 100%); border-radius: 15px;">
                <div class="card-body p-4">
                    <h6 class="text-white-50 text-uppercase fw-bold ls-1">Total Pendapatan Bersih</h6>
                    <h1 class="fw-bold mb-0 display-5">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h1>
                </div>
            </div>
        </div>
        {{-- Total Pesanan --}}
        <div class="col-md-6">
            <div class="card bg-white border-0 shadow-sm" style="border-radius: 15px;">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted text-uppercase fw-bold ls-1">Transaksi Berhasil</h6>
                        <h1 class="fw-bold mb-0 text-dark display-5">{{ $totalOrders ?? 0 }}</h1>
                    </div>
                    <div class="bg-light p-3 rounded-circle text-primary">
                        <i class="fas fa-receipt fa-2x" style="color: var(--primary-brown);"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Rincian --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="fw-bold mb-0">Rincian Transaksi (Paid/Sent/Completed)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">ID Pesanan</th>
                            <th>Nama Pelanggan</th>
                            <th>Total Belanja</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td class="ps-4 fw-bold">{{ $order->id }}</td>
                                <td>
                                    <span class="fw-bold">{{ $order->user->name ?? 'Guest' }}</span>
                                </td>
                                <td class="fw-bold text-success">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    @if($order->status == 'completed')
                                        <span class="badge bg-success rounded-pill px-3">Selesai</span>
                                    @elseif($order->status == 'processing')
                                        <span class="badge bg-info text-dark rounded-pill px-3">Diproses</span>
                                    @elseif($order->status == 'shipped')
                                        <span class="badge bg-primary rounded-pill px-3">Dikirim</span>
                                    @else
                                        <span class="badge bg-secondary rounded-pill px-3">{{ ucfirst($order->status) }}</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $order->created_at->format('d M Y, H:i') }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                                        Detail <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i>
                                    <p class="mb-0">Belum ada data penjualan yang lunas bulan ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
