@extends('admin.layouts.app')

@section('title', 'Tambah Produk Baru')

@section('content')
<div class="container-fluid px-0" style="max-width: 800px;">

    {{-- Header dengan Tombol Kembali Cantik --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.products.index') }}" class="btn btn-light rounded-circle shadow-sm border me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; color: var(--primary-brown);">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="fw-bold text-dark mb-0">Tambah Produk</h2>
            <p class="text-muted mb-0 small">Masukkan data produk baru ke katalog.</p>
        </div>
    </div>

    {{-- 🔥 ALERT ERROR (PENTING: Agar ketahuan kalau gagal simpan) 🔥 --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <h6 class="fw-bold mb-1"><i class="fas fa-exclamation-circle me-2"></i>Gagal Menyimpan</h6>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- 🔥 WAJIB ADA: Input Hidden 'type' agar validasi controller lolos 🔥 --}}
                <input type="hidden" name="type" value="single">

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form-control-lg" placeholder="Contoh: Gelang Kayu Aesthetic" value="{{ old('name') }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="" selected disabled>-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @if($categories->isEmpty())
                            <small class="text-danger d-block mt-1">⚠️ Belum ada kategori. <a href="{{ route('admin.categories.index') }}">Buat dulu di sini</a>.</small>
                        @endif
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Stok Awal <span class="text-danger">*</span></label>
                        <input type="number" name="stock" class="form-control" placeholder="0" value="{{ old('stock', 0) }}" min="0" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Harga Jual <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold text-dark">Rp</span>
                            <input type="number" name="price" class="form-control" placeholder="0" value="{{ old('price') }}" min="0" required>
                        </div>
                    </div>

                    {{-- 🔥 WAJIB ADA: Dropdown Status (Visible) agar validasi lolos 🔥 --}}
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Status Publikasi</label>
                        <select name="is_visible" class="form-select" required>
                            <option value="1" selected>Tampilkan Langsung</option>
                            <option value="0">Simpan sebagai Draft (Sembunyikan)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Deskripsi <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Deskripsi produk..." required>{{ old('description') }}</textarea>
                </div>

                <div class="mb-4 p-3 bg-light rounded border border-dashed">
                    <label class="form-label fw-bold small text-uppercase text-muted d-block">Foto Produk</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <div class="form-text small mt-1">Format: JPG, PNG, WEBP. Maksimal ukuran: 2MB.</div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary py-3 fw-bold rounded-pill shadow-sm">
                        <i class="fas fa-save me-2"></i>Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
