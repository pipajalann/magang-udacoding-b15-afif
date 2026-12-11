<x-layout title="Artikel">
  <section class="page-banner">
    <div class="wrap stack-sm">
      <span class="badge">Blog &amp; Wawasan</span>
      <h1>Artikel Belajar Web &amp; Teknologi</h1>
      <p class="muted">Kumpulan catatan dan panduan praktis dari perjalanan belajar di Udacoding Academy.</p>
    </div>
  </section>

  <section class="section">
    <div class="wrap grid-3">
      @foreach ($daftarArtikel as $artikel)
        <x-card :badge="$artikel['kategori']">
          <h3>{{ $artikel['judul'] }}</h3>
          <p class="muted">{{ $artikel['ringkasan'] }}</p>

          <div class="meta-row">
            <span>{{ $artikel['tanggal'] }}</span>
            <span>{{ $artikel['waktu_baca'] }}</span>
          </div>

          <div class="card-foot">
            <span class="muted">{{ $artikel['penulis'] }}</span>
            <a href="{{ route('artikel.show', $artikel['slug']) }}" class="btn">Baca Artikel</a>
          </div>
        </x-card>
      @endforeach
    </div>
  </section>
</x-layout>
