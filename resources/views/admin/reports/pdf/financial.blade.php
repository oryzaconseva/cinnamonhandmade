<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Keuangan - {{ $dateLabel }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #A07855; padding-bottom: 20px; }
        .header h1 { margin: 0; color: #A07855; text-transform: uppercase; font-size: 18px; }
        .header p { margin: 5px 0; color: #666; }

        .summary-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 30px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #eee; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; color: #555; }

        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .text-success { color: #2ecc71; }
        .text-danger { color: #e74c3c; }
        .grand-total { font-size: 14px; background-color: #fdfdfd; }
    </style>
</head>
<body>
    {{-- KOP LAPORAN --}}
    <div class="header">
        <h1>Laporan Keuangan & Laba Rugi</h1>
        <p><strong>Cinnamon Handmade</strong></p>
        <p>Periode Laporan: {{ $dateLabel }}</p>
    </div>

    {{-- RINGKASAN UTAMA --}}
    <div class="summary-box">
        <h3 style="margin-top: 0; border-bottom: 1px solid #ccc; padding-bottom: 10px; color: #333;">Ringkasan Eksekutif</h3>
        <table style="border: none; width: 100%;">
            <tr>
                <td style="border: none; padding: 5px;">Total Pemasukan (Omset)</td>
                <td style="border: none; padding: 5px;" class="text-right">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="border: none; padding: 5px;">Total Pengeluaran (Beban)</td>
                <td style="border: none; padding: 5px;" class="text-right text-danger">
                    (Rp {{ number_format($materialExpense, 0, ',', '.') }})
                </td>
            </tr>
            <tr style="font-size: 16px; font-weight: bold;">
                <td style="border-top: 2px solid #ccc; padding: 15px 5px;">LABA BERSIH (NET PROFIT)</td>
                <td style="border-top: 2px solid #ccc; padding: 15px 5px;" class="text-right {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                    Rp {{ number_format($netProfit, 0, ',', '.') }}
                </td>
            </tr>
        </table>
    </div>

    {{-- TABEL RINCIAN --}}
    <h3 style="color: #555;">Rincian Detil</h3>
    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Keterangan Sumber</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            {{-- Bagian Pemasukan --}}
            <tr>
                <td rowspan="2" style="vertical-align: top;"><strong>Pemasukan</strong></td>
                <td>Penjualan Online (Website)</td>
                <td class="text-right">Rp {{ number_format($onlineIncome, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Penjualan Offline (Toko Fisik)</td>
                <td class="text-right">Rp {{ number_format($offlineIncome, 0, ',', '.') }}</td>
            </tr>
            <tr class="grand-total">
                <td colspan="2" class="fw-bold text-right">Total Pendapatan</td>
                <td class="text-right fw-bold text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
            </tr>

            {{-- Spasi --}}
            <tr><td colspan="3" style="border:none; padding: 10px;"></td></tr>

            {{-- Bagian Pengeluaran --}}
            <tr>
                <td><strong>Pengeluaran</strong></td>
                <td>Belanja Bahan Baku (Stok Baru)</td>
                <td class="text-right">Rp {{ number_format($materialExpense, 0, ',', '.') }}</td>
            </tr>
            <tr class="grand-total">
                <td colspan="2" class="fw-bold text-right">Total Pengeluaran</td>
                <td class="text-right fw-bold text-danger">Rp {{ number_format($materialExpense, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div style="margin-top: 50px; text-align: right; color: #666; font-size: 11px;">
        <p>Dicetak pada: {{ now()->format('d F Y, H:i') }}</p>
        <p>Oleh Admin: {{ auth()->user()->name }}</p>
    </div>
</body>
</html>
