<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::orderBy('nama_unit')->paginate(10);
        return view('unit.index', compact('units'));
    }

    public function create()
    {
        return view('unit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_unit' => 'required|string|max:20|unique:units,nama_unit',
            'keterangan' => 'nullable|string|max:20',
        ]);

        Unit::create($request->all());

        return redirect()
            ->route('unit.index')
            ->with('success', 'Unit berhasil ditambahkan');
    }

    public function edit(Unit $unit)
    {
        return view('unit.edit', compact('unit'));
    }

    public function update(Request $request, Unit $unit)
    {
        $request->validate([
            'nama_unit' => 'required|string|max:20|unique:units,nama_unit,' . $unit->id,
            'keterangan' => 'nullable|string|max:20',
        ]);

        $unit->update($request->all());

        return redirect()
            ->route('unit.index')
            ->with('success', 'Unit berhasil diperbarui');
    }

    public function destroy(Unit $unit)
    {
        // proteksi kalau unit sudah dipakai barang
        if ($unit->barangs()->count() > 0) {
            return back()->with('error', 'Unit tidak bisa dihapus karena sudah digunakan barang');
        }

        $unit->delete();

        return redirect()
            ->route('unit.index')
            ->with('success', 'Unit berhasil dihapus');
    }
}
