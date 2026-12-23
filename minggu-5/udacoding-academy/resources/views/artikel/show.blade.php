<x-layout :title="$article->judul">
  <section class="page-banner">
    <div class="wrap stack-sm">
      <span class="badge">Artikel</span>
      <h1>{{ $article->judul }}</h1>
      <div class="meta-row">
        <span>Penulis: {{ $article->user?->name ?? 'Admin' }}</span>
        <span>Terbit: {{ $article->published_at?->translatedFormat('d F Y') }}</span>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      <article class="card article-body">
        @if ($article->gambar)
          <img src="{{ asset('storage/' . $article->gambar) }}" alt="Sampul {{ $article->judul }}" class="course-cover" />
        @endif
        @foreach (explode("\n\n", $article->isi) as $paragraf)
          <p>{{ $paragraf }}</p>
        @endforeach
      </article>

      <div class="actions">
        <a href="{{ route('artikel.index') }}" class="btn btn-soft">Kembali ke Daftar Artikel</a>
        <a href="{{ route('kelas.index') }}" class="btn">Lihat Program Kelas</a>
      </div>
    </div>
  </section>
</x-layout>
