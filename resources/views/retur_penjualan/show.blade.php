@extends('adminlte::page')

@section('title', 'Detail Retur Penjualan')

@section('content_header')
<h1>Detail Retur Penjualan</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">

        <table class="table table-sm">
            <tr>
                <th>Kode Retur</th>
                <td>{{ $retur->kode_retur }}</td>
            </tr>
            <tr>
                <th>Kode Penjualan</th>
                <td>{{ optional($retur->penjualan)->kode_penjualan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Pelanggan</th>
                <td>{{ optional($retur->pelanggan)->nama_pelanggan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ ucfirst($retur->status) }}</td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>{{ $retur->tanggal }}</td>
            </tr>
            <tr>
                <th>Alasan</th>
                <td>{{ $retur->alasan ?? '-' }}</td>
            </tr>
        </table>

        <hr>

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
                @forelse($retur->details as $d)
                <tr>
                    <td>{{ $d->barang->nama_barang }}</td>
                    <td>{{ $d->jumlah }}</td>
                    <td>{{ number_format($d->harga,0,',','.') }}</td>
                    <td>{{ number_format($d->subtotal,0,',','.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        Tidak ada detail retur
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <hr>

        <a href="{{ route('retur-penjualan.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        @if($retur->status === 'diproses')
        <form action="{{ route('retur-penjualan.selesai', $retur->id) }}" method="POST" class="d-inline">
            @csrf
            <button class="btn btn-success">
                Selesaikan Retur
            </button>
        </form>
        @endif

    </div>
</div>
@stop
