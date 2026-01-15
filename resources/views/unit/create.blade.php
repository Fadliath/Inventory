@extends('adminlte::page')

@section('title','Tambah Unit')

@section('content_header')
    <h1>Tambah Unit</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('unit.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Unit</label>
                <input type="text"
                       name="nama_unit"
                       class="form-control"
                       value="{{ old('nama_unit') }}"
                       maxlength="20"
                       required
                       oninvalid="this.setCustomValidity('Nama unit maksimal 20 karakter')"
                       oninput="this.setCustomValidity('')">
                @error('nama_unit')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text"
                       name="keterangan"
                       class="form-control"
                       value="{{ old('keterangan') }}"
                       maxlength="20"
                       oninvalid="this.setCustomValidity('Keterangan maksimal 20 karakter')"
                       oninput="this.setCustomValidity('')">
                @error('keterangan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('unit.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@stop
