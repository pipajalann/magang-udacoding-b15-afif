<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\View\View;

class ArtikelController extends Controller
{
    public function index(): View
    {
        $daftarArtikel = Article::published()
            ->with('user')
            ->latest('published_at')
            ->paginate(6);

        return view('artikel.index', compact('daftarArtikel'));
    }

    /**
     * Route Model Binding otomatis mencari Article berdasarkan slug.
     */
    public function show(Article $article): View
    {
        if ($article->published_at === null || $article->published_at->isFuture()) {
            abort(404);
        }

        $article->load('user');

        return view('artikel.show', compact('article'));
    }
}
