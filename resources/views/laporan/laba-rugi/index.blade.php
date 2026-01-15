@extends('adminlte::page')
@section('title','Laporan Laba Rugi')

@section('content_header')
<h1>Laporan Laba Rugi</h1>
@stop

@section('content')
<div class="card">
<div class="card-body">

<form method="GET" class="row g-2 mb-3">
    <div class="col-auto">
        <input type="date" name="from" class="form-control" value="{{ request('from') }}">
    </div>
    <div class="col-auto">
        <input type="date" name="to" class="form-control" value="{{ request('to') }}">
    </div>
    <div class="col-auto">
        <button class="btn btn-primary">Filter</button>
    </div>
    <div class="col-auto">
        <button type="button" class="btn btn-danger" id="btnPreview">
            Preview / Download PDF
        </button>
    </div>
</form>

<table class="table table-bordered">
<tbody>
<tr><th>Pendapatan</th><td class="text-end">Rp {{ number_format($revenue,0,',','.') }}</td></tr>
<tr><th>HPP</th><td class="text-end">Rp {{ number_format($cogs,0,',','.') }}</td></tr>
<tr><th>Laba Kotor</th><td class="text-end">Rp {{ number_format($grossProfit,0,',','.') }}</td></tr>
<tr><th>Beban</th><td class="text-end">Rp {{ number_format($expenses,0,',','.') }}</td></tr>
<tr class="table-success"><th>Laba Bersih</th><td class="text-end">Rp {{ number_format($netProfit,0,',','.') }}</td></tr>
</tbody>
</table>

</div>
</div>

{{-- MODAL PREVIEW --}}
<div class="modal fade" id="modalPreview">
<div class="modal-dialog modal-xl">
<div class="modal-content">
<div class="modal-header">
    <h5 class="modal-title">Preview Laporan Laba Rugi</h5>
    <button class="close" data-dismiss="modal">&times;</button>
</div>
<div class="modal-body p-0">
    <iframe id="iframePdf" style="width:100%;height:80vh;border:none;"></iframe>
</div>
<div class="modal-footer">
    <a id="btnDownload" class="btn btn-danger">Download PDF</a>
</div>
</div>
</div>
</div>
@stop

@section('js')
<script>
$('#btnPreview').on('click', function () {
    let query = new URLSearchParams(@json(request()->query()));
    query.set('mode','preview');

    $('#iframePdf').attr('src',
        "{{ route('laporan.laba-rugi.pdf') }}?" + query.toString()
    );

    $('#btnDownload').attr('href',
        "{{ route('laporan.laba-rugi.pdf') }}?" +
        query.toString().replace('preview','download')
    );

    $('#modalPreview').modal('show');
});
</script>
@stop
