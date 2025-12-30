@extends('admin.layouts.app')

@section('title', 'Kelola Opsi Kustom')

@section('content')
<div class="container-fluid px-0">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Opsi Kustomisasi</h2>
            <p class="text-muted mb-0">Kelola pilihan tambahan untuk produk custom.</p>
        </div>
        <a href="{{ route('admin.custom-options.create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-plus me-2"></i>Tambah Opsi
        </a>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="background-color: #d1e7dd; color: #0f5132;">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    {{-- Tabel Data --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4" width="10%">No</th>
                            <th>Nama Opsi</th>
                            <th>Harga Tambahan</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customOptions as $option)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $loop->iteration }}</td>
                            <td>
                                <span class="fw-bold text-dark fs-6">{{ $option->name }}</span>
                            </td>
                            <td class="text-success fw-bold">+ Rp {{ number_format($option->price, 0, ',', '.') }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.custom-options.edit', $option->id) }}" class="btn btn-sm btn-light text-primary me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.custom-options.destroy', $option->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus opsi ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Belum ada opsi kustom tersedia.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            @if(method_exists($customOptions, 'links')) {{ $customOptions->links() }} @endif
        </div>
    </div>
</div>
@endsection
