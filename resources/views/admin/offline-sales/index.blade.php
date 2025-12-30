@extends('admin.layouts.app')

@section('title', 'Penjualan Offline')

@section('content')
<div class="container-fluid px-0">

    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Penjualan Offline</h2>
            <p class="text-muted mb-0">Catat transaksi langsung dari toko fisik.</p>
        </div>

        <div class="d-flex">
            <a href="{{ route('admin.offline-sales.pdf') }}" target="_blank" class="btn btn-danger me-2">
                <i class="fas fa-file-pdf"></i> Cetak Laporan PDF
            </a>

            <button type="button" class="btn btn-primary px-4 py-2 shadow-sm rounded-3" data-bs-toggle="modal" data-bs-target="#addSaleModal">
                <i class="fas fa-plus-circle me-2"></i>Catat Transaksi
            </button>
        </div>
    </div>

    {{-- Ringkasan Pendapatan (Card Modern) --}}
    <div class="row mb-4">
        <div class="col-md-5">
            <div class="card text-white shadow-sm border-0"
                 style="background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%); border-radius: 15px;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 text-white-50 fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 0.8rem;">Pendapatan Offline (Bulan Ini)</p>
                        <h2 class="fw-bold mb-0 display-6">Rp {{ number_format($totalMonth, 0, ',', '.') }}</h2>
                    </div>
                    <div style="background: rgba(255,255,255,0.2); padding: 15px; border-radius: 50%;">
                        <i class="fas fa-store fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="background-color: #d1e7dd; color: #0f5132;">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Tabel Data --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Tanggal</th>
                            <th>Barang</th>
                            <th>Qty</th>
                            <th>Harga Satuan</th>
                            <th>Total</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr>
                            <td class="ps-4 text-muted">
                                <i class="far fa-calendar-alt me-2 text-warning"></i>
                                {{ $sale->transaction_date->format('d M Y') }}
                            </td>
                            <td>
                                <span class="fw-bold text-dark">{{ $sale->item_name }}</span>
                                @if($sale->notes)
                                    <br><small class="text-muted fst-italic"><i class="fas fa-info-circle me-1"></i>{{ $sale->notes }}</small>
                                @endif
                            </td>
                            <td><span class="badge bg-secondary rounded-pill">{{ $sale->quantity }} pcs</span></td>
                            <td>Rp {{ number_format($sale->price, 0, ',', '.') }}</td>
                            <td class="text-success fw-bold">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</td>
                            <td class="text-end pe-4">
                                <form action="{{ route('admin.offline-sales.destroy', $sale->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data penjualan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light btn-sm text-danger hover-delete" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="mb-3 opacity-50" alt="Empty">
                                <p class="mb-0">Belum ada data penjualan offline.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($sales->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $sales->links() }}
            </div>
        @endif
    </div>
</div>

{{-- MODAL FORM INPUT (Desain Baru) --}}
<div class="modal fade" id="addSaleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden" style="border-radius: 15px;">

            {{-- Header Modal Cokelat --}}
            <div class="modal-header text-white" style="background-color: var(--primary-brown);">
                <h5 class="modal-title fw-bold"><i class="fas fa-cash-register me-2"></i>Catat Transaksi Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('admin.offline-sales.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4 bg-light">

                    {{-- Input Tanggal --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Tanggal Transaksi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="far fa-calendar-alt text-muted"></i></span>
                            <input type="date" name="transaction_date" class="form-control border-start-0 ps-0" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>

                    {{-- Input Nama Barang --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Nama Barang</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="fas fa-box-open text-muted"></i></span>
                            <input type="text" name="item_name" class="form-control border-start-0 ps-0" placeholder="Contoh: Gelang Kayu Cokelat" required>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Input Qty --}}
                        <div class="col-md-5 mb-3">
                            <label class="form-label fw-bold small text-muted text-uppercase">Jumlah</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-layer-group text-muted"></i></span>
                                <input type="number" name="quantity" class="form-control border-start-0 ps-0" value="1" min="1" required>
                            </div>
                        </div>

                        {{-- Input Harga --}}
                        <div class="col-md-7 mb-3">
                            <label class="form-label fw-bold small text-muted text-uppercase">Harga Satuan</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 fw-bold text-dark">Rp</span>
                                <input type="number" name="price" class="form-control border-start-0 ps-0" placeholder="0" min="0" required>
                            </div>
                        </div>
                    </div>

                    {{-- Input Catatan --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted text-uppercase">Catatan (Opsional)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Keterangan tambahan..."></textarea>
                    </div>
                </div>

                <div class="modal-footer bg-white border-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light text-muted" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
