<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\View\View;

class ArtikelController extends Controller
{
    public function index(): View
    {
        $daftarArtikel = Artikel::all();

        return view('artikel.index', compact('daftarArtikel'));
    }

    public function show(string $slug): View
    {
        $artikel = Artikel::find($slug);

        if ($artikel === null) {
            abort(404);
        }

        return view('artikel.show', compact('artikel'));
    }
}
