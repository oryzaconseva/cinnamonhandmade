@extends('admin.layouts.app')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Laporan Keuangan & Laba Rugi</h2>
            <p class="text-muted mb-0">Rekapitulasi pemasukan dan pengeluaran Cinnamon Handmade.</p>
        </div>

        {{-- Filter Bulan & Cetak PDF --}}
        <form action="{{ route('admin.reports.financial') }}" method="GET" class="d-flex gap-2">
            <select name="month" class="form-select rounded-pill shadow-sm" style="width: 150px;">
                @for($m=1; $m<=12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endfor
            </select>
            <select name="year" class="form-select rounded-pill shadow-sm" style="width: 100px;">
                <option value="2024" {{ $year == 2024 ? 'selected' : '' }}>2024</option>
                <option value="2025" {{ $year == 2025 ? 'selected' : '' }}>2025</option>
            </select>
            <button type="submit" class="btn btn-primary rounded-pill px-3"><i class="fas fa-filter"></i></button>

            <a href="{{ route('admin.reports.financial.pdf', ['month' => $month, 'year' => $year]) }}" class="btn btn-danger rounded-pill px-4 shadow-sm ms-2">
                <i class="fas fa-file-pdf me-2"></i>Cetak PDF
            </a>
        </form>
    </div>

    {{-- KARTU UTAMA: LABA BERSIH --}}
    <div class="card border-0 shadow-sm mb-4 text-white"
         style="background: {{ $netProfit >= 0 ? 'linear-gradient(135deg, #11998e 0%, #38ef7d 100%)' : 'linear-gradient(135deg, #cb2d3e 0%, #ef473a 100%)' }}; border-radius: 15px;">
        <div class="card-body p-5 text-center">
            <h5 class="text-uppercase fw-bold opacity-75 ls-2 mb-2">LABA BERSIH (NET PROFIT)</h5>
            <h1 class="display-3 fw-bold mb-0">Rp {{ number_format($netProfit, 0, ',', '.') }}</h1>
            <p class="mt-2 mb-0 opacity-75">{{ $netProfit >= 0 ? 'Keuntungan bulan ini' : 'Kerugian bulan ini' }}</p>
        </div>
    </div>

    <div class="row g-4">
        {{-- Pemasukan --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold mb-0 text-success"><i class="fas fa-arrow-down me-2"></i>Pemasukan (Income)</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                        <div>
                            <span class="text-muted small fw-bold text-uppercase">Penjualan Online</span>
                            <h4 class="fw-bold mb-0 text-dark">Rp {{ number_format($onlineIncome, 0, ',', '.') }}</h4>
                        </div>
                        <i class="fas fa-globe fa-2x text-muted opacity-25"></i>
                    </div>
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <div>
                            <span class="text-muted small fw-bold text-uppercase">Penjualan Offline (Toko)</span>
                            <h4 class="fw-bold mb-0 text-dark">Rp {{ number_format($offlineIncome, 0, ',', '.') }}</h4>
                        </div>
                        <i class="fas fa-store fa-2x text-muted opacity-25"></i>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-muted">Total Pendapatan</h5>
                        <h4 class="fw-bold text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pengeluaran --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-0">
                    <h5 class="fw-bold mb-0 text-danger"><i class="fas fa-arrow-up me-2"></i>Pengeluaran (Expense)</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                        <div>
                            <span class="text-muted small fw-bold text-uppercase">Belanja Bahan Baku (Stok Baru)</span>
                            <h4 class="fw-bold mb-0 text-dark">Rp {{ number_format($materialExpense, 0, ',', '.') }}</h4>
                        </div>
                        <i class="fas fa-cubes fa-2x text-muted opacity-25"></i>
                    </div>

                    <div class="alert alert-warning border-0 small">
                        <i class="fas fa-info-circle me-1"></i>
                        Pengeluaran dihitung dari total bahan baku yang <strong>diinput/ditambahkan</strong> ke sistem pada bulan ini.
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-muted">Total Pengeluaran</h5>
                        <h4 class="fw-bold text-danger">Rp {{ number_format($materialExpense, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
