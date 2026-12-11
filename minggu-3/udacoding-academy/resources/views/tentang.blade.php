<x-layout title="Tentang Kami">
  <section class="page-banner">
    <div class="wrap stack-sm">
      <span class="badge">Profil Akademi</span>
      <h1>Tentang Udacoding Academy</h1>
      <p class="muted">Mencetak talenta digital yang terbiasa membangun produk nyata dengan standar kerja tim industri.</p>
    </div>
  </section>

  {{-- Visi & Misi --}}
  <section class="section">
    <div class="wrap grid-2">
      <x-card badge="Visi">
        <h3>Menjadi Pusat Belajar Teknologi yang Praktis &amp; Inklusif</h3>
        <p class="muted">
          Membuka akses pembelajaran pemrograman dan desain produk digital yang terstruktur,
          sehingga pemula dari berbagai latar belakang mampu bersaing di industri teknologi.
        </p>
      </x-card>

      <x-card badge="Misi" badgeClass="badge badge-teal">
        <h3>Belajar Lewat Proyek, Code Review, dan Kolaborasi</h3>
        <p class="muted">
          Menghadirkan kurikulum yang relevan dengan kebutuhan perusahaan, membiasakan alur kerja tim
          seperti Git/GitHub, serta mendampingi setiap peserta hingga memiliki portofolio siap demo.
        </p>
      </x-card>
    </div>
  </section>

  {{-- Timeline Singkat --}}
  <section class="section section-alt">
    <div class="wrap stack">
      <div class="stack-sm">
        <h2 class="section-title">Timeline Singkat</h2>
        <p class="muted">Perjalanan pengembangan program belajar Udacoding Academy (data contoh).</p>
      </div>

      <div class="grid-4">
        @foreach ($timeline as $step)
          <x-card>
            <span class="step-num">{{ $step['tahun'] }}</span>
            <h3>{{ $step['judul'] }}</h3>
            <p class="muted">{{ $step['ket'] }}</p>
          </x-card>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Tim (Data Fiktif, Berlabel Contoh) --}}
  <section class="section">
    <div class="wrap stack">
      <div class="stack-sm">
        <h2 class="section-title">Tim &amp; Mentor (Contoh)</h2>
        <p class="muted">Seluruh profil tim di bawah ini merupakan data fiktif berlabel <strong>Contoh</strong> untuk keperluan studi kasus.</p>
      </div>

      <div class="grid-4">
        @foreach ($tim as $orang)
          <x-card badge="Contoh" badgeClass="badge badge-teal">
            <span class="avatar-circle" aria-hidden="true">{{ $orang['inisial'] }}</span>
            <h3>{{ $orang['nama'] }}</h3>
            <p><strong>{{ $orang['peran'] }}</strong></p>
            <p class="muted">{{ $orang['ket'] }}</p>
          </x-card>
        @endforeach
      </div>
    </div>
  </section>
</x-layout>
