<x-layout title="Admin - Katalog Kelas">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge">Panel Admin CRUD</span>
        <h1>Kelola Katalog Kelas</h1>
        <p class="muted">Tambah, edit, unggah gambar, soft delete, dan pulihkan data kelas dari tabel <code>courses</code>.</p>
      </div>
      <div class="actions">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-soft">Dashboard</a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-soft">Kelola User</a>
        <a href="{{ route('admin.courses.trash') }}" class="btn btn-soft">Sampah ({{ $jumlahSampah }})</a>
        @can('create', \App\Models\Course::class)
          <a href="{{ route('admin.courses.create') }}" class="btn">+ Tambah Kelas</a>
        @endcan
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      {{-- Pencarian & Filter Kategori --}}
      <form method="GET" action="{{ route('admin.courses.index') }}" class="card filter-bar">
        <div class="field">
          <label for="cari">Cari Judul atau Deskripsi</label>
          <input type="text" id="cari" name="cari" value="{{ $cari }}" placeholder="Ketik kata kunci kelas..." />
        </div>

        <div class="field">
          <label for="category_id">Filter Kategori</label>
          <select id="category_id" name="category_id">
            <option value="0">Semua Kategori</option>
            @foreach ($daftarKategori as $kat)
              <option value="{{ $kat->id }}" {{ $categoryId === $kat->id ? 'selected' : '' }}>
                {{ $kat->nama }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="actions">
          <button type="submit" class="btn">Terapkan</button>
          @if ($cari !== '' || $categoryId > 0)
            <a href="{{ route('admin.courses.index') }}" class="btn btn-soft">Reset</a>
          @endif
        </div>
      </form>

      {{-- Tabel Daftar Kelas (Pagination 10) --}}
      <section class="card table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Gambar</th>
              <th>Judul Kelas</th>
              <th>Kategori</th>
              <th>Mentor</th>
              <th>Level</th>
              <th>Harga</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($courses as $course)
              <tr>
                <td>
                  @if ($course->gambar)
                    <img src="{{ asset('storage/' . $course->gambar) }}" alt="Gambar {{ $course->judul }}" class="thumb-mini" />
                  @else
                    <span class="muted">-</span>
                  @endif
                </td>
                <td class="text-left">
                  <strong>{{ $course->judul }}</strong><br />
                  <small class="muted">{{ $course->slug }}</small>
                </td>
                <td>{{ $course->category?->nama ?? '-' }}</td>
                <td>{{ $course->mentor?->nama ?? '-' }}</td>
                <td>{{ $course->level }}</td>
                <td><strong>{{ $course->harga_rupiah }}</strong></td>
                <td>
                  @if ($course->is_published)
                    <span class="badge badge-teal">Terbit</span>
                  @else
                    <span class="badge badge-draft">Draft</span>
                  @endif
                </td>
                <td>
                  <div class="actions actions-center">
                    <a href="{{ route('admin.courses.show', $course) }}" class="btn btn-sm btn-soft">Detail</a>
                    @can('update', $course)
                      <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm">Edit</a>
                    @endcan
                    @can('delete', $course)
                      <form
                        method="POST"
                        action="{{ route('admin.courses.destroy', $course) }}"
                        class="inline-form"
                        onsubmit="return confirm('Pindahkan kelas {{ $course->judul }} ke Sampah?');"
                      >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                      </form>
                    @endcan
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8">Belum ada data kelas yang sesuai.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </section>

      @include('partials.pagination', ['paginator' => $courses])
    </div>
  </section>
</x-layout>
