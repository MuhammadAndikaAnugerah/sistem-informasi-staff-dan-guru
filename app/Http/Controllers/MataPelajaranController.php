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
            'nama_mapel' => 'required|string|max:50|unique:mata_pelajaran,nama_mapel',
            'jumlah_jam' => 'required|integer|min:1|max:20',
            'status'     => 'required|in:Aktif,Tidak Aktif',
        ]);

        // SIMPAN DATA (MAPPING KE KOLOM DATABASE)
        MataPelajaran::create([
            'nama_mapel' => $request->nama_mapel,
            'jumlah_jam' => $request->jumlah_jam,
            'status'     => $request->status,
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
            'nama_mapel' => 'required|string|max:50|unique:mata_pelajaran,nama_mapel,' . $mataPelajaran->id_mapel . ',id_mapel',
            'jumlah_jam' => 'required|integer|min:1|max:20',
            'status'     => 'required|in:Aktif,Tidak Aktif',
        ]);

        // UPDATE DATA
        $mataPelajaran->update([
            'nama_mapel' => $request->nama_mapel,
            'jumlah_jam' => $request->jumlah_jam,
            'status'     => $request->status,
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
