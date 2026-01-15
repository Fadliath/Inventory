@extends('adminlte::page')

@section('title','Tambah Retur Penjualan')

@section('content_header')
<h1>Tambah Retur Penjualan</h1>
@stop

@section('content')
<div class="card">
<div class="card-body">

<form action="{{ route('retur-penjualan.store') }}" method="POST">
@csrf

<div class="row mb-3">
    <div class="col-md-8">
        <label class="form-label">Penjualan</label>
        <select name="penjualan_id" id="penjualan" class="form-control" required>
            <option value="">-- Pilih Penjualan --</option>
            @foreach($penjualans as $p)
                @php
                    $items = [];
                    foreach ($p->details as $d) {
                        $items[] = [
                            'barang_id' => $d->barang_id,
                            'nama'      => $d->barang->nama_barang,
                            'jumlah'    => $d->jumlah,
                            'harga'     => $d->harga,
                        ];
                    }
                @endphp
                <option value="{{ $p->id }}" data-items='@json($items)'>
                    {{ $p->kode_penjualan }} — {{ $p->pelanggan->nama_pelanggan ?? 'Umum' }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Tanggal Retur</label>
        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Alasan Retur</label>
    <textarea name="alasan" class="form-control" rows="3" required></textarea>
</div>

<div class="table-responsive">
<table class="table table-bordered">
    <thead class="table-secondary">
        <tr>
            <th>Barang</th>
            <th width="150">Jumlah Jual</th>
            <th width="150">Jumlah Retur</th>
            <th width="150">Harga</th>
        </tr>
    </thead>
    <tbody id="items">
        <tr>
            <td colspan="4" class="text-center text-muted">Pilih penjualan untuk menampilkan barang</td>
        </tr>
    </tbody>
</table>
</div>

<div class="mt-3">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Simpan
    </button>
    <a href="{{ route('retur-penjualan.index') }}" class="btn btn-secondary">Kembali</a>
</div>

</form>

</div>
</div>
@stop

@section('js')
<script>
document.getElementById('penjualan').addEventListener('change', function () {
    const tbody = document.getElementById('items');
    tbody.innerHTML = '';

    const opt = this.options[this.selectedIndex];
    if (!opt || !opt.dataset.items) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4" class="text-center text-muted">Tidak ada barang</td>
            </tr>`;
        return;
    }

    const items = JSON.parse(opt.dataset.items);

    items.forEach(item => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>
                ${item.nama}
                <input type="hidden" name="barang_id[]" value="${item.barang_id}">
            </td>
            <td class="text-center">${item.jumlah}</td>
            <td>
                <input type="number"
                       name="jumlah[]"
                       class="form-control"
                       min="0"
                       max="${item.jumlah}"
                       value="0"
                       required>
            </td>
            <td>
                <input type="number"
                       name="harga[]"
                       class="form-control"
                       value="${item.harga}"
                       readonly>
            </td>
        `;
        tbody.appendChild(row);
    });
});
</script>
@stop
