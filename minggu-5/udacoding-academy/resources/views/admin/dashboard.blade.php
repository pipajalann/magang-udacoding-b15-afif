<x-layout title="Dashboard Admin">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge">Panel Admin</span>
        <h1>Dashboard Udacoding Academy</h1>
        <p class="muted">Ringkasan seluruh data kelas, mentor, peserta, artikel, dan pendaftaran kelas.</p>
      </div>
      <div class="actions">
        <a href="{{ route('admin.courses.index') }}" class="btn">Kelola Kelas</a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-teal">Kelola Users</a>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      {{-- 4 Widget Statistik Utama --}}
      <div class="grid-4">
        <x-card badge="Katalog">
          <span class="stat-number">{{ $stats['kelas'] }}</span>
          <h3>Total Kelas</h3>
          <a href="{{ route('admin.courses.index') }}" class="link-primary">Lihat katalog kelas</a>
        </x-card>

        <x-card badge="Pengajar" badgeClass="badge badge-teal">
          <span class="stat-number">{{ $stats['mentor'] }}</span>
          <h3>Total Mentor</h3>
          <a href="{{ route('tentang') }}" class="link-primary">Lihat daftar mentor</a>
        </x-card>

        <x-card badge="Pengguna">
          <span class="stat-number">{{ $stats['peserta'] }}</span>
          <h3>Total Peserta</h3>
          <a href="{{ route('admin.users.index', ['role' => 'peserta']) }}" class="link-primary">Kelola akun peserta</a>
        </x-card>

        <x-card badge="Konten" badgeClass="badge badge-warn">
          <span class="stat-number">{{ $stats['artikel'] }}</span>
          <h3>Total Artikel</h3>
          <a href="{{ route('mentor.articles.index') }}" class="link-primary">Lihat daftar artikel</a>
        </x-card>
      </div>

      {{-- Pendaftaran Kelas Terbaru (Enrollments) --}}
      <x-card :badge="$stats['enrollments'] . ' Total Pendaftaran'">
        <h3>5 Pendaftaran Kelas Terbaru</h3>
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Nama Peserta</th>
                <th>Kelas yang Diikuti</th>
                <th>Waktu Daftar</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($pendaftaranTerbaru as $row)
                <tr>
                  <td><strong>{{ $row->nama_peserta }}</strong></td>
                  <td>{{ $row->judul_kelas }}</td>
                  <td>{{ \Carbon\Carbon::parse($row->enrolled_at)->format('d M Y H:i') }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="3">Belum ada pendaftaran kelas.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </x-card>
    </div>
  </section>
</x-layout>
