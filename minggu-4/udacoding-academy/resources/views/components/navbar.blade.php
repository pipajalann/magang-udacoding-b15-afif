<header class="navbar">
  <div class="wrap nav-bar">
    <a href="{{ route('beranda') }}" class="logo">Udacoding Academy</a>

    <input type="checkbox" id="nav-toggle" class="menu-toggle" aria-label="Buka menu navigasi" />
    <label for="nav-toggle" class="hamburger" aria-hidden="true">
      <span></span>
      <span></span>
      <span></span>
    </label>

    <nav class="nav-menu" aria-label="Navigasi Utama">
      <a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}">Beranda</a>
      <a href="{{ route('tentang') }}" class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang</a>
      <a href="{{ route('kelas.index') }}" class="nav-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}">Program &amp; Kelas</a>
      <a href="{{ route('artikel.index') }}" class="nav-link {{ request()->routeIs('artikel.*') ? 'active' : '' }}">Artikel</a>
      <a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak*') ? 'active' : '' }}">Kontak</a>
      <a href="{{ route('admin.courses.index') }}" class="nav-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">Admin Kelas</a>
    </nav>
  </div>
</header>
