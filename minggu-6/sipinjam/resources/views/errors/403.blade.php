<x-layout title="Akses Ditolak">
  <section class="section">
    <div class="wrap error-box">
      <div class="error-code">403</div>
      <h1>Akses Ditolak</h1>
      <p class="muted">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk membuka halaman ini.' }}</p>
      <a href="{{ route('home') }}" class="btn">Kembali ke Halaman Utama</a>
    </div>
  </section>
</x-layout>
