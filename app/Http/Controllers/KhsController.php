<?php

namespace App\Http\Controllers;

use App\Models\Khs;
use Illuminate\Http\Request;
use Symfony\Component\DomCrawler\Crawler;
use Barryvdh\DomPDF\Facade\Pdf;

class KhsController extends Controller
{
    /**
     * Display a listing of the KHS.
     */
    public function index()
    {
        $khsList = Khs::paginate(10);
        $totalData = Khs::count();
        $totalNIM = Khs::distinct('nim')->count('nim');
        $averageNilai = Khs::average('nilai');

        return view('khs.index', compact('khsList', 'totalData', 'totalNIM', 'averageNilai'));
    }

    /**
     * Show the form for creating a new KHS entry.
     */
    public function create()
    {
        return view('khs.create');
    }

    /**
     * Store a newly created KHS entry in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'html_file' => 'required|file|mimes:html,htm',
        ], [
            'html_file.required' => 'File HTML harus dipilih.',
            'html_file.mimes' => 'File harus berformat HTML atau HTM.',
        ]);

        try {
            $file = $request->file('html_file');
            $htmlContent = file_get_contents($file->getRealPath());

            // Parse HTML menggunakan Symfony DomCrawler
            $crawler = new Crawler($htmlContent);

            // Ambil data dari tabel HTML
            $rows = $crawler->filter('table tbody tr');

            $importedCount = 0;
            $errors = [];

            $rows->each(function (Crawler $node, $i) use (&$importedCount, &$errors) {
                try {
                    $cells = $node->filter('td');

                    if ($cells->count() >= 4) {
                        $nama = trim($cells->eq(0)->text());
                        $nim = trim($cells->eq(1)->text());
                        $mataKuliah = trim($cells->eq(2)->text());
                        $nilai = (float) trim($cells->eq(3)->text());

                        // Validasi data
                        if (!empty($nama) && !empty($nim) && !empty($mataKuliah) && $nilai >= 0 && $nilai <= 100) {
                            // Cek apakah data sudah ada
                            $existing = Khs::where('nim', $nim)
                                ->where('mata_kuliah', $mataKuliah)
                                ->first();

                            if (!$existing) {
                                Khs::create([
                                    'nama' => $nama,
                                    'nim' => $nim,
                                    'mata_kuliah' => $mataKuliah,
                                    'nilai' => $nilai,
                                ]);
                                $importedCount++;
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $errors[] = "Baris " . ($i + 1) . ": " . $e->getMessage();
                }
            });

            return redirect()->route('khs.index')->with('success', "$importedCount data KHS berhasil diimpor.");
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memproses file: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show the form for editing the specified KHS entry.
     */
    public function edit(Khs $kh)
    {
        return view('khs.edit', compact('kh'));
    }

    /**
     * Update the specified KHS entry in storage.
     */
    public function update(Request $request, Khs $kh)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|max:20|unique:khs,nim,' . $kh->id,
            'mata_kuliah' => 'required|string|max:100',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        $kh->update($request->all());

        return redirect()->route('khs.index')->with('success', 'Data KHS berhasil diperbarui.');
    }

    /**
     * Remove the specified KHS entry from storage.
     */
    public function destroy(Khs $kh)
    {
        $kh->delete();

        return redirect()->route('khs.index')->with('success', 'Data KHS berhasil dihapus.');
    }

    /**
     * Export KHS data to PDF.
     */
    public function cetak()
    {
        $khsList = Khs::all();

        $pdf = Pdf::loadView('khs.pdf', compact('khsList'))
            ->setPaper('a4')
            ->setOption('margin-top', 10)
            ->setOption('margin-bottom', 10);

        return $pdf->download('khs_' . date('Y-m-d_H-i-s') . '.pdf');
    }
}
