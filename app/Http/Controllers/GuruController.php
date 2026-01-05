<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jabatan;
use App\Models\UnitKerja;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function index()
    {
        $guruList = Guru::with(['jabatan', 'unitKerja'])->paginate(10);
        $totalGuru = Guru::count();
        $guruAktif = Guru::where('STATUS', 'Aktif')->count();
        $jabatanOptions = Jabatan::where('STATUS', 'Aktif')->get();
        $unitOptions = UnitKerja::all();

        return view('guru.index', compact('guruList', 'totalGuru', 'guruAktif', 'jabatanOptions', 'unitOptions'));
    }

    public function create()
    {
        $jabatanOptions = Jabatan::where('STATUS', 'Aktif')->get();
        $unitOptions = UnitKerja::all();

        return view('guru.create', compact('jabatanOptions', 'unitOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'NIP' => 'required|string|max:30|unique:guru,NIP',
            'NAMA' => 'required|string|max:65',
            'ID_JABATAN' => 'nullable|exists:jabatan,ID_JABATAN',
            'ID_UNIT' => 'nullable|exists:unit_kerja,ID_UNIT',
            'STATUS' => 'required|in:Aktif,Tidak Aktif,Cuti,Pensiun,PNS,Honor',
            'NO_HP' => 'required|string|max:20',
        ]);

        $data = $request->all();
        // Auto-generate ID_GURU
        $maxId = Guru::max('ID_GURU') ?? 100;
        $data['ID_GURU'] = $maxId + 1;

        Guru::create($data);

        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil ditambahkan.');
    }

    public function edit(Guru $guru)
    {
        $jabatanOptions = Jabatan::where('STATUS', 'Aktif')->get();
        $unitOptions = UnitKerja::all();

        return view('guru.edit', compact('guru', 'jabatanOptions', 'unitOptions'));
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'NIP' => 'required|string|max:30|unique:guru,NIP,' . $guru->ID_GURU . ',ID_GURU',
            'NAMA' => 'required|string|max:65',
            'ID_JABATAN' => 'nullable|exists:jabatan,ID_JABATAN',
            'ID_UNIT' => 'nullable|exists:unit_kerja,ID_UNIT',
            'STATUS' => 'required|in:Aktif,Tidak Aktif,Cuti,Pensiun,PNS,Honor',
            'NO_HP' => 'required|string|max:20',
        ]);

        $guru->update($request->all());

        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil diperbarui.');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();

        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil dihapus.');
    }
}
