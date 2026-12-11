<x-layout :title="$artikel['judul']">
  <section class="page-banner">
    <div class="wrap stack-sm">
      <span class="badge">{{ $artikel['kategori'] }}</span>
      <h1>{{ $artikel['judul'] }}</h1>
      <div class="meta-row">
        <span>Penulis: {{ $artikel['penulis'] }}</span>
        <span>{{ $artikel['tanggal'] }}</span>
        <span>{{ $artikel['waktu_baca'] }}</span>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      <article class="card article-body">
        @foreach ($artikel['isi'] as $paragraf)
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
