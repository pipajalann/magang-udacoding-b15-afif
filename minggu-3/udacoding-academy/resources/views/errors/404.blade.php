<x-layout title="404 - Halaman Tidak Ditemukan">
  <section class="wrap error-box">
    <p class="error-code">404</p>
    <h1>Halaman Tidak Ditemukan</h1>
    <p class="muted">
      Maaf, halaman, kelas, atau artikel yang kamu cari tidak tersedia di Udacoding Academy.
    </p>
    <div class="actions">
      <a href="{{ route('beranda') }}" class="btn">Kembali ke Beranda</a>
      <a href="{{ route('kelas.index') }}" class="btn btn-soft">Lihat Program Kelas</a>
    </div>
  </section>
</x-layout>
