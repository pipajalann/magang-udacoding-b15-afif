<x-layout title="Beranda">
  <section class="hero">
    <div class="wrap stack">
      <span class="badge">Udacoding Academy - Minggu 5 (Auth, RBAC &amp; Panel Role)</span>
      <h1>Bangun Karier Teknologi Lewat Belajar Terstruktur &amp; Proyek Nyata</h1>
      <p class="lead">
        Kini dilengkapi autentikasi, hak akses berbasis peran (Admin, Mentor, Peserta),
        pendaftaran kelas, dan pengelolaan artikel mandiri.
      </p>
      <div class="actions">
        <a href="{{ route('kelas.index') }}" class="btn btn-light">Jelajahi Program</a>
        @can('access-admin')
          <a href="{{ route('admin.dashboard') }}" class="btn btn-ghost">Buka Dashboard Admin</a>
        @elseif (auth()->user()?->isMentor())
          <a href="{{ route('mentor.articles.index') }}" class="btn btn-ghost">Buka Panel Mentor</a>
        @elseif (auth()->user()?->isPeserta())
          <a href="{{ route('peserta.kelas-saya') }}" class="btn btn-ghost">Lihat Kelas Saya</a>
        @else
          <a href="{{ route('register') }}" class="btn btn-ghost">Daftar Akun Peserta</a>
        @endcan
      </div>
      <div class="hero-stats">
        <div><strong>{{ $totalKelas }}</strong><span>Kelas Aktif</span></div>
        <div><strong>{{ $totalKategori }}</strong><span>Kategori Belajar</span></div>
        <div><strong>{{ $totalMentor }}</strong><span>Mentor Praktisi</span></div>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="wrap stack">
      <div class="stack-sm">
        <h2 class="section-title">Kenapa Belajar di Udacoding Academy?</h2>
        <p class="muted">Empat keunggulan utama yang membuat proses belajarmu lebih terarah dan siap masuk industri.</p>
      </div>

      <div class="grid-4">
        @foreach ($keunggulan as $item)
          <x-card>
            <span class="step-num">{{ $item['angka'] }}</span>
            <h3>{{ $item['judul'] }}</h3>
            <p class="muted">{{ $item['ket'] }}</p>
          </x-card>
        @endforeach
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      <div class="row-between">
        <div class="stack-sm">
          <h2 class="section-title">3 Kelas Terbaru</h2>
          <p class="muted">Diambil langsung dari tabel <code>courses</code> dengan eager loading relasi kategori, mentor, dan tag.</p>
        </div>
        <a href="{{ route('kelas.index') }}" class="btn btn-soft">Lihat Semua Kelas</a>
      </div>

      <div class="grid-3">
        @forelse ($kelasUnggulan as $course)
          <x-kelas-card :course="$course" />
        @empty
          <x-card>
            <h3>Belum ada kelas</h3>
            <p class="muted">Jalankan <code>php artisan migrate:fresh --seed</code> untuk mengisi data awal.</p>
          </x-card>
        @endforelse
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="wrap">
      <div class="cta-box">
        <h2 class="section-title">Siap Memulai Perjalanan Coding Kamu?</h2>
        <p>Diskusikan jalur belajar yang paling pas dengan target kariermu bersama tim mentor kami sekarang juga.</p>
        <a href="{{ route('kontak') }}" class="btn">Hubungi Tim Academy</a>
      </div>
    </div>
  </section>
</x-layout>
