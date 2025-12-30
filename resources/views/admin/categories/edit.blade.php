@extends('admin.layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container-fluid px-0" style="max-width: 600px;">

    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-light rounded-circle shadow-sm border me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; color: var(--primary-brown);">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h2 class="fw-bold text-dark mb-0">Edit Kategori</h2>
            <p class="text-muted mb-0 small">Ubah nama kategori <strong>{{ $category->name }}</strong>.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted">Nama Kategori</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="fas fa-folder text-muted"></i></span>
                        <input type="text" name="name" class="form-control form-control-lg" value="{{ $category->name }}" required>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary py-3 fw-bold rounded-pill shadow-sm">
                        <i class="fas fa-save me-2"></i>Update Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
