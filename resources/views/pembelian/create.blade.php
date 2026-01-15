@extends('adminlte::page')

@section('title','Tambah Pembelian')

@section('content_header')
<h1>Tambah Pembelian</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('pembelian.store') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-control" required>
                        <option value="">-- Pilih Supplier --</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id }}" {{ old('supplier_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->nama_supplier }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tanggal</label>
                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal', date('Y-m-d')) }}"
                           required>
                </div>
            </div>

            <table class="table table-bordered" id="barang-table">
                <thead class="table-secondary">
                    <tr>
                        <th>Barang</th>
                        <th>Satuan</th>
                        <th style="width:120px">Jumlah</th>
                        <th style="width:160px">Harga</th>
                        <th style="width:60px"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="row-item">
                        <td>
                            <select name="barang_id[]" class="form-control" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->id }}">
                                        {{ $b->nama_barang }} (stok: {{ $b->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="unit_id[]" class="form-control">
                                <option value="">-- Pilih Satuan --</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" name="jumlah[]" class="form-control" min="1" value="1" required>
                        </td>
                        <td>
                            <input type="number" name="harga[]" class="form-control" step="0.01" min="0" value="0" required>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-success" onclick="addRow()">
                                <i class="fas fa-plus"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Pembelian
                </button>
                <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@stop

@section('js')
<script>
function addRow() {
    const tbody = document.querySelector('#barang-table tbody');
    const row = document.querySelector('.row-item');
    const clone = row.cloneNode(true);

    clone.querySelectorAll('select, input').forEach(el => {
        if (el.tagName === 'SELECT') el.selectedIndex = 0;
        else if (el.type === 'number') el.value = el.name.includes('jumlah') ? 1 : 0;
    });

    clone.querySelector('td:last-child').innerHTML =
        '<button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">' +
        '<i class="fas fa-trash"></i></button>';

    tbody.appendChild(clone);
}

function removeRow(btn) {
    const row = btn.closest('tr');
    const tbody = document.querySelector('#barang-table tbody');
    if (tbody.children.length > 1) row.remove();
    else alert('Minimal satu baris barang harus diisi.');
}
</script>
@stop
