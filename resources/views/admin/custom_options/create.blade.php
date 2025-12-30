@extends('admin.layouts.app')

@section('title', 'Tambah Opsi Kustom')

@section('content')
<div class="container-fluid px-0" style="max-width: 600px;">

    {{-- Header Cantik --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.custom-options.index') }}" class="btn btn-light rounded-circle shadow-sm border me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; color: var(--primary-brown);">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="fw-bold text-dark mb-0">Tambah Opsi</h2>
            <p class="text-muted mb-0 small">Input pilihan variasi baru.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('admin.custom-options.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Input Hidden (Biar sistem gak error) --}}
                <input type="hidden" name="category" value="custom">

                {{-- Nama Opsi --}}
                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Nama Opsi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-puzzle-piece text-muted"></i></span>
                        <input type="text" name="name" class="form-control form-control-lg" placeholder="Contoh: Tali Hitam Polos" required>
                    </div>
                </div>

                {{-- Harga Tambahan --}}
                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Harga Tambahan</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light fw-bold text-dark">Rp</span>
                        <input type="number" name="price" class="form-control form-control-lg" placeholder="0" required>
                    </div>
                    <div class="form-text text-muted">*Masukkan 0 jika gratis.</div>
                </div>

                {{-- Tombol Simpan --}}
                <div class="d-grid mt-5">
                    <button type="submit" class="btn btn-primary py-3 fw-bold rounded-pill shadow-sm">
                        <i class="fas fa-save me-2"></i>Simpan Opsi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
