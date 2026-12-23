<x-layout title="Artikel">
  <section class="page-banner">
    <div class="wrap stack-sm">
      <span class="badge">Blog &amp; Wawasan</span>
      <h1>Artikel Belajar Web &amp; Teknologi</h1>
      <p class="muted">Menampilkan artikel terbit dari tabel <code>articles</code> dengan eager loading penulis.</p>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      <div class="grid-3">
        @forelse ($daftarArtikel as $article)
          <x-card badge="Artikel">
            @if ($article->gambar)
              <img src="{{ asset('storage/' . $article->gambar) }}" alt="Sampul {{ $article->judul }}" class="course-cover" />
            @endif
            <h3>{{ $article->judul }}</h3>
            <p class="muted">{{ \Illuminate\Support\Str::limit($article->isi, 130) }}</p>

            <div class="meta-row">
              <span>{{ $article->published_at?->translatedFormat('d F Y') }}</span>
            </div>

            <div class="card-foot">
              <span class="muted">{{ $article->user?->name ?? 'Admin' }}</span>
              <a href="{{ route('artikel.show', $article) }}" class="btn btn-sm">Baca Artikel</a>
            </div>
          </x-card>
        @empty
          <x-card>
            <h3>Belum ada artikel</h3>
            <p class="muted">Jalankan seeder untuk mengisi artikel contoh.</p>
          </x-card>
        @endforelse
      </div>

      @include('partials.pagination', ['paginator' => $daftarArtikel])
    </div>
  </section>
</x-layout>
