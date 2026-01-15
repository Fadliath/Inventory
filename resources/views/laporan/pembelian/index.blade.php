@extends('adminlte::page')

@section('title','Laporan Pembelian')

@section('content_header')
    <h1>Laporan Pembelian</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">

        {{-- FILTER --}}
        <form method="GET" class="row mb-3">
            <div class="col-auto">
                <input type="date" name="from" class="form-control" value="{{ $from ?? '' }}">
            </div>
            <div class="col-auto">
                <input type="date" name="to" class="form-control" value="{{ $to ?? '' }}">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary">Filter</button>
            </div>
            <div class="col-auto">
                <button type="button"
                        class="btn btn-danger"
                        data-toggle="modal"
                        data-target="#modalPdf">
                    Preview / Download PDF
                </button>
            </div>
        </form>

        {{-- TOTAL --}}
        <div class="mb-3">
            <strong>Total:</strong>
            Rp {{ number_format($total ?? 0,0,',','.') }}
        </div>

        {{-- TABEL --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp

                    @forelse($pembelians as $p)
                        @foreach($p->details as $d)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $p->tanggal }}</td>
                                <td>{{ $p->supplier?->nama_supplier ?? '-' }}</td>
                                <td>{{ $d->barang?->nama_barang ?? '-' }}</td>
                                <td>{{ $d->jumlah }}</td>
                                <td class="text-right">
                                    Rp {{ number_format($d->harga,0,',','.') }}
                                </td>
                                <td class="text-right">
                                    Rp {{ number_format($d->subtotal,0,',','.') }}
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Tidak ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        {{ $pembelians->links() }}

    </div>
</div>

{{-- ================= MODAL PREVIEW PDF ================= --}}
<div class="modal fade" id="modalPdf" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Preview Laporan Pembelian</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body p-0">
                <iframe
                    src="{{ route('laporan.pembelian.preview', request()->query()) }}"
                    width="100%"
                    height="600"
                    style="border:none;">
                </iframe>
            </div>

            <div class="modal-footer">
                <a href="{{ route('laporan.pembelian.pdf', request()->query()) }}"
                   class="btn btn-danger">
                    Download PDF
                </a>
                <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>
@stop
