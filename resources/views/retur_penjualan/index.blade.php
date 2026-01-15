@extends('adminlte::page')

@section('title','Retur Penjualan')

@section('content_header')
<div class="d-flex justify-content-between">
    <h1>Data Retur Penjualan</h1>
    <a href="{{ route('retur-penjualan.create') }}" class="btn btn-primary">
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
                    <th>Penjualan</th>
                    <th>Pelanggan</th>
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
                    <td>{{ $r->penjualan->kode_penjualan ?? '-' }}</td>
                    <td>{{ $r->pelanggan->nama_pelanggan ?? '-' }}</td>
                    <td>
                        {{ $r->user->name ?? '-' }}
                        <br>
                        <small class="text-muted">{{ ucfirst($r->user?->role) }}</small>
                    </td>
                    <td><span class="badge badge-secondary">{{ $r->status }}</span></td>
                    <td>{{ $r->tanggal }}</td>
                    <td>
                        <a href="{{ route('retur-penjualan.show', $r->id) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="{{ route('retur-penjualan.destroy', $r->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus retur ini?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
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
