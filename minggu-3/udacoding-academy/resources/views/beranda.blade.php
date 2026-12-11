<x-layout title="Beranda">
  {{-- Hero Section --}}
  <section class="hero">
    <div class="wrap stack">
      <span class="badge">Udacoding Academy - Batch 15</span>
      <h1>Bangun Karier Teknologi Lewat Belajar Terstruktur &amp; Proyek Nyata</h1>
      <p class="lead">
        Mulai dari Web Development, Mobile Flutter, UI/UX Design, hingga AI &amp; Data
        bersama mentor praktisi dan kurikulum berbasis portofolio.
      </p>
      <div class="actions">
        <a href="{{ route('kelas.index') }}" class="btn btn-light">Jelajahi Program</a>
        <a href="{{ route('kontak') }}" class="btn btn-ghost">Konsultasi Gratis</a>
      </div>
    </div>
  </section>

  {{-- 4 Keunggulan --}}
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

  {{-- 3 Kelas Unggulan --}}
  <section class="section">
    <div class="wrap stack">
      <div class="row-between">
        <div class="stack-sm">
          <h2 class="section-title">3 Kelas Unggulan</h2>
          <p class="muted">Program paling diminati oleh peserta untuk membangun portofolio siap kerja.</p>
        </div>
        <a href="{{ route('kelas.index') }}" class="btn btn-soft">Lihat Semua Kelas</a>
      </div>

      <div class="grid-3">
        @foreach ($kelasUnggulan as $kelas)
          <x-kelas-card :kelas="$kelas" />
        @endforeach
      </div>
    </div>
  </section>

  {{-- Call To Action --}}
  <section class="section section-alt">
    <div class="wrap">
      <div class="cta-box">
        <h2 class="section-title">Siap Memulai Perjalanan Coding Kamu?</h2>
        <p>
          Diskusikan jalur belajar yang paling pas dengan target kariermu bersama tim mentor kami sekarang juga.
        </p>
        <a href="{{ route('kontak') }}" class="btn">Hubungi Tim Academy</a>
      </div>
    </div>
  </section>
</x-layout>
