<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function index(Request $request): View
    {
        $kategoriAktif  = (string) $request->query('kategori', '');
        $daftarKategori = Kelas::daftarKategori();

        // Jika query string kategori tidak valid, tampilkan semua kelas
        if ($kategoriAktif !== '' && !array_key_exists($kategoriAktif, $daftarKategori)) {
            $kategoriAktif = '';
        }

        $daftarKelas = Kelas::byKategori($kategoriAktif);

        return view('kelas.index', compact('daftarKelas', 'daftarKategori', 'kategoriAktif'));
    }

    public function show(string $slug): View
    {
        $kelas = Kelas::find($slug);

        if ($kelas === null) {
            abort(404);
        }

        return view('kelas.show', compact('kelas'));
    }
}
