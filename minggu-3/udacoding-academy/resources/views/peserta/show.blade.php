<x-layout :title="'Detail - ' . $peserta['nama']">
  <div class="row-between">
    <div class="page-head">
      <h1>Detail Peserta #{{ $peserta['id'] }}</h1>
      <p>Demo route parameter wajib: <code>GET /latihan/peserta/{id}</code>. Jika ID tidak ada (misal <code>/latihan/peserta/999</code>), Laravel menampilkan halaman 404 kustom.</p>
    </div>
    <div class="actions">
      <a href="{{ route('latihan.peserta.index') }}" class="btn btn-muted">Kembali</a>
      <a href="{{ route('latihan.peserta.edit', $peserta['id']) }}" class="btn">Edit</a>
    </div>
  </div>

  <x-card :title="$peserta['nama']" :badge="$peserta['status']">
    <div class="grid-2">
      <div><strong>Divisi:</strong> {{ $peserta['divisi'] }}</div>
      <div><strong>Kampus:</strong> {{ $peserta['kampus'] }}</div>
    </div>
  </x-card>
</x-layout>
