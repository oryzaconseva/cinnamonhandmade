@extends('admin.layouts.app')

@section('title', 'Tambah Bahan Baku')

@section('content')
<div class="container-fluid px-0" style="max-width: 800px;">

    {{-- Header --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.raw-materials.index') }}" class="btn btn-light rounded-circle shadow-sm border me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; color: var(--primary-brown);">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="fw-bold text-dark mb-0">Tambah Bahan Baku</h2>
            <p class="text-muted mb-0 small">Input stok material baru ke gudang.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('admin.raw-materials.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Nama Bahan <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form-control-lg" placeholder="Contoh: Tali Kulit Premium" value="{{ old('name') }}" required>
                </div>

                <div class="row">
                    {{-- 🔥 PERBAIKAN 1: Menambah Opsi KERANGKA & BATU 🔥 --}}
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Tipe/Kategori <span class="text-danger">*</span></label>
                        <select name="material_type" class="form-select" id="typeSelect" required>
                            <option value="" disabled selected>-- Pilih Tipe --</option>
                            <option value="Kerangka">Kerangka</option>
                            <option value="Batu">Batu Alam</option>
                        </select>
                        <div class="form-text small text-info"></div>
                    </div>

                    {{-- 🔥 PERBAIKAN 2: Menambah Input JENIS AKSESORIS (Penting buat Filter) 🔥 --}}
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Jenis <span class="text-danger">*</span></label>
                        <select name="accessory_type" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Peruntukan --</option>
                            <option value="Gelang">Gelang</option>
                            <option value="Kalung">Kalung</option>
                            <option value="Cincin">Cincin</option>
                            <option value="Semua">Bisa Semua</option>
                        </select>
                        <div class="form-text small"></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Stok Awal</label>
                        <input type="number" name="stock" class="form-control" placeholder="0" value="{{ old('stock') }}" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Satuan</label>
                        <input type="text" name="unit" class="form-control" placeholder="Pcs, Meter, Gram" value="{{ old('unit', 'Pcs') }}" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Harga Beli / Modal (Satuan)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light fw-bold text-dark">Rp</span>
                        <input type="number" name="price" class="form-control" placeholder="0" value="{{ old('price') }}" required>
                    </div>
                    <div class="form-text small">Harga ini akan dijumlahkan saat customer merakit produk.</div>
                </div>

                <div class="mb-4 p-3 bg-light rounded border border-dashed">
                    <label class="form-label fw-bold small text-uppercase text-muted d-block">Foto Bahan (Wajib)</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                    <div class="form-text small mt-1">Foto penting agar customer bisa melihat bahan di halaman Custom.</div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary py-3 fw-bold rounded-pill shadow-sm">
                        <i class="fas fa-save me-2"></i>Simpan Bahan Baku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
