<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LaporanLabaRugiController extends Controller
{
    private function hitung($from, $to)
    {
        // Revenue
        $revenueQuery = DB::table('penjualans')
            ->selectRaw('COALESCE(SUM(total),0) as total');
        if ($from) $revenueQuery->whereDate('tanggal', '>=', $from);
        if ($to)   $revenueQuery->whereDate('tanggal', '<=', $to);
        $revenue = (float) $revenueQuery->value('total');

        // COGS
        $cogsQuery = DB::table('pembelians')
            ->selectRaw('COALESCE(SUM(total),0) as total');
        if ($from) $cogsQuery->whereDate('tanggal', '>=', $from);
        if ($to)   $cogsQuery->whereDate('tanggal', '<=', $to);
        $cogs = (float) $cogsQuery->value('total');

        // Expenses
        $expenses = 0;
        if (Schema::hasTable('pengeluarans')) {
            $expQuery = DB::table('pengeluarans')
                ->selectRaw('COALESCE(SUM(jumlah),0) as total');
            if ($from) $expQuery->whereDate('tanggal', '>=', $from);
            if ($to)   $expQuery->whereDate('tanggal', '<=', $to);
            $expenses = (float) $expQuery->value('total');
        }

        return [
            'revenue'     => $revenue,
            'cogs'        => $cogs,
            'expenses'    => $expenses,
            'grossProfit' => $revenue - $cogs,
            'netProfit'   => ($revenue - $cogs) - $expenses,
        ];
    }

    public function index(Request $request)
    {
        $from = $request->from;
        $to   = $request->to;

        $data = $this->hitung($from, $to);

        return view('laporan.laba-rugi.index', array_merge(
            compact('from','to'),
            $data
        ));
    }

    public function pdf(Request $request)
    {
        $from = $request->from;
        $to   = $request->to;
        $mode = $request->mode; // preview / download

        $data = $this->hitung($from, $to);

        $reportId = 'LAP-LABARUGI-' . now()->format('Ymd-His');

        $pdf = Pdf::loadView('laporan.laba-rugi.pdf', array_merge(
            compact('from','to','reportId'),
            $data
        ));

        if ($mode === 'preview') {
            return $pdf->stream($reportId . '.pdf');
        }

        return $pdf->download($reportId . '.pdf');
    }
}
