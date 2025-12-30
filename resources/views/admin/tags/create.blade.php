@extends('admin.layouts.app')

@section('title', 'Tambah Tag Baru')

@section('content')
<div class="container-fluid px-0">

    {{-- Tombol Kembali --}}
    <div class="mb-4">
        <a href="{{ route('admin.tags.index') }}" class="btn btn-light shadow-sm rounded-pill px-4 text-muted">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-5">

                    <h3 class="fw-bold text-dark mb-4">Tambah Tag</h3>

                    <form action="{{ route('admin.tags.store') }}" method="POST">
                        @csrf

                        {{-- Input Nama Tag --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase">Nama Tag</label>
                            <input type="text" name="name" class="form-control py-3 px-4" placeholder="Contoh: Penyembuhan" required>
                            <div class="form-text">Nama label yang akan muncul di filter.</div>
                        </div>

                        {{-- Input Tipe / Kategori (INI YANG BARU) --}}
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted text-uppercase">Kelompok (Type)</label>
                            <select name="type" class="form-select py-3 px-4" required>
                                <option value="" disabled selected>-- Pilih Kelompok --</option>
                                <option value="Energi">Energi</option>
                                <option value="Gaya">Gaya</option>
                                <option value="Batu">Batu</option>
                            </select>
                            <div class="form-text">Pilih di mana filter ini akan muncul.</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold mt-2">
                            <i class="fas fa-save me-2"></i> Simpan Tag
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
