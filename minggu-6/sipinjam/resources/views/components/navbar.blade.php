<header class="navbar">
  <div class="wrap nav-bar">
    <a href="{{ route('home') }}" class="logo">
      SIPINJAM
      <span class="logo-tag">Udacoding</span>
    </a>

    <input type="checkbox" id="menu-toggle" class="menu-toggle" />
    <label for="menu-toggle" class="hamburger" aria-label="Buka menu">
      <span></span><span></span><span></span>
    </label>

    <nav class="nav-menu">
      @auth
        @if (auth()->user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
          <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Kategori</a>
          <a href="{{ route('admin.items.index') }}" class="nav-link {{ request()->routeIs('admin.items.*') ? 'active' : '' }}">Barang</a>
          <a href="{{ route('admin.loans.index') }}" class="nav-link {{ request()->routeIs('admin.loans.*') ? 'active' : '' }}">Peminjaman</a>
          <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">Laporan</a>
        @else
          <a href="{{ route('borrower.catalog') }}" class="nav-link {{ request()->routeIs('borrower.catalog') ? 'active' : '' }}">Katalog Barang</a>
          <a href="{{ route('borrower.loans.create') }}" class="nav-link {{ request()->routeIs('borrower.loans.create') ? 'active' : '' }}">Ajukan Pinjam</a>
          <a href="{{ route('borrower.loans.index') }}" class="nav-link {{ request()->routeIs('borrower.loans.index', 'borrower.loans.show') ? 'active' : '' }}">Riwayat Saya</a>
        @endif

        <span class="nav-user">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>

        <form method="POST" action="{{ route('logout') }}" class="inline-form">
          @csrf
          <button type="submit" class="btn btn-sm btn-soft">Keluar</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">Masuk</a>
        <a href="{{ route('register') }}" class="btn btn-sm">Daftar Staf</a>
      @endauth
    </nav>
  </div>
</header>
