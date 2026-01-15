@extends('adminlte::page')

@section('title','Pembelian')

@section('content_header')
<h1>Daftar Pembelian</h1>
@stop

@section('content')
<a href="{{ route('pembelian.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Pembelian
</a>

@if(session('success'))
<div id="success-alert" class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Kode</th>
                    <th>Supplier</th>
                    <th>User</th>
                    <th>Tanggal</th>
                    <th class="text-end">Total</th>
                    <th style="width:140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembelians as $p)
                <tr>
                    <td>{{ $p->kode_pembelian }}</td>
                    <td>{{ $p->supplier?->nama_supplier ?? '-' }}</td>
                    <td>{{ $p->user?->nama ?? '-' }}
                        <br>
                                <small class="text-muted">
                                    {{ ucfirst($p->user?->role) }}
                                </small>
                    </td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d-m-Y') }}</td>
                    <td class="text-end">Rp {{ number_format($p->total,2,',','.') }}</td>
                    <td>
                        <a href="{{ route('pembelian.show',$p) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="{{ route('pembelian.destroy',$p) }}" method="POST"
                              style="display:inline-block"
                              onsubmit="return confirm('Yakin?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Belum ada data pembelian
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{ $pembelians->links() }}
    </div>
</div>
@stop

@section('js')
<script>
    setTimeout(() => {
        const alert = document.getElementById('success-alert');
        if (alert) alert.remove();
    }, 3000);
</script>
@stop
