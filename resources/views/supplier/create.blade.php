@extends('adminlte::page')

@section('title', 'Tambah Supplier')

@section('content_header')
    <h1 class="text-center mb-4">Tambah Supplier</h1>
@stop

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('supplier.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Supplier</label>
                <input type="text"
                       name="nama_supplier"
                       class="form-control"
                       maxlength="50"  {{-- sesuai batas DB --}}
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
                          oninput="this.setCustomValidity('')"></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text"
                           name="telepon"
                           class="form-control"
                           pattern="[0-9\-]+"
                           inputmode="numeric"
                           maxlength="20"
                           required
                           placeholder="Contoh: 021-12345678"
                           oninvalid="this.setCustomValidity('Telepon hanya boleh angka dan tanda - (maks 20 karakter)')"
                           oninput="this.setCustomValidity('')">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fax</label>
                    <input type="text"
                           name="fax"
                           class="form-control"
                           pattern="[0-9\-]+"
                           inputmode="numeric"
                           maxlength="20"
                           placeholder="Contoh: 021-87654321"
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
                           maxlength="100"
                           placeholder="Contoh: supplier@email.com"
                           oninvalid="this.setCustomValidity('Format email harus valid, maksimal 100 karakter')"
                           oninput="this.setCustomValidity('')">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">NPWP</label>
                    <input type="text"
                           name="npwp"
                           class="form-control"
                           pattern="[0-9\-]+"
                           inputmode="numeric"
                           maxlength="30"
                           placeholder="Contoh: 12-345-678-9"
                           oninvalid="this.setCustomValidity('NPWP hanya boleh angka dan tanda - (maks 30 karakter)')"
                           oninput="this.setCustomValidity('')">
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('supplier.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@stop
