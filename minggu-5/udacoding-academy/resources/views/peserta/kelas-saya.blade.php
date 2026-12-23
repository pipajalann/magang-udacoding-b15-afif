<x-layout title="Kelas Saya">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge badge-teal">Panel Peserta</span>
        <h1>Kelas Saya</h1>
        <p class="muted">Daftar kelas yang sudah kamu ikuti melalui tabel relasi <code>enrollments</code>.</p>
      </div>
      <a href="{{ route('kelas.index') }}" class="btn">Cari Kelas Lain</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <div class="grid-3">
        @forelse ($courses as $course)
          <x-card :badge="$course->category?->nama ?? 'Umum'">
            @if ($course->gambar)
              <img src="{{ asset('storage/' . $course->gambar) }}" alt="Gambar {{ $course->judul }}" class="course-cover" />
            @else
              <div class="course-cover-placeholder" aria-hidden="true">
                <span>{{ $course->category?->nama ?? 'Udacoding' }}</span>
                <small>Level: {{ $course->level }}</small>
              </div>
            @endif

            <h3>{{ $course->judul }}</h3>
            <div class="meta-row">
              <span>Mentor: {{ $course->mentor?->nama ?? 'Tim Mentor' }}</span>
              <span>Terdaftar: {{ \Carbon\Carbon::parse($course->pivot->enrolled_at)->format('d M Y') }}</span>
            </div>

            <div class="card-foot">
              <a href="{{ route('kelas.show', $course) }}" class="btn btn-sm">Buka Kelas</a>
              <form
                method="POST"
                action="{{ route('peserta.batal', $course) }}"
                class="inline-form"
                onsubmit="return confirm('Batalkan pendaftaran di kelas {{ $course->judul }}?');"
              >
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-soft">Batal Daftar</button>
              </form>
            </div>
          </x-card>
        @empty
          <x-card>
            <h3>Kamu belum mendaftar ke kelas mana pun</h3>
            <p class="muted">Jelajahi katalog kelas lalu klik "Daftar Kelas Ini" untuk mulai belajar.</p>
            <a href="{{ route('kelas.index') }}" class="btn btn-sm">Lihat Katalog Kelas</a>
          </x-card>
        @endforelse
      </div>

      @include('partials.pagination', ['paginator' => $courses])
    </div>
  </section>
</x-layout>
