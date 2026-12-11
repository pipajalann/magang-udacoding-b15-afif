<x-layout :title="$kelas['judul']">
  <section class="page-banner">
    <div class="wrap stack-sm">
      <span class="badge">{{ $kelas['kategori_label'] }}</span>
      <h1>{{ $kelas['judul'] }}</h1>
      <div class="meta-row">
        <span>Level: {{ $kelas['level'] }}</span>
        <span>Durasi: {{ $kelas['durasi'] }}</span>
        <span>Biaya: {{ $kelas['harga'] }}</span>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap grid-2">
      <x-card badge="Tentang Kelas">
        <h3>Deskripsi Program</h3>
        <p class="muted">{{ $kelas['deskripsi'] }}</p>

        <h3>Silabus Utama</h3>
        <ul class="silabus-list">
          @foreach ($kelas['silabus'] as $item)
            <li>{{ $item }}</li>
          @endforeach
        </ul>
      </x-card>

      <x-card badge="Pendaftaran" badgeClass="badge badge-teal">
        <h3>Tertarik Mengikuti Kelas Ini?</h3>
        <p class="muted">
          Hubungi tim Udacoding Academy untuk konsultasi jadwal, persiapan laptop,
          dan pendaftaran batch terdekat.
        </p>
        <p class="price">{{ $kelas['harga'] }}</p>
        <div class="actions">
          <a href="{{ route('kontak') }}" class="btn">Daftar / Konsultasi</a>
          <a href="{{ route('kelas.index', ['kategori' => $kelas['kategori']]) }}" class="btn btn-soft">Kelas {{ $kelas['kategori_label'] }} Lainnya</a>
          <a href="{{ route('kelas.index') }}" class="btn btn-soft">Semua Kelas</a>
        </div>
      </x-card>
    </div>
  </section>
</x-layout>
