@extends('adminlte::page')

@section('title','Data Unit')

@section('content_header')
    <h1>Data Unit</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <a href="{{ route('unit.create') }}" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah Unit
        </a>

        <table class="table table-bordered table-hover table-striped align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>Nama Unit</th>
                    <th>Keterangan</th>
                    <th style="width:140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($units as $u)
                    <tr>
                        <td>{{ $u->nama_unit }}</td>
                        <td>{{ $u->keterangan ?? '-' }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('unit.edit',$u->id) }}" class="btn btn-sm btn-outline-warning" title="Edit Unit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('unit.destroy',$u->id) }}" method="POST" onsubmit="return confirm('Yakin hapus unit ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Unit">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Belum ada data unit.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $units->links() }}
        </div>
    </div>
</div>
@stop
