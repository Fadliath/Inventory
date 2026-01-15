@extends('adminlte::page')

@section('title','Daftar Barang')

@section('content_header')
    <h1>Daftar Barang</h1>
@stop

@section('content')
<div class="mb-3">
    <a href="{{ route('barang.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Barang
    </a>
</div>

<form method="GET" action="{{ route('barang.index') }}" class="mb-3">
    <div class="row g-2">
        <div class="col-md-6">
            <input type="text" name="q" class="form-control"
                   placeholder="Cari nama atau kode barang"
                   value="{{ request('q') }}">
        </div>
        <div class="col-md-4">
            <select name="kategori_id" class="form-control">
                <option value="">-- Semua Kategori --</option>
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">
                <i class="fas fa-search"></i> Cari
            </button>
        </div>
    </div>
</form>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover table-striped align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th class="text-end">Stok</th>
                    <th>Satuan</th>
                    <th class="text-end">Harga Modal</th>
                    <th class="text-end">Harga Jual</th>
                    <th style="width:140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $b)
                <tr>
                    <td>{{ $b->kode }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->kategori?->nama_kategori ?? '-' }}</td>
                    <td class="text-end">{{ number_format($b->stok) }}</td>
                    <td>{{ $b->unit?->nama_unit ?? '-' }}</td>
                    <td class="text-end">Rp {{ number_format($b->harga_modal,0,',','.') }}</td>
                    <td class="text-end">Rp {{ number_format($b->harga_jual,0,',','.') }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('barang.edit',$b) }}" class="btn btn-sm btn-outline-warning" title="Edit Barang">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('barang.destroy',$b) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Barang">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">Belum ada data barang.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="card-footer clearfix">
    {{ $barangs->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@stop
