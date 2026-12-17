<x-layout title="Admin - Tambah Kelas">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge">Panel Admin CRUD</span>
        <h1>Tambah Kelas Baru</h1>
        <p class="muted">Slug URL dibuat otomatis dan unik dari judul kelas.</p>
      </div>
      <a href="{{ route('admin.courses.index') }}" class="btn btn-soft">Kembali</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <section class="card form-card">
        <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data" class="stack" novalidate>
          @csrf
          @include('admin.courses._form')
          <button type="submit" class="btn btn-full">Simpan Kelas</button>
        </form>
      </section>
    </div>
  </section>
</x-layout>
