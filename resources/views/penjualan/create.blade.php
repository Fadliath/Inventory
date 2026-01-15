@extends('adminlte::page')

@section('title','Tambah Penjualan')

@section('content_header')
    <h1>Tambah Penjualan</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('penjualan.store') }}" method="POST">
            @csrf

            {{-- Pelanggan & Tanggal --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" class="form-control" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($pelanggans as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_pelanggan }}</option>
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

            {{-- Tabel Barang --}}
            <table class="table table-bordered" id="barang-table">
                <thead class="table-secondary">
                    <tr>
                        <th>Barang</th>
                        <th>Satuan</th>
                        <th style="width:120px">Jumlah</th>
                        <th style="width:160px">Harga</th>
                        <th style="width:160px">Subtotal</th>
                        <th style="width:60px"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="row-item">
                        <td>
                            <select name="barang_id[]"
                                    class="form-control barang-select"
                                    required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->id }}"
                                            data-harga="{{ $b->harga_jual }}">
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
                            <input type="number"
                                   name="jumlah[]"
                                   class="form-control jumlah-input"
                                   min="1"
                                   value="1"
                                   required>
                        </td>

                        <td>
                            <input type="number"
                                   name="harga[]"
                                   class="form-control harga-input"
                                   min="0"
                                   value="0"
                                   readonly
                                   required>
                        </td>

                        <td class="subtotal-cell text-end">0</td>

                        <td class="text-center">
                            <button type="button"
                                    class="btn btn-sm btn-success btn-add">
                                <i class="fas fa-plus"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>

            {{-- Total --}}
            <div class="text-end fw-bold fs-5 mt-2">
                Total: Rp <span id="total-penjualan">0</span>
            </div>

            {{-- Button --}}
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Penjualan
                </button>
                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {

    function setHarga(select) {
        const harga = select.options[select.selectedIndex].dataset.harga || 0;
        const row = select.closest('tr');
        row.querySelector('.harga-input').value = harga;
        hitungSubtotal(row);
        hitungTotal();
    }

    function hitungSubtotal(row) {
        const jumlah = parseInt(row.querySelector('.jumlah-input').value) || 0;
        const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
        const subtotal = jumlah * harga;
        row.querySelector('.subtotal-cell').textContent = subtotal.toLocaleString('id-ID');
    }

    function hitungTotal() {
        let total = 0;
        document.querySelectorAll('#barang-table tbody tr').forEach(row => {
            const jumlah = parseInt(row.querySelector('.jumlah-input').value) || 0;
            const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
            total += jumlah * harga;
        });
        document.getElementById('total-penjualan').textContent = total.toLocaleString('id-ID');
    }

    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('jumlah-input')) {
            const row = e.target.closest('tr');
            hitungSubtotal(row);
            hitungTotal();
        }
    });

    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('barang-select')) {
            setHarga(e.target);
        }
    });

    document.addEventListener('click', function (e) {

        if (e.target.closest('.btn-add')) {
            const row   = e.target.closest('tr');
            const clone = row.cloneNode(true);

            clone.querySelectorAll('input').forEach(input => {
                if (input.type === 'number') {
                    input.value = input.classList.contains('harga-input') ? 0 : 1;
                }
            });

            clone.querySelectorAll('select').forEach(select => {
                select.selectedIndex = 0;
            });

            clone.querySelector('.subtotal-cell').textContent = '0';

            clone.querySelector('.btn-add').outerHTML =
                `<button type="button" class="btn btn-sm btn-danger btn-remove">
                    <i class="fas fa-trash"></i>
                </button>`;

            document
                .querySelector('#barang-table tbody')
                .appendChild(clone);

            hitungTotal();
        }

        if (e.target.closest('.btn-remove')) {
            const tbody = document.querySelector('#barang-table tbody');
            if (tbody.querySelectorAll('tr').length > 1) {
                e.target.closest('tr').remove();
                hitungTotal();
            }
        }
    });

});
</script>
@stop
