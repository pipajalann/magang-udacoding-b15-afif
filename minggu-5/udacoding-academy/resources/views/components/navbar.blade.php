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
      <a href="{{ route('kelas.index') }}" class="nav-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}">Kelas</a>
      <a href="{{ route('artikel.index') }}" class="nav-link {{ request()->routeIs('artikel.*') ? 'active' : '' }}">Artikel</a>

      {{-- Menu khusus berdasarkan Gate / Role (@can) --}}
      @can('access-admin')
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.courses.index') }}" class="nav-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">Kelola Kelas</a>
        <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a>
      @endcan

      @can('access-mentor')
        <a href="{{ route('mentor.articles.index') }}" class="nav-link {{ request()->routeIs('mentor.articles.*') ? 'active' : '' }}">Artikel Saya</a>
        @if (auth()->user()->isMentor())
          <a href="{{ route('mentor.courses.index') }}" class="nav-link {{ request()->routeIs('mentor.courses.*') ? 'active' : '' }}">Kelas Saya</a>
        @endif
      @endcan

      @can('enroll-course')
        <a href="{{ route('peserta.kelas-saya') }}" class="nav-link {{ request()->routeIs('peserta.kelas-saya') ? 'active' : '' }}">Kelas Saya</a>
      @endcan

      @auth
        <a href="{{ route('profil.edit') }}" class="nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
          Profil ({{ ucfirst(auth()->user()->role) }})
        </a>
        <form method="POST" action="{{ route('logout') }}" class="inline-form">
          @csrf
          <button type="submit" class="btn btn-sm btn-danger">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
        <a href="{{ route('register') }}" class="btn btn-sm">Daftar</a>
      @endauth
    </nav>
  </div>
</header>
