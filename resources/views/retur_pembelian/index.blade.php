@extends('adminlte::page')

@section('title','Retur Pembelian')

@section('content_header')
<div class="d-flex justify-content-between">
    <h1>Data Retur Pembelian</h1>
    <a href="{{ route('retur-pembelian.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Retur
    </a>
</div>
@stop

@section('content')
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Kode Retur</th>
                    <th>Pembelian</th>
                    <th>Supplier</th>
                    <th>User</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($returs as $r)
                <tr>
                    <td>{{ $r->kode_retur }}</td>
                    <td>{{ $r->pembelian->kode_pembelian ?? '-' }}</td>
                    <td>{{ $r->pembelian->supplier->nama_supplier ?? '-' }}</td>
                    <td>{{ $r->user->name }} 
                        <br>
                                <small class="text-muted">
                                    {{ ucfirst($r->user?->role) }}
                                </small></td>
                    <td>
                        <span class="badge badge-secondary">{{ $r->status }}</span>
                    </td>
                    <td>{{ $r->tanggal }}</td>
                    <td>
                        <a href="{{ route('retur-pembelian.show',$r->id) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Data kosong</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{ $returs->links() }}
    </div>
</div>
@stop
