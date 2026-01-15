<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with(['kategori','unit']);

        // Pencarian nama/kode
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($qwhere) use ($q) {
                $qwhere->where('nama_barang','like',"%{$q}%")
                       ->orWhere('kode','like',"%{$q}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id',$request->kategori_id);
        }

        $barangs = $query->orderBy('nama_barang')->paginate(5)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('barang.index', compact('barangs','kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $units = Unit::orderBy('nama_unit')->get();
        return view('barang.create', compact('kategoris','units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:50', // 🔹 sesuai migrasi
            'kategori_id' => 'required|exists:kategoris,id',
            'unit_id'     => 'required|exists:units,id',
            'harga_modal' => 'required|numeric|min:0',
            'harga_jual'  => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
        ]);

        DB::transaction(function() use ($validated) {
            $kategori = Kategori::find($validated['kategori_id']);
            $prefix = strtoupper(substr($kategori->nama_kategori, 0, 3)); // 🔹 fix: gunakan nama_kategori

            $last = Barang::where('kategori_id', $kategori->id)
                          ->where('kode', 'like', $prefix.'-%')
                          ->orderBy('id', 'desc')
                          ->first();

            $nextNumber = 1;
            if ($last && preg_match('/-(\d+)$/', $last->kode, $m)) {
                $nextNumber = intval($m[1]) + 1;
            }

            $kode = $prefix.'-'.str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

            Barang::create([
                'kode'        => $kode,
                'nama_barang' => $validated['nama_barang'],
                'kategori_id' => $validated['kategori_id'],
                'unit_id'     => $validated['unit_id'],
                'harga_modal' => $validated['harga_modal'],
                'harga_jual'  => $validated['harga_jual'],
                'stok'        => $validated['stok'],
            ]);
        });

        return redirect()->route('barang.index')->with('success','Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $units = Unit::orderBy('nama_unit')->get();
        return view('barang.edit', compact('barang','kategoris','units'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:50', // 🔹 sesuai migrasi
            'kategori_id' => 'required|exists:kategoris,id',
            'unit_id'     => 'required|exists:units,id',
            'harga_modal' => 'required|numeric|min:0',
            'harga_jual'  => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')->with('success','Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success','Barang berhasil dihapus.');
    }
}
