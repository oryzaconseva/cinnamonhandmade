<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Stok Bahan Baku</title>
    <style>
        body { font-family: sans-serif; color: #333; font-size: 12px; }

        /* === KOP LAPORAN === */
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; text-transform: uppercase; color: #A07855; font-weight: bold; }
        .header h2 { margin: 5px 0; font-size: 14px; font-weight: normal; color: #555; }
        .header p { margin: 0; font-size: 11px; color: #666; }

        /* Garis Pemisah */
        .divider { border-top: 3px solid #A07855; margin-top: 10px; margin-bottom: 25px; }

        /* === KOTAK RINGKASAN === */
        .summary-box {
            border: 1px solid #ddd;
            background-color: #f9f9f9;
            padding: 15px;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        .summary-title { font-weight: bold; font-size: 14px; margin-bottom: 10px; border-bottom: 1px solid #ccc; padding-bottom: 5px; }

        .summary-table { width: 100%; }
        .summary-table td { padding: 5px 0; }
        .summary-label { font-weight: normal; color: #555; }
        .summary-value { font-weight: bold; text-align: right; }

        .text-red { color: #d32f2f; }
        .text-green { color: #2e7d32; font-size: 14px; }

        /* === TABEL RINCIAN === */
        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .data-table th { background-color: #f0f0f0; padding: 10px; border-bottom: 2px solid #ddd; text-align: left; font-size: 11px; color: #444; }
        .data-table td { padding: 8px 10px; border-bottom: 1px solid #eee; }
        .data-table tr:nth-child(even) { background-color: #fafafa; }

        .footer { margin-top: 30px; text-align: right; font-size: 10px; color: #888; font-style: italic; }
    </style>
</head>
<body>

    {{-- KOP --}}
    <div class="header">
        <h1>Laporan Stok Bahan Baku</h1>
        <h2>Cinnamon Handmade</h2>
        {{-- Menggunakan variabel $date dari controller lama --}}
        <p>Dicetak pada tanggal: {{ $date }}</p>
    </div>
    <div class="divider"></div>

    {{-- KOTAK RINGKASAN (Variabel sudah diperbaiki) --}}
    <div class="summary-box">
        <div class="summary-title">Ringkasan Aset Gudang</div>
        <table class="summary-table">
            <tr>
                <td class="summary-label">Jumlah Jenis Bahan</td>
                <td class="summary-value">{{ $totalTypes }} Item</td>
            </tr>
            <tr>
                <td class="summary-label">Item Stok Menipis (< 5)</td>
                <td class="summary-value text-red">{{ $lowStockItemsCount }} Item Perlu Restock!</td>
            </tr>
            <tr style="border-top: 1px solid #eee;">
                <td class="summary-label" style="padding-top: 10px;">TOTAL NILAI INVENTARIS</td>
                <td class="summary-value text-green" style="padding-top: 10px;">Rp {{ number_format($totalValue, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    {{-- TABEL RINCIAN --}}
    <h3 style="font-size: 14px; color: #444; margin-bottom: 10px;">Rincian Stok</h3>
    <table class="data-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Bahan</th>
                <th>Stok Saat Ini</th>
                <th>Satuan</th>
            </tr>
        </thead>
        <tbody>
            {{-- Menggunakan variabel $rawMaterials dari controller lama --}}
            @forelse ($rawMaterials as $material)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $material->name }}</td>
                <td style="{{ $material->stock <= 5 ? 'color: red; font-weight: bold;' : '' }}">
                    {{ (float)$material->stock }}
                </td>
                <td>{{ $material->unit }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align: center;">Tidak ada data bahan baku.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak otomatis oleh sistem Cinnamon Handmade
    </div>

</body>
</html>
