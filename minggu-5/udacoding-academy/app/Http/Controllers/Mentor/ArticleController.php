<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * CRUD Artikel khusus Mentor (dan Admin) untuk mengelola artikel miliknya sendiri + upload gambar sampul.
 */
class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $articles = Article::with('user')
            ->when(!$user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->latest()
            ->paginate(10);

        return view('mentor.articles.index', compact('articles'));
    }

    public function create(): View
    {
        Gate::authorize('create', Article::class);

        return view('mentor.articles.create');
    }

    public function store(StoreArticleRequest $request): RedirectResponse
    {
        Gate::authorize('create', Article::class);

        $validated  = $request->validated();
        $pathGambar = null;

        if ($request->hasFile('gambar')) {
            $file       = $request->file('gambar');
            $namaAcak   = 'artikel_' . Str::random(20) . '.' . $file->extension();
            $pathGambar = $file->storeAs('articles', $namaAcak, 'public');
        }

        $article = Article::create([
            'user_id'      => $request->user()->id,
            'judul'        => $validated['judul'],
            'slug'         => Article::buatSlugUnik($validated['judul']),
            'isi'          => $validated['isi'],
            'gambar'       => $pathGambar,
            'published_at' => $request->boolean('is_published') ? now() : null,
        ]);

        return redirect()
            ->route('mentor.articles.index')
            ->with('sukses', "Artikel \"{$article->judul}\" berhasil dibuat.");
    }

    public function edit(Article $article): View
    {
        Gate::authorize('update', $article);

        return view('mentor.articles.edit', compact('article'));
    }

    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        Gate::authorize('update', $article);

        $validated  = $request->validated();
        $pathGambar = $article->gambar;

        if ($request->hasFile('gambar')) {
            if ($article->gambar && Storage::disk('public')->exists($article->gambar)) {
                Storage::disk('public')->delete($article->gambar);
            }
            $file       = $request->file('gambar');
            $namaAcak   = 'artikel_' . Str::random(20) . '.' . $file->extension();
            $pathGambar = $file->storeAs('articles', $namaAcak, 'public');
        }

        $slugBaru = $article->judul !== $validated['judul']
            ? Article::buatSlugUnik($validated['judul'], $article->id)
            : $article->slug;

        $article->update([
            'judul'        => $validated['judul'],
            'slug'         => $slugBaru,
            'isi'          => $validated['isi'],
            'gambar'       => $pathGambar,
            'published_at' => $request->boolean('is_published') ? ($article->published_at ?? now()) : null,
        ]);

        return redirect()
            ->route('mentor.articles.index')
            ->with('sukses', "Artikel \"{$article->judul}\" berhasil diperbarui.");
    }

    public function destroy(Article $article): RedirectResponse
    {
        Gate::authorize('delete', $article);

        $judul = $article->judul;
        if ($article->gambar && Storage::disk('public')->exists($article->gambar)) {
            Storage::disk('public')->delete($article->gambar);
        }
        $article->delete();

        return redirect()
            ->route('mentor.articles.index')
            ->with('sukses', "Artikel \"{$judul}\" berhasil dihapus.");
    }
}
