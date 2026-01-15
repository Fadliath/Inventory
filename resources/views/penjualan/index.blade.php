@extends('adminlte::page')

@section('title','Data Penjualan')

@section('content_header')
    <h1>Data Penjualan</h1>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Berhasil</strong> — {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <a href="{{ route('penjualan.create') }}" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah Penjualan
        </a>

        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>User</th>
                        <th class="text-end">Total</th>
                        <th style="width:160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualans as $p)
                        <tr>
                            <td class="text-center">
                                <strong>{{ $p->kode_penjualan }}</strong>
                            </td>
                            <td>{{ $p->tanggal }}</td>
                            <td>{{ $p->pelanggan?->nama_pelanggan ?? '-' }}</td>
                            <td>
                                {{ $p->user?->nama ?? '-' }}
                                <br>
                                <small class="text-muted">
                                    {{ ucfirst($p->user?->role) }}
                                </small>
                            </td>
                            <td class="text-end">
                                Rp {{ number_format($p->total,0,',','.') }}
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('penjualan.show',$p->id) }}" class="btn btn-sm btn-outline-info" title="Detail Penjualan">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-secondary"
                                            data-toggle="modal"
                                            data-target="#modalNota-{{ $p->id }}"
                                            title="Preview Nota">
                                        <i class="fas fa-print"></i>
                                    </button>
                                    <form action="{{ route('penjualan.destroy',$p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus penjualan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Penjualan">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $penjualans->links() }}
        </div>
    </div>
</div>

{{-- ================= MODAL PREVIEW NOTA ================= --}}
@foreach($penjualans as $p)
<div class="modal fade" id="modalNota-{{ $p->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Preview Nota Penjualan</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body p-0">
                <iframe
                    src="{{ route('penjualan.preview', $p->id) }}"
                    width="100%"
                    height="600"
                    style="border:none;">
                </iframe>
            </div>

            <div class="modal-footer">
                <a href="{{ route('penjualan.nota', $p->id) }}"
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
@endforeach
@stop
