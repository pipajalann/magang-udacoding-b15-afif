<x-layout title="Edit Kategori">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge badge-info">Master Data</span>
        <h1>Edit Kategori: {{ $category->name }}</h1>
      </div>
      <a href="{{ route('admin.categories.index') }}" class="btn btn-soft">&larr; Kembali</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap auth-wrap stack">
      @include('partials.flash')

      <div class="card form-card">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="stack">
          @csrf
          @method('PUT')
          <div class="field">
            <label for="name">Nama Kategori *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required />
          </div>
          <div class="field">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
          </div>
          <button type="submit" class="btn">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </section>
</x-layout>
