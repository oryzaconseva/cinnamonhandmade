@extends('admin.layouts.app')

@section('title', 'Daftar Pesanan Masuk')

@section('content')
<div class="container-fluid px-0">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Daftar Pesanan Masuk</h2>
            <p class="text-muted mb-0">Kelola pesanan baru</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="background-color: #d1e7dd; color: #0f5132;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th width="280px">Status</th>
                            <th>Tanggal</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $order->id }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $order->user->name ?? 'Guest' }}</div>
                                @if($order->payment_proof)
                                    <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="text-decoration-none small text-primary">
                                        <i class="fas fa-image me-1"></i>Cek Bukti
                                    </a>
                                @else
                                    <small class="text-muted" style="font-size: 0.8rem;">Belum bayar</small>
                                @endif
                            </td>
                            <td class="fw-bold text-success">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>
                            <td>
                                {{-- 🔥 PERBAIKAN: Hapus 'cancelled' dari sini agar tombol edit hilang jika sudah batal --}}
                                @if(in_array($order->status, ['pending', 'paid', 'processing']))
                                    <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <div class="input-group input-group-sm">
                                            <select name="status" class="form-select border-warning" style="font-size: 0.85rem;">
                                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses (Siap Kirim)</option>
                                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                                            </select>
                                            <button class="btn btn-warning text-dark" type="submit" title="Simpan Status">
                                                <i class="fas fa-save"></i>
                                            </button>
                                        </div>
                                    </form>
                                    @if($order->status == 'processing')
                                        <small class="text-muted fst-italic" style="font-size: 0.7rem;">*Lanjut input resi di menu Pengiriman</small>
                                    @endif
                                @else
                                    {{-- Kalau Cancelled, Shipped, atau Completed, masuk ke sini (Cuma Badge) --}}
                                    @php
                                        $badgeColor = match($order->status) {
                                            'shipped' => 'bg-primary',
                                            'completed' => 'bg-success',
                                            'cancelled' => 'bg-danger', // Merah untuk Batal
                                            default => 'bg-secondary'
                                        };

                                        $statusLabel = match($order->status) {
                                            'shipped' => 'Dikirim',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan',
                                            default => ucfirst($order->status)
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeColor }} rounded-pill px-3 py-2">
                                        {{ $statusLabel }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted small">
                                {{ $order->created_at->format('d M, H:i') }}
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-secondary btn-sm text-white shadow-sm rounded-pill px-3">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada pesanan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">{{ $orders->links() }}</div>
    </div>
</div>
@endsection
