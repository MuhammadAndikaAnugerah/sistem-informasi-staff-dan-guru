<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;

class JabatanController extends Controller
{
    public function index()
    {
        $jabatanList = Jabatan::paginate(10);
        $totalJabatan = Jabatan::count();

        return view('jabatan.index', compact('jabatanList', 'totalJabatan'));
    }

    public function create()
    {
        return view('jabatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:35|unique:jabatan,nama_jabatan',
            'keterangan'   => 'required|string|max:80',
            'status'       => 'required|in:Aktif,Tidak Aktif',
            'level'        => 'required|in:Kepala,Wakil,Staf',
        ]);

        Jabatan::create([
            'nama_jabatan' => $request->nama_jabatan,
            'keterangan'   => $request->keterangan,
            'status'       => $request->status,
            'level'        => $request->level,
        ]);

        return redirect()->route('jabatan.index')
            ->with('success', 'Data Jabatan berhasil ditambahkan.');
    }


    public function edit(Jabatan $jabatan)
    {
        return view('jabatan.edit', compact('jabatan'));
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $request->validate([
            'nama_jabatan' => 'required|string|max:35|unique:jabatan,nama_jabatan,' . $jabatan->id_jabatan . ',id_jabatan',
            'keterangan' => 'required|string|max:80',
            'status' => 'required|in:Aktif,Tidak Aktif',
            'level' => 'required|in:Kepala,Wakil,Staf',
        ]);

        $jabatan->update([
            'nama_jabatan' => $request->nama_jabatan,
            'keterangan' => $request->keterangan,
            'status' => $request->status,
            'level' => $request->level,
        ]);

        return redirect()->route('jabatan.index')->with('success', 'Data Jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan)
    {
        $jabatan->delete();

        return redirect()->route('jabatan.index')->with('success', 'Data Jabatan berhasil dihapus.');
    }
}
