@extends('admin.layouts.app')

@section('title', 'Detail Pesanan #' . $order->id)

@section('content')
<div class="container-fluid px-0">
    {{-- Header & Tombol Kembali --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-light rounded-circle me-3 shadow-sm text-primary" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="fw-bold text-dark mb-0">Pesanan{{ $order->id }}</h2>
                <p class="text-muted mb-0">
                    <i class="far fa-calendar-alt me-1"></i> {{ $order->created_at->format('d F Y, H:i') }}
                </p>
            </div>
        </div>

        {{-- Badge Status Besar --}}
        @php
            $statusColor = match($order->status) {
                'pending' => 'bg-warning text-dark',
                'paid' => 'bg-info text-dark',
                'processing' => 'bg-primary',
                'shipped' => 'bg-primary',
                'completed' => 'bg-success',
                'cancelled' => 'bg-danger',
                default => 'bg-secondary'
            };
        @endphp
        <span class="badge {{ $statusColor }} fs-6 px-4 py-2 rounded-pill shadow-sm">
            {{ ucfirst($order->status) }}
        </span>
    </div>

    <div class="row">
        {{-- KOLOM KIRI: Daftar Barang --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0"><i class="fas fa-shopping-basket me-2 text-warning"></i>Rincian Barang</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th class="text-end pe-4">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" class="rounded me-3 border" width="50" height="50" style="object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center border me-3" style="width: 50px; height: 50px;"><i class="fas fa-box text-muted"></i></div>
                                            @endif
                                            <div>
                                                <span class="fw-bold text-dark">{{ $item->product->name ?? 'Produk Dihapus' }}</span>
                                                @if($item->custom_notes)
                                                    <br><small class="text-muted fst-italic"><i class="fas fa-sticky-note me-1"></i>{{ $item->custom_notes }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td>x{{ $item->quantity }}</td>
                                    <td class="text-end pe-4 fw-bold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold pt-3">Total Belanja</td>
                                    <td class="text-end pe-4 fw-bold text-success fs-5 pt-3">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- UPDATE STATUS --}}
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Update Status Pesanan</h5>
                    <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST" class="d-flex gap-2">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select w-auto">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending (Belum Bayar)</option>
                            <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>Sudah Dibayar</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Sedang Diproses</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Sedang Dikirim</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                        <button type="submit" class="btn btn-primary px-4">Update</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: Info Pelanggan --}}
        <div class="col-lg-4">
            {{-- Info Customer --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Info Pelanggan</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="small text-muted fw-bold text-uppercase">Nama</label>
                        <p class="fw-bold mb-0">{{ $order->user->name ?? 'Guest' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold text-uppercase">Email</label>
                        <p class="mb-0">{{ $order->user->email ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold text-uppercase">Alamat Pengiriman</label>
                        <p class="mb-0 p-2 bg-light rounded border">{{ $order->shipping_address ?? 'Alamat tidak ditemukan' }}</p>
                    </div>
                </div>
            </div>

            {{-- Bukti Pembayaran --}}
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">Bukti Pembayaran</h5>
                </div>
                <div class="card-body text-center">
                    @if($order->payment_proof)
                        <img src="{{ asset('storage/' . $order->payment_proof) }}" class="img-fluid rounded border mb-3 shadow-sm" style="max-height: 250px;">
                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-search-plus me-1"></i> Lihat Ukuran Penuh
                        </a>
                    @else
                        <div class="py-4 text-muted">
                            <i class="fas fa-receipt fa-3x mb-2 opacity-25"></i>
                            <p class="mb-0 small">Belum ada bukti pembayaran.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
