<x-layout title="403 - Akses Ditolak">
  <section class="wrap error-box">
    <p class="error-code">403</p>
    <h1>Akses Ditolak</h1>
    <p class="muted">
      Maaf, kamu tidak memiliki hak akses untuk membuka halaman atau melakukan tindakan ini.
      @auth
        (Role kamu saat ini: <strong>{{ strtoupper(auth()->user()->role) }}</strong>).
      @endauth
    </p>
    <div class="actions">
      <a href="{{ route('beranda') }}" class="btn">Kembali ke Beranda</a>
      <a href="{{ route('kelas.index') }}" class="btn btn-soft">Lihat Program Kelas</a>
    </div>
  </section>
</x-layout>
