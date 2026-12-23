<x-layout title="Kelas Saya (Mentor)">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge badge-teal">Panel Mentor</span>
        <h1>Kelas yang Saya Ajar</h1>
        <p class="muted">Sesuai <code>CoursePolicy</code>, mentor hanya diperbolehkan mengedit kelas miliknya sendiri.</p>
      </div>
      <a href="{{ route('mentor.articles.index') }}" class="btn btn-soft">Kelola Artikel Saya</a>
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
              <th>Level</th>
              <th>Harga</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($courses as $course)
              <tr>
                <td class="text-left"><strong>{{ $course->judul }}</strong></td>
                <td>{{ $course->category?->nama ?? '-' }}</td>
                <td>{{ $course->level }}</td>
                <td>{{ $course->harga_rupiah }}</td>
                <td>
                  <span class="badge {{ $course->is_published ? 'badge-teal' : 'badge-draft' }}">
                    {{ $course->is_published ? 'Terbit' : 'Draft' }}
                  </span>
                </td>
                <td>
                  <div class="actions actions-center">
                    <a href="{{ route('kelas.show', $course) }}" class="btn btn-sm btn-soft">Lihat</a>
                    @can('update', $course)
                      <a href="{{ route('mentor.courses.edit', $course) }}" class="btn btn-sm">Edit</a>
                    @endcan
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6">Belum ada kelas yang ditugaskan ke akun mentor kamu.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </section>

      @include('partials.pagination', ['paginator' => $courses])
    </div>
  </section>
</x-layout>
