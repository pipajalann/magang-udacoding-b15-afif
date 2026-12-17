<x-layout :title="'Edit - ' . $course->judul">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge">Panel Admin CRUD</span>
        <h1>Edit Kelas</h1>
        <p class="muted">Jika mengunggah gambar baru, gambar lama di storage akan otomatis dihapus.</p>
      </div>
      <a href="{{ route('admin.courses.index') }}" class="btn btn-soft">Kembali</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <section class="card form-card">
        <form method="POST" action="{{ route('admin.courses.update', $course) }}" enctype="multipart/form-data" class="stack" novalidate>
          @csrf
          @method('PUT')
          @include('admin.courses._form')
          <button type="submit" class="btn btn-full">Simpan Perubahan</button>
        </form>
      </section>
    </div>
  </section>
</x-layout>
