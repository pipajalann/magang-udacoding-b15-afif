<x-layout :title="$judul">
  <div class="page-head">
    <h1>{{ $judul }}</h1>
    <p>Halaman ini menggunakan Blade Component <code>&lt;x-layout&gt;</code>, <code>&lt;x-navbar /&gt;</code>, <code>&lt;x-card&gt;</code>, dan <code>&lt;x-footer /&gt;</code>.</p>
  </div>

  {{-- Demo foreach & Blade Component card --}}
  <div class="grid-4">
    @foreach ($materi as $index => $item)
      <x-card :title="($index + 1) . '. ' . $item['judul']" badge="Bagian B">
        <p class="muted">{{ $item['ket'] }}</p>
      </x-card>
    @endforeach
  </div>

  <x-card title="Coba Semua Fitur Bagian B" badge="Named Routes">
    <p class="muted">Semua tombol di bawah memakai helper <code>route('...')</code> agar tidak hardcode URL.</p>
    <div class="actions">
      <a href="{{ route('latihan.peserta.index') }}" class="btn">Daftar Peserta (Resource)</a>
      <a href="{{ route('latihan.peserta.show', 1) }}" class="btn">Parameter Wajib (ID 1)</a>
      <a href="{{ route('latihan.sapa') }}" class="btn">Parameter Opsional (Kosong)</a>
      <a href="{{ route('latihan.sapa', ['nama' => 'Afif']) }}" class="btn">Parameter Opsional (Afif)</a>
      <a href="{{ route('latihan.kontak') }}" class="btn">Form POST + CSRF</a>
      <a href="{{ url('/halaman-tidak-ditemukan') }}" class="btn btn-muted">Tes Halaman 404</a>
    </div>
  </x-card>
</x-layout>
