@extends('adminlte::page')

@section('title','Data Kategori')

@section('content_header')
    <h1 class="mb-3">Data Kategori</h1>
@stop

@section('content')
{{-- Alert Pesan --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


{{-- Tombol Tambah --}}
<div class="mb-3">
    <a href="{{ route('kategori.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Kategori
    </a>
</div>

{{-- Tabel Kategori --}}
<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover table-striped align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th style="width:140px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $k)
                <tr>
                    <td>{{ $k->nama_kategori }}</td>
                    <td>{{ $k->keterangan ?? '' }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('kategori.edit', $k->id) }}"
                               class="btn btn-sm btn-outline-warning"
                               title="Edit Kategori">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('kategori.destroy', $k->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Hapus Kategori">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Belum ada data kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $kategoris->links() }}
        </div>
    </div>
</div>
@stop
