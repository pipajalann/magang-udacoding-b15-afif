<x-layout :title="$course->judul">
  <section class="page-banner">
    <div class="wrap stack-sm">
      <span class="badge">{{ $course->category?->nama ?? 'Umum' }}</span>
      <h1>{{ $course->judul }}</h1>
      <div class="meta-row">
        <span>Level: {{ $course->level }}</span>
        <span>Mentor: {{ $course->mentor?->nama ?? 'Tim Mentor' }}</span>
        <span>Biaya: {{ $course->harga_rupiah }}</span>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      <div class="grid-2">
        <x-card badge="Detail Kelas">
          @if ($course->gambar)
            <img src="{{ asset('storage/' . $course->gambar) }}" alt="Gambar {{ $course->judul }}" class="course-cover" />
          @else
            <div class="course-cover-placeholder" aria-hidden="true">
              <span>{{ $course->category?->nama ?? 'Udacoding' }}</span>
              <small>Level: {{ $course->level }}</small>
            </div>
          @endif

          <h3>Deskripsi Program</h3>
          <div class="article-body">
            @foreach (explode("\n\n", $course->deskripsi) as $paragraf)
              <p class="muted">{{ $paragraf }}</p>
            @endforeach
          </div>

          @if ($course->tags->isNotEmpty())
            <div class="tag-list">
              @foreach ($course->tags as $tag)
                <span class="tag-pill">#{{ $tag->nama }}</span>
              @endforeach
            </div>
          @endif
        </x-card>

        <x-card badge="Informasi & Mentor" badgeClass="badge badge-teal">
          <h3>Mentor Pengajar</h3>
          <ul class="info-list">
            <li>Nama Mentor: {{ $course->mentor?->nama ?? 'Belum ditentukan' }}</li>
            <li>Spesialisasi: {{ $course->mentor?->spesialisasi ?? '-' }}</li>
            <li>Kategori: {{ $course->category?->nama ?? '-' }}</li>
            <li>Level: {{ $course->level }}</li>
            <li>Slug URL: {{ $course->slug }}</li>
          </ul>

          <p class="price">{{ $course->harga_rupiah }}</p>
          <div class="actions">
            <a href="{{ route('kontak') }}" class="btn">Daftar / Konsultasi</a>
            <a href="{{ route('kelas.index') }}" class="btn btn-soft">Kembali ke Katalog</a>
          </div>
        </x-card>
      </div>

      @if ($kelasTerkait->isNotEmpty())
        <div class="stack">
          <h2 class="section-title">Kelas Lain di Kategori {{ $course->category?->nama }}</h2>
          <div class="grid-3">
            @foreach ($kelasTerkait as $item)
              <x-kelas-card :course="$item" />
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </section>
</x-layout>
