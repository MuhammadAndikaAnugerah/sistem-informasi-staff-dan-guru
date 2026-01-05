<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mapelList  = MataPelajaran::paginate(10);
        $totalMapel = MataPelajaran::count();

        return view('mata-pelajaran.index', compact('mapelList', 'totalMapel'));
    }

    public function create()
    {
        return view('mata-pelajaran.create');
    }

    public function store(Request $request)
    {
        // VALIDASI (PAKAI LOWERCASE SESUAI FORM)
        $request->validate([
            'nama_mapel' => 'required|string|max:50|unique:mata_pelajaran,NAMA_MAPEL',
            'jumlah_jam' => 'required|integer|min:1|max:20',
            'status'     => 'required|in:Aktif,Tidak Aktif',
        ]);

        // GENERATE ID MANUAL
        $maxId = MataPelajaran::max('ID_MAPEL') ?? 0;

        // SIMPAN DATA (MAPPING KE KOLOM DATABASE)
        MataPelajaran::create([
            'ID_MAPEL'   => $maxId + 1,
            'NAMA_MAPEL' => $request->nama_mapel,
            'JUMLAH_JAM' => $request->jumlah_jam,
            'STATUS'     => $request->status,
        ]);

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Data Mata Pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mataPelajaran)
    {
        return view('mata-pelajaran.edit', compact('mataPelajaran'));
    }

    public function update(Request $request, MataPelajaran $mataPelajaran)
    {
        // VALIDASI
        $request->validate([
            'nama_mapel' => 'required|string|max:50|unique:mata_pelajaran,NAMA_MAPEL,' . $mataPelajaran->ID_MAPEL . ',ID_MAPEL',
            'jumlah_jam' => 'required|integer|min:1|max:20',
            'status'     => 'required|in:Aktif,Tidak Aktif',
        ]);

        // UPDATE DATA
        $mataPelajaran->update([
            'NAMA_MAPEL' => $request->nama_mapel,
            'JUMLAH_JAM' => $request->jumlah_jam,
            'STATUS'     => $request->status,
        ]);

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Data Mata Pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->delete();

        return redirect()->route('mata-pelajaran.index')
            ->with('success', 'Data Mata Pelajaran berhasil dihapus.');
    }
}
