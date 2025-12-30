@extends('admin.layouts.app')

@section('title', 'Kelola Bahan Baku')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Kelola Bahan Baku</h2>
            <p class="text-muted mb-0">Tambah atau update stok bahan produksimu di sini.</p>
        </div>
        <a href="{{ route('admin.raw-materials.create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-plus me-2"></i>Tambah Bahan Baku
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="background-color: #d1e7dd; color: #0f5132;">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Gambar</th>
                            <th>Nama Bahan</th>
                            <th>Kategori</th>
                            <th>Harga Satuan</th>
                            <th>Stok</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rawMaterials as $material)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $loop->iteration }}</td>
                            <td>
                                @if($material->image)
                                    <img src="{{ asset('storage/' . $material->image) }}" class="rounded shadow-sm border" width="50" height="50" style="object-fit: cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border" style="width: 50px; height: 50px;">
                                        <i class="fas fa-box"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="fw-bold text-dark">{{ $material->name }}</span>
                                <br><small class="text-muted">{{ $material->unit ?? 'pcs' }}</small>
                            </td>
                            {{-- 🔥 PERBAIKAN DI SINI: Ganti 'type' jadi 'material_type' sesuai database 🔥 --}}
                            <td><span class="badge bg-light text-dark border">{{ $material->material_type }}</span></td>
                            <td>Rp {{ number_format($material->price, 0, ',', '.') }}</td>
                            <td>
                                @if($material->stock <= 5)
                                    <span class="text-danger fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> {{ $material->stock }}</span>
                                @else
                                    <span class="text-success fw-bold">{{ $material->stock }}</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.raw-materials.edit', $material->id) }}" class="btn btn-sm btn-light text-primary me-1"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.raw-materials.destroy', $material->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus bahan baku ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Belum ada bahan baku.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">
             @if(method_exists($rawMaterials, 'links')) {{ $rawMaterials->links() }} @endif
        </div>
    </div>
</div>
@endsection
