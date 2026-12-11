<x-layout title="404 - Halaman Tidak Ditemukan">
  <section class="error-page">
    <p class="error-code">404</p>
    <h1>Halaman Tidak Ditemukan</h1>
    <p class="error-desc">
      Maaf, alamat URL yang kamu buka tidak terdaftar di rute Laravel atau data peserta yang dicari tidak tersedia.
    </p>
    <a href="{{ route('beranda') }}" class="btn">Kembali ke Beranda</a>
  </section>
</x-layout>
