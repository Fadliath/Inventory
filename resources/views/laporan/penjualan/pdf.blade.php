<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color:#333; }
        .header { text-align:center; margin-bottom:10px; }
        .header img { max-height:60px; margin-bottom:5px; }
        .header h2 { margin:0; }
        .header p { margin:2px 0; font-size:11px; }
        .report-title { text-align:center; margin-top:10px; margin-bottom:20px; }
        .report-title h3 { margin:0; }
        .report-title p { margin:2px 0; font-size:11px; }
        table { width:100%; border-collapse: collapse; margin-top:10px; }
        th, td { border:1px solid #ccc; padding:6px; vertical-align:top; }
        th { background:#f2f2f2; }
        .text-right { text-align:right; }
        .total-row td { font-weight:bold; background:#f8f8f8; }
        .footer { margin-top:20px; text-align:right; font-size:12px; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('images/logos.png') }}" alt="Logo Toko">
        <p>Plaza Kenari Mas, Jl.Kramat Raya No.101 Blok LG, B128</p>
        <p>Telp: 0896-0997-2546</p>
    </div>

    <div class="report-title">
        <h3>Laporan Penjualan</h3>
        <p>({{ $reportId }})</p>
        <p>Periode: {{ $from ?? 'Semua' }} s/d {{ $to ?? 'Semua' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penjualans as $p)
                @foreach($p->details as $d)
                    <tr>
                        <td>{{ $p->tanggal }}</td>
                        <td>{{ $p->pelanggan?->nama_pelanggan ?? '-' }}</td>
                        <td>{{ $d->barang?->nama_barang ?? '-' }}</td>
                        <td>{{ $d->jumlah }}</td>
                        <td class="text-right">Rp {{ number_format($d->harga,0,',','.') }}</td>
                        <td class="text-right">Rp {{ number_format($d->subtotal,0,',','.') }}</td>
                    </tr>
                @endforeach
            @endforeach
            <tr class="total-row">
                <td colspan="5">Total Keseluruhan</td>
                <td class="text-right">Rp {{ number_format($total ?? 0,0,',','.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i') }}
    </div>
</body>
</html>
