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
        $guruAktif = Guru::where('status', 'Aktif')->count();
        $jabatanOptions = Jabatan::where('status', 'Aktif')->get();
        $unitOptions = UnitKerja::all();

        return view('guru.index', compact('guruList', 'totalGuru', 'guruAktif', 'jabatanOptions', 'unitOptions'));
    }

    public function create()
    {
        // Default to guru
        return $this->createGuru();
    }

    public function createGuru()
    {
        $jabatanOptions = Jabatan::where('status', 'Aktif')->get();
        $unitOptions = UnitKerja::all();
        $type = 'guru';

        return view('guru.create', compact('jabatanOptions', 'unitOptions', 'type'));
    }

    public function createStaff()
    {
        $jabatanOptions = Jabatan::where('status', 'Aktif')->get();
        $unitOptions = UnitKerja::all();
        $type = 'staff';

        return view('guru.create-staff', compact('jabatanOptions', 'unitOptions', 'type'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|max:30|unique:guru,nip',
            'nama' => 'required|string|max:65',
            'id_jabatan' => 'nullable|exists:jabatan,id_jabatan',
            'id_unit' => 'nullable|exists:unit_kerja,id_unit',
            'status' => 'required|in:Aktif,Tidak Aktif,Cuti,Pensiun,PNS,Honor',
            'no_hp' => 'required|string|max:20',
        ]);

        // Auto-generate id_guru
        $maxId = Guru::max('id_guru') ?? 100;

        Guru::create([
            'id_guru' => $maxId + 1,
            'nip' => $request->nip,
            'nama' => $request->nama,
            'id_jabatan' => $request->id_jabatan,
            'id_unit' => $request->id_unit,
            'status' => $request->status,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil ditambahkan.');
    }

    public function edit(Guru $guru)
    {
        $jabatanOptions = Jabatan::where('status', 'Aktif')->get();
        $unitOptions = UnitKerja::all();

        return view('guru.edit', compact('guru', 'jabatanOptions', 'unitOptions'));
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nip' => 'required|string|max:30|unique:guru,nip,' . $guru->id_guru . ',id_guru',
            'nama' => 'required|string|max:65',
            'id_jabatan' => 'nullable|exists:jabatan,id_jabatan',
            'id_unit' => 'nullable|exists:unit_kerja,id_unit',
            'status' => 'required|in:Aktif,Tidak Aktif,Cuti,Pensiun,PNS,Honor',
            'no_hp' => 'required|string|max:20',
        ]);

        $guru->update([
            'nip' => $request->nip,
            'nama' => $request->nama,
            'id_jabatan' => $request->id_jabatan,
            'id_unit' => $request->id_unit,
            'status' => $request->status,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil diperbarui.');
    }

    public function storeStaff(Request $request)
    {
        $request->validate([
            'nip' => 'required|string|max:30|unique:guru,nip',
            'nama' => 'required|string|max:65',
            'id_jabatan' => 'nullable|exists:jabatan,id_jabatan',
            'id_unit' => 'nullable|exists:unit_kerja,id_unit',
            'status' => 'required|in:Aktif,Tidak Aktif,Cuti,Pensiun,PNS,Honor',
            'no_hp' => 'required|string|max:20',
        ]);

        // Auto-generate id_guru
        $maxId = Guru::max('id_guru') ?? 100;

        Guru::create([
            'id_guru' => $maxId + 1,
            'nip' => $request->nip,
            'nama' => $request->nama,
            'id_jabatan' => $request->id_jabatan,
            'id_unit' => $request->id_unit,
            'status' => $request->status,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('guru.index')->with('success', 'Data Staff berhasil ditambahkan.');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();

        return redirect()->route('guru.index')->with('success', 'Data Guru berhasil dihapus.');
    }
}
