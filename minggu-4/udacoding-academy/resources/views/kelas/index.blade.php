<x-layout title="Program & Kelas">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge">Katalog Database MySQL</span>
        <h1>Program &amp; Kelas Udacoding Academy</h1>
        <p class="muted">Menampilkan kelas terbit dari database dengan filter kategori, pencarian, dan pagination Eloquent.</p>
      </div>
      <div class="actions">
        @if ($modeN1)
          <a href="{{ route('kelas.index', ['kategori' => $kategoriAktif ?: null, 'cari' => $cari ?: null]) }}" class="btn btn-teal btn-sm">
            Aktifkan Eager Loading (Cepat)
          </a>
        @else
          <a href="{{ route('kelas.index', ['kategori' => $kategoriAktif ?: null, 'cari' => $cari ?: null, 'mode' => 'n1']) }}" class="btn btn-soft btn-sm">
            Demo N+1 Query (Debugbar)
          </a>
        @endif
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @if ($modeN1)
        <div class="alert alert-info" role="alert">
          <strong>Mode Demo N+1 Aktif (tanpa eager loading):</strong> Lihat tab Queries di Laravel Debugbar, lalu klik tombol "Aktifkan Eager Loading" untuk membandingkan jumlah query-nya.
        </div>
      @endif

      {{-- Pencarian & Filter Kategori --}}
      <form method="GET" action="{{ route('kelas.index') }}" class="card filter-bar">
        <div class="field">
          <label for="cari">Cari Judul atau Deskripsi Kelas</label>
          <input type="text" id="cari" name="cari" value="{{ $cari }}" placeholder="Contoh: Laravel, Flutter, Figma..." />
        </div>
        <div class="field">
          <label for="kategori">Kategori</label>
          <select id="kategori" name="kategori">
            <option value="">Semua Kategori</option>
            @foreach ($daftarKategori as $kat)
              <option value="{{ $kat->slug }}" {{ $kategoriAktif === $kat->slug ? 'selected' : '' }}>
                {{ $kat->nama }} ({{ $kat->courses_count }})
              </option>
            @endforeach
          </select>
        </div>
        <div class="actions">
          <button type="submit" class="btn">Cari</button>
          @if ($cari !== '' || $kategoriAktif !== '')
            <a href="{{ route('kelas.index') }}" class="btn btn-soft">Reset</a>
          @endif
        </div>
      </form>

      {{-- Tombol Cepat Filter Kategori (withCount) --}}
      <div class="actions" role="navigation" aria-label="Filter Kategori Kelas">
        <a href="{{ route('kelas.index') }}" class="btn btn-sm {{ $kategoriAktif === '' ? 'btn-active' : 'btn-soft' }}">
          Semua
        </a>
        @foreach ($daftarKategori as $kat)
          <a
            href="{{ route('kelas.index', ['kategori' => $kat->slug]) }}"
            class="btn btn-sm {{ $kategoriAktif === $kat->slug ? 'btn-active' : 'btn-soft' }}"
          >
            {{ $kat->nama }} ({{ $kat->courses_count }})
          </a>
        @endforeach
      </div>

      {{-- Grid Daftar Kelas --}}
      <div class="grid-3">
        @forelse ($daftarKelas as $course)
          <x-kelas-card :course="$course" />
        @empty
          <x-card>
            <h3>Kelas tidak ditemukan</h3>
            <p class="muted">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
          </x-card>
        @endforelse
      </div>

      @include('partials.pagination', ['paginator' => $daftarKelas])
    </div>
  </section>
</x-layout>
