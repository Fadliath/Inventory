@extends('adminlte::page')

@section('title','Tambah Barang')

@section('content_header')
    <h1>Tambah Barang</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('barang.store') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Barang</label>
                    <input type="text"
                           name="nama_barang"
                           class="form-control"
                           value="{{ old('nama_barang') }}"
                           maxlength="50"
                           required
                           oninvalid="this.setCustomValidity('Nama Barang maksimal 50 karakter')"
                           oninput="this.setCustomValidity('')">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Satuan</label>
                    <select name="unit_id" class="form-control" required>
                        <option value="">-- Pilih Satuan --</option>
                        @foreach($units as $u)
                            <option value="{{ $u->id }}" {{ old('unit_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Modal</label>
                    <input type="number" name="harga_modal" class="form-control" step="0.01" value="{{ old('harga_modal',0) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Jual</label>
                    <input type="number" name="harga_jual" class="form-control" step="0.01" value="{{ old('harga_jual',0) }}" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Stok Awal</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok',0) }}" required>
                </div>
            </div>

            <div>
                <button class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('barang.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@stop
