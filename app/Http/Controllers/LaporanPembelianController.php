<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPembelianController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->query('from');
        $to = $request->query('to');

        $query = Pembelian::with('supplier');

        if ($from) {
            $query->whereDate('tanggal', '>=', $from);
        }
        if ($to) {
            $query->whereDate('tanggal', '<=', $to);
        }

        $pembelians = $query->orderBy('tanggal', 'desc')
            ->paginate(25)
            ->appends($request->query());

        $total = $query->sum('total');

        return view('laporan.pembelian.index', compact(
            'pembelians','from','to','total'
        ));
    }

    public function exportPdf(Request $request)
    {
        $from = $request->query('from');
        $to = $request->query('to');

        $query = Pembelian::with(['supplier','details.barang']);
        if ($from) $query->whereDate('tanggal', '>=', $from);
        if ($to) $query->whereDate('tanggal', '<=', $to);

        $pembelians = $query->orderBy('tanggal','desc')->get();
        $total = $pembelians->sum('total');

        $reportId = 'LAPORAN-' . now()->format('Ymd') . '-' . str_pad(rand(1,99),2,'0',STR_PAD_LEFT);

        $pdf = Pdf::loadView('laporan.pembelian.pdf', compact(
            'pembelians','from','to','total','reportId'
        ));

        return $pdf->download($reportId.'.pdf');
    }

    // 🔽 TAMBAHAN UNTUK PREVIEW
    public function previewPdf(Request $request)
    {
        $from = $request->query('from');
        $to = $request->query('to');

        $query = Pembelian::with(['supplier','details.barang']);
        if ($from) $query->whereDate('tanggal', '>=', $from);
        if ($to) $query->whereDate('tanggal', '<=', $to);

        $pembelians = $query->orderBy('tanggal','desc')->get();
        $total = $pembelians->sum('total');

        $reportId = 'LAPORAN-' . now()->format('Ymd') . '-PREVIEW';

        $pdf = Pdf::loadView('laporan.pembelian.pdf', compact(
            'pembelians','from','to','total','reportId'
        ));

        // STREAM = PREVIEW
        return $pdf->stream('preview-laporan-pembelian.pdf');
    }
}
