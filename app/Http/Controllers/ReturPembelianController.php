<?php

namespace App\Http\Controllers;

use App\Models\ReturPembelian;
use App\Models\DetailReturPembelian;
use App\Models\Pembelian;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReturPembelianController extends Controller
{
    public function index()
    {
        $returs = ReturPembelian::with(['pembelian', 'supplier', 'user'])
            ->latest()
            ->paginate(10);

        return view('retur_pembelian.index', compact('returs'));
    }

    public function create()
    {
        // Ambil pembelian + detail barang
        $pembelians = Pembelian::with(['details.barang', 'supplier'])
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('retur_pembelian.create', compact('pembelians'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pembelian_id' => 'required|exists:pembelians,id',
            'tanggal'      => 'required|date',
            'alasan'       => 'nullable|string',
            'barang_id.*'  => 'required|exists:barangs,id',
            'jumlah.*'     => 'required|integer|min:0',
            'harga.*'      => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {

            // =========================
            // AMBIL PEMBELIAN (UNTUK SUPPLIER)
            // =========================
            $pembelian = Pembelian::with(['supplier', 'details'])
                ->lockForUpdate()
                ->findOrFail($request->pembelian_id);

            if (!$pembelian->supplier_id) {
                throw ValidationException::withMessages([
                    'pembelian_id' => 'Supplier pada pembelian tidak valid'
                ]);
            }

            // =========================
            // GENERATE KODE RETUR
            // =========================
            $prefix = 'RT' . date('ymd', strtotime($request->tanggal));

            $last = ReturPembelian::lockForUpdate()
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
            $retur = ReturPembelian::create([
                'kode_retur'   => $kodeRetur,
                'pembelian_id' => $pembelian->id,
                'supplier_id'  => $pembelian->supplier_id,
                'user_id'      => auth()->user()->id,
                'tanggal'      => $request->tanggal,
                'alasan'       => $request->alasan,
                'status'       => 'dikirim_ke_supplier',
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

                // pastikan barang ada di pembelian
                $detailPembelian = $pembelian->details
                    ->where('barang_id', $barangId)
                    ->first();

                if (!$detailPembelian) {
                    throw ValidationException::withMessages([
                        'barang_id' => 'Barang tidak terdaftar pada pembelian'
                    ]);
                }

                if ($jumlah > $detailPembelian->jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Jumlah retur melebihi jumlah pembelian'
                    ]);
                }

                DetailReturPembelian::create([
                    'retur_pembelian_id' => $retur->id,
                    'barang_id'          => $barangId,
                    'jumlah'             => $jumlah,
                    'harga'              => $harga,
                    'subtotal'           => $jumlah * $harga,
                ]);

                // stok dikurangi (barang dikirim kembali ke supplier)
                Barang::where('id', $barangId)->decrement('stok', $jumlah);

                $totalItem += $jumlah;
            }

            // cegah retur tanpa detail
            if ($totalItem <= 0) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Minimal satu barang harus diretur'
                ]);
            }
        });

        return redirect()
            ->route('retur-pembelian.index')
            ->with('success', 'Retur pembelian berhasil disimpan');
    }

    public function show(ReturPembelian $retur_pembelian)
    {
        // PENTING: load ulang relasi (fix data kosong)
        $retur_pembelian->load([
            'pembelian',
            'supplier',
            'details.barang',
            'user'
        ]);

        return view('retur_pembelian.show', [
            'retur' => $retur_pembelian
        ]);
    }

    /**
     * =========================
     * BARANG PENGGANTI DITERIMA
     * =========================
     */
    public function barangPengganti(ReturPembelian $retur)
    {
        if ($retur->status !== 'dikirim_ke_supplier') {
            return back()->with('error', 'Status retur tidak valid');
        }

        DB::transaction(function () use ($retur) {

            foreach ($retur->details as $detail) {
                Barang::where('id', $detail->barang_id)
                    ->increment('stok', $detail->jumlah);
            }

            $retur->update([
                'status' => 'selesai'
            ]);
        });

        return back()->with('success', 'Barang pengganti diterima, stok diperbarui');
    }

    public function destroy(ReturPembelian $retur)
    {
        $retur->delete();

        return redirect()
            ->route('retur-pembelian.index')
            ->with('success', 'Retur pembelian berhasil dihapus');
    }
}
