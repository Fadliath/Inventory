<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\Barang;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        // KPI hari ini
        $penjualanHariIniCount = Penjualan::whereDate('tanggal', $today)->count();
        $penjualanHariIniTotal = Penjualan::whereDate('tanggal', $today)->sum('total');

        // Pembelian hari ini (jika ada model Pembelian)
        $pembelianHariIniCount = 0;
        if (class_exists(\App\Models\Pembelian::class)) {
            $pembelianHariIniCount = \App\Models\Pembelian::whereDate('tanggal', $today)->count();
        }

        $totalPelanggan = Pelanggan::count();

        // Nilai stok menggunakan harga_jual; ganti jika ada harga_beli
        $nilaiStok = Barang::selectRaw('COALESCE(SUM(stok * harga_jual),0) as nilai')->value('nilai') ?? 0;

        // Grafik penjualan 30 hari terakhir
        $start = now()->subDays(29)->toDateString();
        $salesByDay = Penjualan::selectRaw("DATE(tanggal) as day, SUM(total) as total")
            ->where('tanggal', '>=', $start)
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->pluck('total', 'day')
            ->toArray();

        $labels = [];
        $values = [];
        for ($i = 29; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $labels[] = $d;
            $values[] = isset($salesByDay[$d]) ? (float)$salesByDay[$d] : 0;
        }

        // Uang masuk / keluar / total uang toko
        $uangMasuk = (float) Penjualan::sum('total');

        $uangKeluar = 0.0;
        if (class_exists(\App\Models\Pembelian::class)) {
            try {
                $uangKeluar += (float) \App\Models\Pembelian::sum('total');
            } catch (\Throwable $e) { /* ignore */ }
        }
        if (class_exists(\App\Models\Pengeluaran::class)) {
            try {
                $uangKeluar += (float) \App\Models\Pengeluaran::sum('nominal');
            } catch (\Throwable $e) {
                try {
                    $uangKeluar += (float) \App\Models\Pengeluaran::sum('jumlah');
                } catch (\Throwable $e2) { /* ignore */ }
            }
        }
        $totalUangToko = $uangMasuk - $uangKeluar;

        // Top produk terlaris (top 5) berdasarkan jumlah di detail_penjualans
        $topBarang = DetailPenjualan::selectRaw('barang_id, SUM(jumlah) as qty_sold')
            ->groupBy('barang_id')
            ->orderByDesc('qty_sold')
            ->with('barang')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'penjualanHariIniCount',
            'penjualanHariIniTotal',
            'pembelianHariIniCount',
            'totalPelanggan',
            'nilaiStok',
            'labels',
            'values',
            'uangMasuk',
            'uangKeluar',
            'totalUangToko',
            'topBarang'
        ));
    }
}
