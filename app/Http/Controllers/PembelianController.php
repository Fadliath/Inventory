<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\DetailPembelian;
use App\Models\Supplier;
use App\Models\Barang;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function index()
    {
        $pembelians = Pembelian::with(['supplier', 'user'])
            ->oldest()
            ->paginate(10);

        return view('pembelian.index', compact('pembelians'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('nama_supplier')->get();
        $barangs   = Barang::orderBy('nama_barang')->get();
        $units     = Unit::orderBy('nama_unit')->get();

        // =========================
        // PREVIEW KODE PEMBELIAN
        // Format: PByymmddNNN
        // =========================
        $tanggalDefault = old('tanggal', date('Y-m-d'));
        $prefix = 'PB' . date('ymd', strtotime($tanggalDefault));

        $last = Pembelian::where('kode_pembelian', 'like', $prefix . '%')
            ->orderBy('kode_pembelian', 'desc')
            ->first();

        $nextNumber = 1;
        if ($last && preg_match('/(\d+)$/', $last->kode_pembelian, $m)) {
            $nextNumber = intval($m[1]) + 1;
        }

        $kodePembelianPreview = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return view(
            'pembelian.create',
            compact('suppliers', 'barangs', 'units', 'kodePembelianPreview')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'tanggal'     => 'required|date',
            'barang_id.*' => 'required|exists:barangs,id',
            'unit_id.*'   => 'nullable|exists:units,id',
            'jumlah.*'    => 'required|integer|min:1',
            'harga.*'     => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {

            // =========================
            // GENERATE KODE PEMBELIAN
            // Format: PByymmddNNN
            // =========================
            $tanggalInput = $request->tanggal;
            $prefix = 'PB' . date('ymd', strtotime($tanggalInput));

            $last = Pembelian::lockForUpdate()
                ->where('kode_pembelian', 'like', $prefix . '%')
                ->orderBy('kode_pembelian', 'desc')
                ->first();

            $nextNumber = 1;
            if ($last && preg_match('/(\d+)$/', $last->kode_pembelian, $m)) {
                $nextNumber = intval($m[1]) + 1;
            }

            $kodePembelian = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            // =========================
            // SIMPAN PEMBELIAN
            // =========================
            $pembelian = Pembelian::create([
                'kode_pembelian' => $kodePembelian,
                'supplier_id'    => $request->supplier_id,
                'user_id'        => auth()->user()->id,
                'tanggal'        => $request->tanggal,
                'total'          => 0,
            ]);

            $total = 0;

            // =========================
            // DETAIL PEMBELIAN
            // =========================
            foreach ($request->barang_id as $i => $barangId) {

                $barang   = Barang::lockForUpdate()->findOrFail($barangId);
                $jumlah   = (int) $request->jumlah[$i];
                $harga    = (float) $request->harga[$i];
                $unitId   = $request->unit_id[$i] ?? null;
                $subtotal = $jumlah * $harga;

                DetailPembelian::create([
                    'pembelian_id' => $pembelian->id,
                    'barang_id'    => $barang->id,
                    'unit_id'      => $unitId,
                    'jumlah'       => $jumlah,
                    'harga'        => $harga,
                    'subtotal'     => $subtotal,
                ]);

                // stok bertambah
                $barang->increment('stok', $jumlah);

                $total += $subtotal;
            }

            $pembelian->update([
                'total' => $total
            ]);
        });

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Pembelian berhasil disimpan');
    }

    public function show(Pembelian $pembelian)
    {
        $pembelian->load('supplier', 'details.barang', 'details.unit', 'user');
        return view('pembelian.show', compact('pembelian'));
    }

    public function destroy(Pembelian $pembelian)
    {
        $pembelian->delete();

        return redirect()
            ->route('pembelian.index')
            ->with('success', 'Pembelian berhasil dihapus');
    }
}
