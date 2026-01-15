<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota Penjualan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color:#333; margin:20px; }
        .header { text-align:center; margin-bottom:15px; }
        .header h2 { margin:0; font-size:16px; }
        .header p { margin:2px 0; font-size:11px; }
        .logo { max-height:60px; margin-bottom:5px; }
        .info { margin-bottom:10px; font-size:12px; }
        .info p { margin:2px 0; }
        table { width:100%; border-collapse: collapse; margin-top:10px; }
        th, td { border:1px solid #ccc; padding:6px; font-size:12px; }
        th { background:#f8f9fa; }
        .text-right { text-align:right; }
        .total-row td { font-weight:bold; background:#f0f0f0; }
        .footer { margin-top:20px; text-align:center; font-size:11px; color:#555; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('images/logos.png') }}" class="logo" alt="Logo Toko">
        <h2>Sahabat Sukses Electric</h2>
        <p>Plaza Kenari Mas, Jl. Kramat Raya No. 101 Blok LG B128</p>
        <p>Telp: 0896-0997-2546</p>
    </div>

    <div class="info">
        <p><strong>Nota Penjualan #{{ $penjualan->id }}</strong></p>
        <p>Tanggal: {{ $penjualan->tanggal }}</p>
        <p>Pelanggan: {{ $penjualan->pelanggan?->nama_pelanggan ?? '-' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penjualan->details as $d)
                <tr>
                    <td>{{ $d->barang?->nama_barang ?? '-' }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td class="text-right">Rp {{ number_format($d->harga,0,',','.') }}</td>
                    <td class="text-right">Rp {{ number_format($d->subtotal,0,',','.') }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3">Total</td>
                <td class="text-right">Rp {{ number_format($penjualan->total,0,',','.') }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Terima kasih atas pembelian Anda</p>
    </div>
</body>
</html>
