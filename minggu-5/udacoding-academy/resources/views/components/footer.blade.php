<footer class="footer">
  <div class="wrap footer-grid">
    <div>
      <p><strong>Udacoding Academy</strong> (Minggu 5 - Autentikasi, Role, Policy &amp; Panel)</p>
      <p>&copy; {{ date('Y') }} Afif Ananda Utama - Magang Udacoding Batch 15</p>
    </div>

    <nav class="footer-links" aria-label="Navigasi Footer">
      <a href="{{ route('beranda') }}">Beranda</a>
      <a href="{{ route('tentang') }}">Tentang</a>
      <a href="{{ route('kelas.index') }}">Program &amp; Kelas</a>
      <a href="{{ route('artikel.index') }}">Artikel</a>
      <a href="{{ route('kontak') }}">Kontak</a>
    </nav>
  </div>
</footer>
