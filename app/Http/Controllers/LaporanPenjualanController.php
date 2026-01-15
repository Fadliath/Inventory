<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPenjualanController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');

        $query = Penjualan::with('pelanggan');

        if ($from) $query->whereDate('tanggal', '>=', $from);
        if ($to)   $query->whereDate('tanggal', '<=', $to);

        $penjualans = $query
            ->orderBy('tanggal','desc')
            ->paginate(25)
            ->appends($request->query());

        $total = $query->sum('total');

        return view('laporan.penjualan.index', compact(
            'penjualans','from','to','total'
        ));
    }

    public function exportPdf(Request $request)
    {
        $from = $request->query('from');
        $to   = $request->query('to');

        $query = Penjualan::with(['pelanggan','details.barang']);
        if ($from) $query->whereDate('tanggal','>=',$from);
        if ($to)   $query->whereDate('tanggal','<=',$to);

        $penjualans = $query->orderBy('tanggal','desc')->get();
        $total = $penjualans->sum('total');

        $reportId = 'LAP-PENJUALAN-' . now()->format('Ymd') . '-' . rand(10,99);

        $pdf = Pdf::loadView('laporan.penjualan.pdf', compact(
            'penjualans','from','to','total','reportId'
        ));

        if ($request->has('preview')) {
            return $pdf->stream($reportId.'.pdf');
        }

        return $pdf->download($reportId.'.pdf');
    }
}
