@extends('adminlte::page')

@section('title', 'Detail Retur Pembelian')

@section('content_header')
<h1>Detail Retur Pembelian</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">

        {{-- Informasi Retur --}}
        <table class="table table-sm">
            <tr>
                <th>Kode Retur</th>
                <td>{{ $retur->kode_retur }}</td>
            </tr>
            <tr>
                <th>Kode Pembelian</th>
                <td>{{ optional($retur->pembelian)->kode_pembelian ?? '-' }}</td>
            </tr>
            <tr>
                <th>Supplier</th>
                <td>{{ optional($retur->supplier)->nama_supplier }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="badge badge-secondary">
                        {{ ucfirst(str_replace('_',' ', $retur->status)) }}
                    </span>
                </td>
            </tr>
            <tr>
                <th>Tanggal Retur</th>
                <td>{{ $retur->tanggal }}</td>
            </tr>
            <tr>
                <th>Alasan</th>
                <td>{{ $retur->alasan ?? '-' }}</td>
            </tr>
        </table>

        <hr>

        {{-- Detail Barang --}}
        <h5>Detail Barang Retur</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($retur->details as $d)
                <tr>
                    <td>{{ $d->barang->nama_barang }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td>{{ number_format($d->harga,0,',','.') }}</td>
                    <td>{{ number_format($d->subtotal,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <hr>

        {{-- Tombol Aksi --}}
        <div class="d-flex justify-content-between">
            <a href="{{ route('retur-pembelian.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

            @if($retur->status === 'dikirim_ke_supplier')
                <form action="{{ route('retur-pembelian.pengganti', $retur->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Barang Pengganti Diterima
                    </button>
                </form>
            @endif
        </div>

    </div>
</div>
@stop
