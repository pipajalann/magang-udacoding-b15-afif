@props(['kelas'])

<x-card :badge="$kelas['kategori_label']">
  <h3>{{ $kelas['judul'] }}</h3>
  <p class="muted">{{ $kelas['ringkasan'] }}</p>

  <div class="meta-row">
    <span>Level: {{ $kelas['level'] }}</span>
    <span>Durasi: {{ $kelas['durasi'] }}</span>
  </div>

  <div class="card-foot">
    <span class="price">{{ $kelas['harga'] }}</span>
    <a href="{{ route('kelas.show', $kelas['slug']) }}" class="btn">Detail Kelas</a>
  </div>
</x-card>
