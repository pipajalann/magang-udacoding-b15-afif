<x-layout title="Admin - Sampah Kelas">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge badge-warn">Soft Delete</span>
        <h1>Sampah Katalog Kelas</h1>
        <p class="muted">Kelas yang dihapus sementara dapat dipulihkan (Restore) atau dihapus permanen.</p>
      </div>
      <a href="{{ route('admin.courses.index') }}" class="btn btn-soft">Kembali ke Katalog</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <section class="card table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Judul Kelas</th>
              <th>Kategori</th>
              <th>Mentor</th>
              <th>Harga</th>
              <th>Dihapus Pada</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($courses as $course)
              <tr>
                <td class="text-left">
                  <strong>{{ $course->judul }}</strong><br />
                  <small class="muted">{{ $course->slug }}</small>
                </td>
                <td>{{ $course->category?->nama ?? '-' }}</td>
                <td>{{ $course->mentor?->nama ?? '-' }}</td>
                <td>{{ $course->harga_rupiah }}</td>
                <td>{{ $course->deleted_at?->format('d M Y H:i') }}</td>
                <td>
                  <div class="actions actions-center">
                    <form method="POST" action="{{ route('admin.courses.restore', $course->id) }}" class="inline-form">
                      @csrf
                      @method('PATCH')
                      <button type="submit" class="btn btn-sm btn-teal">Pulihkan</button>
                    </form>

                    <form
                      method="POST"
                      action="{{ route('admin.courses.force-delete', $course->id) }}"
                      class="inline-form"
                      onsubmit="return confirm('Hapus PERMANEN kelas {{ $course->judul }}? Tindakan ini tidak bisa dibatalkan.');"
                    >
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger">Hapus Permanen</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6">Tempat sampah kosong. Belum ada kelas yang dihapus.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </section>

      @include('partials.pagination', ['paginator' => $courses])
    </div>
  </section>
</x-layout>
