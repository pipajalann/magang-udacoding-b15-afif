<header class="navbar">
  <div class="wrap nav-bar">
    <a href="{{ route('beranda') }}" class="logo">Latihan Laravel - Minggu 3</a>
    <nav class="nav-links" aria-label="Navigasi Utama">
      <a href="{{ route('beranda') }}" class="btn {{ request()->routeIs('beranda') ? 'btn-active' : '' }}">Beranda</a>
      <a href="{{ route('latihan.peserta.index') }}" class="btn {{ request()->routeIs('latihan.peserta.*') ? 'btn-active' : '' }}">Peserta (Resource)</a>
      <a href="{{ route('latihan.sapa', ['nama' => 'Afif']) }}" class="btn {{ request()->routeIs('latihan.sapa') ? 'btn-active' : '' }}">Param Opsional</a>
      <a href="{{ route('latihan.kontak') }}" class="btn {{ request()->routeIs('latihan.kontak*') ? 'btn-active' : '' }}">Form POST</a>
      <a href="{{ url('/halaman-tidak-ada') }}" class="btn btn-muted">Tes 404</a>
    </nav>
  </div>
</header>
