@extends('admin.layouts.app')

@section('title', 'Laporan Stok Bahan Baku')

@section('content')
<div class="container-fluid px-0">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Laporan Stok Bahan Baku</h2>
            <p class="text-muted mb-0">Pantau ketersediaan bahan produksi Cinnamon Handmade.</p>
        </div>
        <a href="{{ route('admin.reports.raw-materials.pdf') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
            <i class="fas fa-file-pdf me-2"></i>Cetak Laporan PDF
        </a>
    </div>

    {{-- LOGIKA HITUNG RINGKASAN (Biar Admin Gak Pusing) --}}
    @php
        $totalAsset = $rawMaterials->sum(function($item) {
            return $item->price * $item->stock;
        });

        $lowStockCount = $rawMaterials->where('stock', '<=', 5)->count();
    @endphp

    {{-- KARTU RINGKASAN --}}
    <div class="row mb-4">
        {{-- Total Nilai Aset --}}
        <div class="col-md-6">
            <div class="card text-white border-0 shadow-sm" style="background: linear-gradient(135deg, #A07855 0%, #8a6648 100%); border-radius: 15px;">
                <div class="card-body p-4">
                    <h6 class="text-white-50 text-uppercase fw-bold ls-1">Total Nilai Aset (Gudang)</h6>
                    <h2 class="fw-bold mb-0">Rp {{ number_format($totalAsset, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>

        {{-- Barang Menipis --}}
        <div class="col-md-6">
            <div class="card text-white border-0 shadow-sm" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); border-radius: 15px;">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase fw-bold ls-1">Stok Menipis (< 5)</h6>
                        <h2 class="fw-bold mb-0">{{ $lowStockCount }} <span class="fs-6 fw-normal">Item</span></h2>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL DATA --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Bahan</th>
                            <th>Kategori/Tipe</th>
                            <th>Harga Satuan</th>
                            <th>Sisa Stok</th>
                            <th>Nilai Aset</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rawMaterials as $material)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    {{-- Cek Gambar --}}
                                    @if($material->image)
                                        <img src="{{ asset('storage/' . $material->image) }}" class="rounded shadow-sm me-3" width="40" height="40" style="object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-box"></i>
                                        </div>
                                    @endif

                                    <div>
                                        <span class="fw-bold text-dark">{{ $material->name }}</span>
                                        <br><small class="text-muted">{{ $material->unit ?? 'pcs' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $material->type }}</span>
                            </td>
                            <td>Rp {{ number_format($material->price, 0, ',', '.') }}</td>
                            <td>
                                <span class="fw-bold fs-6">{{ $material->stock }}</span>
                            </td>
                            <td class="text-secondary fw-bold">
                                Rp {{ number_format($material->price * $material->stock, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($material->stock <= 5)
                                    <span class="badge bg-danger rounded-pill px-3">
                                        <i class="fas fa-arrow-down me-1"></i> Menipis
                                    </span>
                                @else
                                    <span class="badge bg-success rounded-pill px-3">
                                        <i class="fas fa-check me-1"></i> Aman
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada data bahan baku.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination (Kalau ada) --}}
        @if(method_exists($rawMaterials, 'links'))
            <div class="card-footer bg-white border-0 py-3">{{ $rawMaterials->links() }}</div>
        @endif
    </div>
</div>
@endsection
