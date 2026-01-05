<?php

namespace App\Http\Controllers;

use App\Models\UnitKerja;
use Illuminate\Http\Request;

class UnitKerjaController extends Controller
{
    public function index()
    {
        $unitList  = UnitKerja::paginate(10);
        $totalUnit = UnitKerja::count();

        return view('unit-kerja.index', compact('unitList', 'totalUnit'));
    }

    public function create()
    {
        return view('unit-kerja.create');
    }

    public function store(Request $request)
    {
        // VALIDASI (PAKAI LOWERCASE SESUAI FORM)
        $request->validate([
            'nama_unit'  => 'required|string|max:50|unique:unit_kerja,nama_unit',
            'lokasi'     => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:80',
        ]);

        // SIMPAN DATA (MAPPING KE KOLOM DATABASE)
        UnitKerja::create([
            'nama_unit'  => $request->nama_unit,
            'lokasi'     => $request->lokasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('unit-kerja.index')
            ->with('success', 'Data Unit Kerja berhasil ditambahkan.');
    }

    public function edit(UnitKerja $unitKerja)
    {
        return view('unit-kerja.edit', compact('unitKerja'));
    }

    public function update(Request $request, UnitKerja $unitKerja)
    {
        // VALIDASI
        $request->validate([
            'nama_unit'  => 'required|string|max:50|unique:unit_kerja,nama_unit,' . $unitKerja->id_unit . ',id_unit',
            'lokasi'     => 'required|string|max:50',
            'keterangan' => 'nullable|string|max:80',
        ]);

        // UPDATE DATA
        $unitKerja->update([
            'nama_unit'  => $request->nama_unit,
            'lokasi'     => $request->lokasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('unit-kerja.index')
            ->with('success', 'Data Unit Kerja berhasil diperbarui.');
    }

    public function destroy(UnitKerja $unitKerja)
    {
        $unitKerja->delete();

        return redirect()->route('unit-kerja.index')
            ->with('success', 'Data Unit Kerja berhasil dihapus.');
    }
}
