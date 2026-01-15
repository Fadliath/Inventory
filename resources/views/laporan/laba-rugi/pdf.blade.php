<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Laba Rugi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color:#333; }
        .header { text-align:center; margin-bottom:10px; }
        .header img { max-height:60px; margin-bottom:5px; }
        table { width:100%; border-collapse: collapse; margin-top:10px; }
        th, td { border:1px solid #ccc; padding:6px; }
        th { background:#f2f2f2; text-align:left; }
        .text-right { text-align:right; }
        .total-row td { font-weight:bold; background:#f8f8f8; }
        .footer { margin-top:20px; text-align:right; font-size:11px; }
    </style>
</head>
<body>

<div class="header">
    <img src="{{ public_path('images/logos.png') }}">
    <p>Jl. Contoh Alamat No. 123, Ciputat</p>
</div>

<h3 style="text-align:center">Laporan Laba Rugi</h3>
<p style="text-align:center">
    ({{ $reportId }})<br>
    Periode: {{ $from ?? 'Semua' }} s/d {{ $to ?? 'Semua' }}
</p>

<table>
    <tr>
        <th>Pendapatan</th>
        <td class="text-right">Rp {{ number_format($revenue,0,',','.') }}</td>
    </tr>
    <tr>
        <th>Harga Pokok Penjualan</th>
        <td class="text-right">Rp {{ number_format($cogs,0,',','.') }}</td>
    </tr>
    <tr>
        <th>Laba Kotor</th>
        <td class="text-right">Rp {{ number_format($grossProfit,0,',','.') }}</td>
    </tr>
    <tr>
        <th>Beban</th>
        <td class="text-right">Rp {{ number_format($expenses,0,',','.') }}</td>
    </tr>
    <tr class="total-row">
        <th>Laba Bersih</th>
        <td class="text-right">Rp {{ number_format($netProfit,0,',','.') }}</td>
    </tr>
</table>

<div class="footer">
    Dicetak pada: {{ now()->format('d-m-Y H:i') }}
</div>

</body>
</html>
