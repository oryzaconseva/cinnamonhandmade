@extends('admin.layouts.app')

@section('title', 'Kelola Tag')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Kelola Tag</h2>
            <p class="text-muted mb-0">Label tambahan untuk pencarian produk yang lebih mudah.</p>
        </div>
        <a href="{{ route('admin.tags.create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="fas fa-plus me-2"></i>Tambah Tag
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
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
                            <th>Nama Tag</th>
                            <th>Kelompok (Type)</th> <th>Dibuat Tanggal</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tags as $tag)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $loop->iteration }}</td>

                            {{-- Kolom Nama Tag --}}
                            <td>
                                <span class="badge bg-secondary fs-6 fw-normal px-3 py-2">
                                    <i class="fas fa-hashtag me-1 opacity-50"></i>{{ $tag->name }}
                                </span>
                            </td>

                            {{-- Kolom Type (PENGGANTI SLUG) --}}
                            <td>
                                @if($tag->type == 'Energi')
                                    <span class="badge bg-warning text-dark border border-warning bg-opacity-25 px-3">
                                        <i class="fas fa-bolt me-1"></i> Energi
                                    </span>
                                @elseif($tag->type == 'Gaya')
                                    <span class="badge bg-info text-dark border border-info bg-opacity-25 px-3">
                                        <i class="fas fa-tshirt me-1"></i> Gaya
                                    </span>
                                @elseif($tag->type == 'Batu')
                                    <span class="badge bg-success text-dark border border-success bg-opacity-25 px-3">
                                        <i class="fas fa-gem me-1"></i> Batu
                                    </span>
                                @else
                                    <span class="badge bg-light text-dark border px-3">
                                        {{ $tag->type ?? '-' }}
                                    </span>
                                @endif
                            </td>

                            <td>{{ $tag->created_at->format('d M Y') }}</td>

                            <td class="text-end pe-4">
                                <a href="{{ route('admin.tags.edit', $tag->id) }}" class="btn btn-sm btn-light text-primary me-1"><i class="fas fa-edit"></i></a>
                                <form action="{{ route('admin.tags.destroy', $tag->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tag ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Belum ada tag dibuat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">{{ $tags->links() }}</div>
    </div>
</div>
@endsection
