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
        'nama_jabatan' => 'required|string|max:35|unique:jabatan,NAMA_JABATAN',
        'keterangan'   => 'required|string|max:80',
        'status'       => 'required|in:Aktif,Tidak Aktif',
        'level'        => 'required|in:Kepala,Wakil,Staf',
    ]);

    $maxId = Jabatan::max('ID_JABATAN') ?? 0;

    Jabatan::create([
        'ID_JABATAN'   => $maxId + 1,
        'NAMA_JABATAN' => $request->nama_jabatan,
        'KETERANGAN'   => $request->keterangan,
        'STATUS'       => $request->status,
        'LEVEL'        => $request->level,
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
            'NAMA_JABATAN' => 'required|string|max:35|unique:jabatan,NAMA_JABATAN,' . $jabatan->ID_JABATAN . ',ID_JABATAN',
            'KETERANGAN' => 'required|string|max:80',
            'STATUS' => 'required|in:Aktif,Tidak Aktif',
            'LEVEL' => 'required|in:Kepala,Wakil,Staf',
        ]);

        $jabatan->update($request->all());

        return redirect()->route('jabatan.index')->with('success', 'Data Jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan)
    {
        $jabatan->delete();

        return redirect()->route('jabatan.index')->with('success', 'Data Jabatan berhasil dihapus.');
    }
}
