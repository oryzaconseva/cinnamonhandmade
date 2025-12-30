@extends('admin.layouts.app')

@section('title', 'Edit Bahan Baku')

@section('content')
<div class="container-fluid px-0" style="max-width: 800px;">

    {{-- Header --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.raw-materials.index') }}" class="btn btn-light rounded-circle shadow-sm border me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; color: var(--primary-brown);">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="fw-bold text-dark mb-0">Edit Bahan Baku</h2>
            <p class="text-muted mb-0 small">Update data stok <strong>{{ $rawMaterial->name }}</strong>.</p>
        </div>
    </div>

    {{-- Error Handling --}}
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
            <form action="{{ route('admin.raw-materials.update', $rawMaterial->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Nama Bahan <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form-control-lg" value="{{ old('name', $rawMaterial->name) }}" required>
                </div>

                <div class="row">
                    {{-- 🔥 PERBAIKAN 1: Tambahkan opsi Kerangka & Batu di form Edit 🔥 --}}
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Tipe/Kategori <span class="text-danger">*</span></label>
                        <select name="material_type" class="form-select" required>
                            <option value="Kerangka" {{ $rawMaterial->material_type == 'Kerangka' ? 'selected' : '' }}>Kerangka</option>
                            <option value="Batu" {{ $rawMaterial->material_type == 'Batu' ? 'selected' : '' }}>Batu Alam</option>
                        </select>
                        <div class="form-text small text-info"></div>
                    </div>

                    {{-- 🔥 PERBAIKAN 2: Tambahkan Input Jenis Aksesoris di form Edit 🔥 --}}
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Jenis<span class="text-danger">*</span></label>
                        <select name="accessory_type" class="form-select" required>
                            <option value="Gelang/Kalung" {{ $rawMaterial->accessory_type == 'Gelang/Kalung' ? 'selected' : '' }}>Gelang / Kalung</option>
                            <option value="Cincin" {{ $rawMaterial->accessory_type == 'Cincin' ? 'selected' : '' }}>Cincin</option>
                            <option value="Semua" {{ $rawMaterial->accessory_type == 'Semua' ? 'selected' : '' }}>Bisa Semua</option>
                        </select>
                        <div class="form-text small"></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Stok Saat Ini <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control" value="{{ old('stock', $rawMaterial->stock) }}" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Satuan <span class="text-danger">*</span></label>
                        <input type="text" name="unit" class="form-control" value="{{ old('unit', $rawMaterial->unit) }}" placeholder="Pcs, Meter, Gram" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Harga Beli / Modal <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light fw-bold text-dark">Rp</span>
                        <input type="number" name="price" class="form-control" value="{{ old('price', $rawMaterial->price) }}" required>
                    </div>
                </div>

                <div class="mb-4 p-3 bg-light rounded border border-dashed d-flex align-items-center">
                    @if($rawMaterial->image)
                        <img src="{{ asset('storage/' . $rawMaterial->image) }}" class="rounded shadow-sm me-3" width="70" height="70" style="object-fit: cover;">
                    @else
                        <div class="bg-secondary rounded me-3 d-flex align-items-center justify-content-center text-white small" style="width: 70px; height: 70px;">No Img</div>
                    @endif
                    <div class="flex-grow-1">
                        <label class="form-label fw-bold small text-uppercase text-muted mb-1">Ganti Foto (Opsional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <div class="form-text small mt-1">Biarkan kosong jika tidak ingin mengubah foto.</div>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary py-3 fw-bold rounded-pill shadow-sm">
                        <i class="fas fa-save me-2"></i>Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
