@extends('admin.layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container-fluid px-0" style="max-width: 800px;">

    {{-- Header Cantik --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.products.index') }}" class="btn btn-light rounded-circle shadow-sm border me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; color: var(--primary-brown);">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="fw-bold text-dark mb-0">Edit Produk</h2>
            <p class="text-muted mb-0 small">Perbarui informasi produk <strong>{{ $product->name }}</strong>.</p>
        </div>
    </div>

    {{-- 🔥 ALERT ERROR (PENTING: Agar tau kalau update gagal) 🔥 --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- 🔥 WAJIB ADA: Input Hidden Type (Agar lolos validasi controller) 🔥 --}}
                <input type="hidden" name="type" value="{{ $product->type }}">

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Nama Produk</label>
                    <input type="text" name="name" class="form-control form-control-lg" value="{{ old('name', $product->name) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            <option value="" disabled>Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Input Stok --}}
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Stok</label>
                        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Harga</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-bold text-dark">Rp</span>
                            <input type="number" name="price" class="form-control" value="{{ old('price', $product->price) }}" min="0" required>
                        </div>
                    </div>

                    {{-- 🔥 WAJIB ADA: Status Publikasi (Agar lolos validasi is_visible) 🔥 --}}
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-bold small text-uppercase text-muted">Status Publikasi</label>
                        <select name="is_visible" class="form-select" required>
                            <option value="1" {{ $product->is_visible ? 'selected' : '' }}>Tampilkan (Visible)</option>
                            <option value="0" {{ !$product->is_visible ? 'selected' : '' }}>Sembunyikan (Hidden)</option>
                        </select>
                    </div>
                </div>

                {{-- 🔥 WAJIB ADA: Input Tags (Agar tags tidak terhapus otomatis) 🔥 --}}
                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Tags (Label)</label>
                    <select name="tags[]" class="form-select" multiple style="height: 100px;">
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" {{ $product->tags->contains($tag->id) ? 'selected' : '' }}>
                                {{ $tag->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text small text-muted">Tahan tombol <strong>Ctrl</strong> (Windows) atau <strong>Cmd</strong> (Mac) untuk memilih lebih dari satu tag.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="mb-4 p-3 bg-light rounded border border-dashed d-flex align-items-center">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="rounded shadow-sm me-3" width="70" height="70" style="object-fit: cover;">
                    @endif
                    <div class="flex-grow-1">
                        <label class="form-label fw-bold small text-uppercase text-muted mb-1">Ganti Foto (Opsional)</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary py-3 fw-bold rounded-pill shadow-sm">
                        <i class="fas fa-save me-2"></i>Update Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
