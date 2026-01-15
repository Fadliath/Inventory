@extends('adminlte::page')

@section('title','Edit Kategori')

@section('content_header')
    <h1>Edit Kategori</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('kategori.update',$kategori->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text"
                       name="nama_kategori"
                       class="form-control"
                       value="{{ old('nama_kategori',$kategori->nama_kategori) }}"
                       maxlength="50"
                       required
                       oninvalid="this.setCustomValidity('Nama kategori maksimal 50 karakter')"
                       oninput="this.setCustomValidity('')">
                @error('nama_kategori')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text"
                       name="keterangan"
                       class="form-control"
                       value="{{ old('keterangan',$kategori->keterangan) }}"
                       maxlength="100"
                       oninvalid="this.setCustomValidity('Keterangan maksimal 100 karakter')"
                       oninput="this.setCustomValidity('')">
                @error('keterangan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@stop
