<x-layout title="Daftar Peserta - Resource Controller">
  <div class="row-between">
    <div class="page-head">
      <h1>Daftar Peserta (Resource Controller)</h1>
      <p>Menampilkan data array dengan <code>@@forelse ... @@empty</code>. Coba filter <strong>Mobile Development</strong> untuk melihat tampilan <code>@@empty</code>.</p>
    </div>
    <a href="{{ route('latihan.peserta.create') }}" class="btn">+ Tambah Peserta</a>
  </div>

  <!-- Filter Divisi (GET) -->
  <x-card title="Filter Divisi" badge="GET Query">
    <form method="GET" action="{{ route('latihan.peserta.index') }}" class="actions">
      <div class="field field-grow">
        <select name="divisi" aria-label="Pilih divisi">
          <option value="">Semua Divisi</option>
          @foreach ($daftarDivisi as $div)
            <option value="{{ $div }}" {{ $divisiDipilih === $div ? 'selected' : '' }}>{{ $div }}</option>
          @endforeach
        </select>
      </div>
      <button type="submit" class="btn">Filter</button>
      @if ($divisiDipilih !== '')
        <a href="{{ route('latihan.peserta.index') }}" class="btn btn-muted">Reset</a>
      @endif
    </form>
  </x-card>

  {{-- Tabel Peserta dengan forelse --}}
  <x-card title="Data Peserta Magang" badge="Array / Class">
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Divisi</th>
            <th>Kampus</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($daftarPeserta as $p)
            <tr>
              <td>{{ $p['id'] }}</td>
              <td><strong>{{ $p['nama'] }}</strong></td>
              <td>{{ $p['divisi'] }}</td>
              <td>{{ $p['kampus'] }}</td>
              <td>
                @if ($p['status'] === 'Aktif')
                  <span class="badge badge-aktif">Aktif</span>
                @else
                  <span class="badge badge-cuti">{{ $p['status'] }}</span>
                @endif
              </td>
              <td>
                <div class="actions actions-center">
                  <a href="{{ route('latihan.peserta.show', $p['id']) }}" class="btn btn-sm btn-muted">Detail</a>
                  <a href="{{ route('latihan.peserta.edit', $p['id']) }}" class="btn btn-sm">Edit</a>
                  <form
                    method="POST"
                    action="{{ route('latihan.peserta.destroy', $p['id']) }}"
                    class="inline-form"
                    onsubmit="return confirm('Simulasi hapus {{ $p['nama'] }}?');"
                  >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6">Tidak ada peserta pada divisi <strong>{{ $divisiDipilih }}</strong> (contoh blok <code>@@empty</code>).</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </x-card>
</x-layout>
