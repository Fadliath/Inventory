<?php

namespace App\Http\Controllers;

use App\Models\ReturPenjualan;
use App\Models\DetailReturPenjualan;
use App\Models\Penjualan;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturPenjualanController extends Controller
{
    public function index()
    {
        $returs = ReturPenjualan::with(['penjualan', 'pelanggan', 'user'])
            ->latest()
            ->paginate(10);

        return view('retur_penjualan.index', compact('returs'));
    }

    public function create()
    {
        $penjualans = Penjualan::with(['details.barang', 'pelanggan'])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('retur_penjualan.create', compact('penjualans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penjualan_id' => 'required|exists:penjualans,id',
            'tanggal'      => 'required|date',
            'alasan'       => 'nullable|string',
            'barang_id.*'  => 'required|exists:barangs,id',
            'jumlah.*'     => 'required|integer|min:0',
            'harga.*'      => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {

            // =========================
            // AMBIL PENJUALAN
            // =========================
            $penjualan = Penjualan::with(['details'])
                ->lockForUpdate()
                ->findOrFail($request->penjualan_id);

            // =========================
            // GENERATE KODE RETUR
            // =========================
            $prefix = 'RJ' . date('ymd', strtotime($request->tanggal));

            $last = ReturPenjualan::lockForUpdate()
                ->where('kode_retur', 'like', $prefix . '%')
                ->orderBy('kode_retur', 'desc')
                ->first();

            $next = 1;
            if ($last && preg_match('/(\d+)$/', $last->kode_retur, $m)) {
                $next = (int) $m[1] + 1;
            }

            $kodeRetur = $prefix . str_pad($next, 3, '0', STR_PAD_LEFT);

            // =========================
            // HEADER RETUR
            // =========================
            $retur = ReturPenjualan::create([
                'kode_retur'   => $kodeRetur,
                'penjualan_id' => $penjualan->id,
                'pelanggan_id' => $penjualan->pelanggan_id,
                'user_id'      => auth()->id(),
                'tanggal'      => $request->tanggal,
                'alasan'       => $request->alasan,
                'status'       => 'diproses',
            ]);

            $totalItem = 0;

            // =========================
            // DETAIL RETUR
            // =========================
            foreach ($request->barang_id as $i => $barangId) {

                $jumlah = (int) $request->jumlah[$i];
                $harga  = (float) $request->harga[$i];

                if ($jumlah <= 0) {
                    continue;
                }

                $detailPenjualan = $penjualan->details
                    ->where('barang_id', $barangId)
                    ->first();

                if (!$detailPenjualan) {
                    throw ValidationException::withMessages([
                        'barang_id' => 'Barang tidak terdaftar pada penjualan'
                    ]);
                }

                if ($jumlah > $detailPenjualan->jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Jumlah retur melebihi penjualan'
                    ]);
                }

                DetailReturPenjualan::create([
                    'retur_penjualan_id' => $retur->id,
                    'barang_id'          => $barangId,
                    'jumlah'             => $jumlah,
                    'harga'              => $harga,
                    'subtotal'           => $jumlah * $harga,
                ]);

                // ✅ STOK BERTAMBAH SAAT RETUR DIBUAT
                Barang::where('id', $barangId)->increment('stok', $jumlah);

                $totalItem += $jumlah;
            }

            if ($totalItem <= 0) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Minimal satu barang harus diretur'
                ]);
            }
        });

        return redirect()
            ->route('retur-penjualan.index')
            ->with('success', 'Retur penjualan berhasil disimpan');
    }

    public function show(ReturPenjualan $retur)
    {
        $retur->load([
            'penjualan',
            'pelanggan',
            'details.barang',
            'user'
        ]);

        return view('retur_penjualan.show', compact('retur'));
    }

    /**
     * =========================
     * SELESAIKAN RETUR
     * =========================
     */
    public function selesai(ReturPenjualan $retur_penjualan)
    {
        if ($retur_penjualan->status !== 'diproses') {
            return back()->with('error', 'Status retur tidak valid');
        }

        DB::transaction(function () use ($retur_penjualan) {

            $retur_penjualan->load('details.barang');

            foreach ($retur_penjualan->details as $detail) {

                // ⛔ STOK DIKURANGI LAGI SAAT SELESAI
                $detail->barang->decrement('stok', $detail->jumlah);
            }

            $retur_penjualan->update([
                'status' => 'selesai'
            ]);
        });

        return back()->with('success', 'Retur penjualan berhasil diselesaikan');
    }

    public function destroy(ReturPenjualan $retur)
    {
        $retur->delete();

        return redirect()
            ->route('retur-penjualan.index')
            ->with('success', 'Retur penjualan berhasil dihapus');
    }
}
