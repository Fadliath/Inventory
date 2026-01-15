<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Pelanggan;
use App\Models\Barang;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::with(['pelanggan', 'user'])
            ->oldest()
            ->paginate(10);

        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $barangs    = Barang::orderBy('nama_barang')->get();
        $units      = Unit::orderBy('nama_unit')->get();
        $pelanggans = Pelanggan::orderBy('nama_pelanggan')->get();

        // Preview kode berdasarkan tanggal default form (today)
        $tanggalDefault = old('tanggal', date('Y-m-d'));
        $kodePenjualanPreview = $this->generateKodePenjualan($tanggalDefault);

        return view('penjualan.create', compact('barangs', 'units', 'pelanggans', 'kodePenjualanPreview'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal'      => 'required|date',
            'barang_id.*'  => 'required|exists:barangs,id',
            'unit_id.*'    => 'nullable|exists:units,id',
            'jumlah.*'     => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {

            // =========================
            // GENERATE KODE TRANSAKSI aman: PJyymmddNNN
            // =========================
            $kodePenjualan = $this->generateKodePenjualan($request->tanggal);

            // =========================
            // PENJUALAN
            // =========================
            $penjualan = Penjualan::create([
                'kode_penjualan' => $kodePenjualan,
                'user_id'        => auth()->user()->id,
                'pelanggan_id'   => $request->pelanggan_id,
                'tanggal'        => $request->tanggal,
                'total'          => 0,
            ]);

            $total = 0;

            // =========================
            // DETAIL PENJUALAN
            // =========================
            foreach ($request->barang_id as $i => $barangId) {

                $barang   = Barang::lockForUpdate()->findOrFail($barangId);
                $jumlah   = (int) $request->jumlah[$i];
                $unitId   = $request->unit_id[$i] ?? null;
                $harga    = (float) $barang->harga_jual;
                $subtotal = $jumlah * $harga;

                if ($barang->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'stok' => "Stok tidak cukup untuk barang {$barang->nama_barang}"
                    ]);
                }

                DetailPenjualan::create([
                    'penjualan_id' => $penjualan->id,
                    'barang_id'    => $barang->id,
                    'unit_id'      => $unitId,
                    'jumlah'       => $jumlah,
                    'harga'        => $harga,
                    'subtotal'     => $subtotal,
                ]);

                $barang->decrement('stok', $jumlah);

                $total += $subtotal;
            }

            $penjualan->update([
                'total' => $total
            ]);
        });

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Penjualan berhasil disimpan');
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load('pelanggan', 'details.barang', 'details.unit', 'user');
        return view('penjualan.show', compact('penjualan'));
    }

    public function destroy(Penjualan $penjualan)
    {
        $penjualan->delete();

        return redirect()
            ->route('penjualan.index')
            ->with('success', 'Penjualan berhasil dihapus');
    }

    public function preview(Penjualan $penjualan)
    {
        $penjualan->load('pelanggan', 'details.barang', 'details.unit', 'user');
        return view('penjualan.nota', compact('penjualan'));
    }

    public function nota(Penjualan $penjualan)
    {
        $penjualan->load('pelanggan', 'details.barang', 'details.unit', 'user');

        $pdf = Pdf::loadView('penjualan.nota', compact('penjualan'));
        return $pdf->download('nota_penjualan_' . $penjualan->kode_penjualan . '.pdf');
    }

    /**
     * Generate kode penjualan aman: PJyymmddNNN
     * - Prefix hanya sekali: 'PJ' + tanggal yymmdd
     * - Nomor berurutan 3 digit berdasarkan prefix
     * - Lock untuk mencegah race condition
     */
    private function generateKodePenjualan(string $tanggal): string
    {
        $prefix = 'PJ' . date('ymd', strtotime($tanggal)); // PJyymmdd

        // Ambil kode terakhir untuk prefix ini
        $lastKode = Penjualan::lockForUpdate()
            ->where('kode_penjualan', 'like', $prefix . '%')
            ->orderBy('kode_penjualan', 'desc')
            ->value('kode_penjualan');

        $nextNumber = 1;

        if ($lastKode) {
            // Validasi pola yang benar: PJ + 6 digit tanggal + 3 digit nomor
            if (preg_match('/^PJ\d{6}(\d{3})$/', $lastKode, $m)) {
                $nextNumber = intval($m[1]) + 1;
            } else {
                // Fallback: ambil 3 digit terakhir jika pola tidak sesuai
                if (preg_match('/(\d{3})$/', $lastKode, $m)) {
                    $nextNumber = intval($m[1]) + 1;
                }
            }
        }

        $kode = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Guard: pastikan panjang tidak melebihi kolom (misal 20)
        // Format ini panjangnya 11, jadi aman. Kalau lebih, potong (defensif).
        if (strlen($kode) > 20) {
            $kode = substr($kode, 0, 20);
        }

        return $kode;
    }
}
