@extends('admin.layouts.app')

@section('title', 'Ulasan Pelanggan')

@section('content')
<div class="container-fluid px-0">
    {{-- Header --}}
    <div class="mb-4">
        <h2 class="fw-bold text-dark mb-1">Ulasan & Rating ⭐</h2>
        <p class="text-muted mb-0">Kelola ulasan pelanggan (Tampilkan atau Sembunyikan dari publik).</p>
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
                            <th class="ps-4">Produk</th>
                            <th>Pelanggan</th>
                            <th>Rating</th>
                            <th width="30%">Komentar</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                        <tr class="{{ $review->is_visible ? '' : 'bg-light text-muted' }}">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    @if($review->product && $review->product->image)
                                        <img src="{{ asset('storage/' . $review->product->image) }}" class="rounded me-2 shadow-sm" width="40" height="40" style="object-fit: cover;">
                                    @else
                                        <div class="bg-white rounded d-flex align-items-center justify-content-center border me-2" style="width: 40px; height: 40px;">
                                            <i class="fas fa-box text-muted"></i>
                                        </div>
                                    @endif
                                    <span class="fw-bold small {{ $review->is_visible ? 'text-dark' : 'text-muted' }}">
                                        {{ $review->product->name ?? 'Produk Dihapus' }}
                                    </span>
                                </div>
                            </td>
                            <td>{{ $review->user->name ?? 'User Dihapus' }}</td>
                            <td>
                                <div class="small text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star text-secondary opacity-25"></i>
                                        @endif
                                    @endfor
                                </div>
                            </td>
                            <td>
                                <small class="fst-italic">"{{ Str::limit($review->comment, 60) }}"</small>
                            </td>
                            <td>
                                @if($review->is_visible)
                                    <span class="badge bg-success rounded-pill px-2">
                                        <i class="fas fa-eye me-1"></i> Tampil
                                    </span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-2">
                                        <i class="fas fa-eye-slash me-1"></i> Sembunyi
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                {{-- TOMBOL TOGGLE VISIBILITY --}}
                                <form action="{{ route('admin.reviews.toggleVisibility', $review->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $review->is_visible ? 'btn-outline-secondary' : 'btn-success' }} me-1"
                                            title="{{ $review->is_visible ? 'Sembunyikan Ulasan' : 'Tampilkan Ulasan' }}">
                                        @if($review->is_visible)
                                            <i class="fas fa-eye-slash"></i>
                                        @else
                                            <i class="fas fa-eye"></i>
                                        @endif
                                    </button>
                                </form>

                                {{-- TOMBOL HAPUS --}}
                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus ulasan ini permanen?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Hapus Permanen">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="far fa-comment-dots fa-3x mb-3 opacity-25"></i>
                                <p class="mb-0">Belum ada ulasan masuk.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3">{{ $reviews->links() }}</div>
    </div>
</div>
@endsection
