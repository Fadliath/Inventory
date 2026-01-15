@extends('adminlte::page')

@section('title','Detail Pembelian')

@section('content_header')
<h1>Detail Pembelian</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <div class="mb-3">
            <strong>Kode Pembelian:</strong> {{ $pembelian->kode_pembelian }}<br>
            <strong>Supplier:</strong> {{ $pembelian->supplier?->nama_supplier ?? '-' }}<br>
            <strong>Petugas:</strong> {{ $pembelian->user?->nama ?? '-' }}<br>
            <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($pembelian->tanggal)->format('d-m-Y') }}<br>
            <strong>Total:</strong> Rp {{ number_format($pembelian->total,2,',','.') }}
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th class="text-end">Jumlah</th>
                    <th>Satuan</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pembelian->details as $d)
                <tr>
                    <td>{{ $d->barang?->nama_barang ?? '-' }}</td>
                    <td class="text-end">{{ number_format($d->jumlah) }}</td>
                    <td>{{ $d->unit?->nama_unit ?? '-' }}</td>
                    <td class="text-end">Rp {{ number_format($d->harga,2,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($d->subtotal,2,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@stop
