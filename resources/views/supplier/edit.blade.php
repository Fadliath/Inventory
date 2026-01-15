@extends('adminlte::page')

@section('title','Edit Supplier')

@section('content_header')
    <h1>Edit Supplier</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('supplier.update',$supplier->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Supplier</label>
                <input type="text"
                       name="nama_supplier"
                       class="form-control"
                       value="{{ old('nama_supplier',$supplier->nama_supplier) }}"
                       maxlength="50"
                       required
                       oninvalid="this.setCustomValidity('Nama Supplier maksimal 50 karakter')"
                       oninput="this.setCustomValidity('')">
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat"
                          class="form-control"
                          rows="3"
                          maxlength="255"
                          required
                          oninvalid="this.setCustomValidity('Alamat maksimal 255 karakter')"
                          oninput="this.setCustomValidity('')">{{ old('alamat',$supplier->alamat) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text"
                           name="telepon"
                           class="form-control"
                           value="{{ old('telepon',$supplier->telepon) }}"
                           pattern="[0-9\-]+"
                           inputmode="numeric"
                           maxlength="20"
                           required
                           oninvalid="this.setCustomValidity('Telepon hanya boleh angka dan tanda - (maks 20 karakter)')"
                           oninput="this.setCustomValidity('')">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fax</label>
                    <input type="text"
                           name="fax"
                           class="form-control"
                           value="{{ old('fax',$supplier->fax) }}"
                           pattern="[0-9\-]+"
                           inputmode="numeric"
                           maxlength="20"
                           oninvalid="this.setCustomValidity('Fax hanya boleh angka dan tanda - (maks 20 karakter)')"
                           oninput="this.setCustomValidity('')">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ old('email',$supplier->email) }}"
                           maxlength="100"
                           oninvalid="this.setCustomValidity('Format email harus valid, maksimal 100 karakter')"
                           oninput="this.setCustomValidity('')">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">NPWP</label>
                    <input type="text"
                           name="npwp"
                           class="form-control"
                           value="{{ old('npwp',$supplier->npwp) }}"
                           pattern="[0-9\-]+"
                           inputmode="numeric"
                           maxlength="30"
                           oninvalid="this.setCustomValidity('NPWP hanya boleh angka dan tanda - (maks 30 karakter)')"
                           oninput="this.setCustomValidity('')">
                </div>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@stop
