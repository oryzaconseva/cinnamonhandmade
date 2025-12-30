@extends('admin.layouts.app')

@section('title', 'Input Resi Pengiriman')

@section('content')
<div class="container-fluid px-0">
    {{-- Header --}}
    <div class="mb-4">
        <h2 class="fw-bold text-dark mb-1">Pengiriman Paket 🚚</h2>
        <p class="text-muted">Kelola pengiriman dan input nomor resi untuk pelanggan.</p>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="background-color: #d1e7dd; color: #0f5132;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Tabel Pengiriman --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Pelanggan</th>
                            <th>Ekspedisi</th>
                            <th width="35%">Input No. Resi</th>
                            <th>Status Saat Ini</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td class="ps-4 fw-bold">{{ $order->id }}</td>

                                <td>
                                    {{-- PERBAIKAN: Gunakan user->name --}}
                                    <div class="fw-bold">{{ $order->user->name ?? 'Guest' }}</div>
                                    <small class="text-muted">{{ $order->created_at->format('d M Y') }}</small>
                                </td>

                                <td>
                                    {{-- Cek jika kolom shipping_courier ada, jika tidak pakai hardcode sementara --}}
                                    <span class="badge bg-secondary">{{ strtoupper($order->shipping_courier ?? 'JNE/JNT') }}</span>
                                </td>

                                <td class="pe-3">
                                    {{-- FORM INPUT RESI YANG RAPI --}}
                                    <form action="{{ route('admin.orders.update_resi', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-barcode text-muted"></i></span>
                                            <input type="text"
                                                   name="tracking_number"
                                                   class="form-control border-start-0 ps-0"
                                                   placeholder="Input Resi..."
                                                   value="{{ $order->tracking_number }}"
                                                   required>
                                            <button class="btn btn-primary" type="submit" title="Simpan Resi">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </div>
                                    </form>
                                </td>

                                <td>
                                    @if($order->status == 'processing')
                                        <span class="badge bg-warning text-dark">Perlu Dikirim</span>
                                    @elseif($order->status == 'shipped')
                                        <span class="badge bg-primary">Sedang Dikirim</span>
                                    @else
                                        <span class="badge bg-light text-dark border">{{ ucfirst($order->status) }}</span>
                                    @endif
                                </td>

                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-truck-loading fa-3x mb-3 opacity-25"></i>
                                    <p class="mb-0">Tidak ada pesanan yang perlu dikirim saat ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        {{-- Pagination --}}
        <div class="card-footer bg-white border-0 py-3">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
