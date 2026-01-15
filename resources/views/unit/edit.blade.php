@extends('adminlte::page')

@section('title','Edit Unit')

@section('content_header')
    <h1>Edit Unit</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('unit.update',$unit->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Unit</label>
                <input type="text"
                       name="nama_unit"
                       class="form-control"
                       value="{{ old('nama_unit',$unit->nama_unit) }}"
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
                       value="{{ old('keterangan',$unit->keterangan) }}"
                       maxlength="20"
                       oninvalid="this.setCustomValidity('Keterangan maksimal 20 karakter')"
                       oninput="this.setCustomValidity('')">
                @error('keterangan')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('unit.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@stop
