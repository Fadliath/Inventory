<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Preview Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; }
        h3 { text-align:center; margin-bottom:5px; }
        p { text-align:center; margin:0 0 10px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #ccc; padding:6px; }
        th { background:#f2f2f2; }
        .text-right { text-align:right; }
        .total { font-weight:bold; background:#f9f9f9; }
    </style>
</head>
<body>
    <h3>Laporan Penjualan</h3>
    <p>Periode: {{ $from ?? 'Semua' }} s/d {{ $to ?? 'Semua' }}</p>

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
            <tr class="total">
                <td colspan="5">Total</td>
                <td class="text-right">Rp {{ number_format($total,0,',','.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
