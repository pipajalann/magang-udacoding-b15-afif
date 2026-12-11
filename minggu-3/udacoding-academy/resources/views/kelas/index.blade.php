<x-layout title="Program & Kelas">
  <section class="page-banner">
    <div class="wrap stack-sm">
      <span class="badge">Katalog Program</span>
      <h1>Program &amp; Kelas Udacoding Academy</h1>
      <p class="muted">Pilih kelas sesuai minatmu. Filter kategori menggunakan query string seperti <code>?kategori=web</code>.</p>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      {{-- Filter Kategori via Query String --}}
      <div class="actions" role="navigation" aria-label="Filter Kategori Kelas">
        <a
          href="{{ route('kelas.index') }}"
          class="btn {{ $kategoriAktif === '' ? 'btn-active' : 'btn-soft' }}"
        >
          Semua Kelas ({{ count(\App\Models\Kelas::all()) }})
        </a>

        @foreach ($daftarKategori as $kode => $label)
          <a
            href="{{ route('kelas.index', ['kategori' => $kode]) }}"
            class="btn {{ $kategoriAktif === $kode ? 'btn-active' : 'btn-soft' }}"
          >
            {{ $label }}
          </a>
        @endforeach
      </div>

      <p class="muted">
        Menampilkan <strong>{{ count($daftarKelas) }}</strong> kelas
        @if ($kategoriAktif !== '')
          pada kategori <strong>{{ $daftarKategori[$kategoriAktif] }}</strong>.
        @else
          dari seluruh kategori.
        @endif
      </p>

      {{-- Grid Daftar Kelas --}}
      <div class="grid-3">
        @forelse ($daftarKelas as $kelas)
          <x-kelas-card :kelas="$kelas" />
        @empty
          <x-card>
            <h3>Belum ada kelas di kategori ini</h3>
            <p class="muted">Silakan pilih kategori lainnya.</p>
          </x-card>
        @endforelse
      </div>
    </div>
  </section>
</x-layout>
