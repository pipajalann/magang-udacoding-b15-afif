<x-layout title="Tulis Artikel Baru">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge badge-teal">Panel Artikel</span>
        <h1>Tulis Artikel Baru</h1>
        <p class="muted">Upload gambar sampul divalidasi (JPG/PNG maks 2 MB) dengan nama file diacak.</p>
      </div>
      <a href="{{ route('mentor.articles.index') }}" class="btn btn-soft">Kembali</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <section class="card form-card">
        <form method="POST" action="{{ route('mentor.articles.store') }}" enctype="multipart/form-data" class="stack">
          @csrf

          <div class="field">
            <label for="judul">Judul Artikel *</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul') }}" minlength="5" required class="@error('judul') input-error @enderror" />
            @error('judul')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <div class="field">
            <label for="gambar">Gambar Sampul (Opsional - JPG/PNG, maks 2 MB)</label>
            <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png" class="@error('gambar') input-error @enderror" />
            @error('gambar')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <div class="field">
            <label for="isi">Isi Artikel *</label>
            <textarea id="isi" name="isi" rows="8" minlength="20" required class="@error('isi') input-error @enderror">{{ old('isi') }}</textarea>
            @error('isi')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <label class="check-item">
            <input type="checkbox" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }} />
            <span>Terbitkan artikel sekarang</span>
          </label>

          <button type="submit" class="btn btn-full">Simpan Artikel</button>
        </form>
      </section>
    </div>
  </section>
</x-layout>
