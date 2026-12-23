<x-layout :title="'Edit Kelas Mentor - ' . $course->judul">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge badge-teal">Panel Mentor</span>
        <h1>Edit Kelas Milik Saya</h1>
        <p class="muted">Akses edit ini dilindungi oleh <code>CoursePolicy::update</code>.</p>
      </div>
      <a href="{{ route('mentor.courses.index') }}" class="btn btn-soft">Kembali</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <section class="card form-card">
        <form method="POST" action="{{ route('mentor.courses.update', $course) }}" enctype="multipart/form-data" class="stack">
          @csrf
          @method('PUT')

          <div class="field">
            <label for="judul">Judul Kelas *</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $course->judul) }}" minlength="4" required class="@error('judul') input-error @enderror" />
            @error('judul')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <div class="grid-2">
            <div class="field">
              <label for="category_id">Kategori *</label>
              <select id="category_id" name="category_id" required>
                @foreach ($categories as $cat)
                  <option value="{{ $cat->id }}" {{ (int) old('category_id', $course->category_id) === $cat->id ? 'selected' : '' }}>
                    {{ $cat->nama }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="field">
              <label for="level">Level *</label>
              <select id="level" name="level" required>
                @foreach (['Pemula', 'Menengah', 'Mahir'] as $lvl)
                  <option value="{{ $lvl }}" {{ old('level', $course->level) === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="field">
            <label for="harga">Harga (Rupiah) *</label>
            <input type="number" id="harga" name="harga" min="0" value="{{ old('harga', $course->harga) }}" required />
          </div>

          <div class="field">
            <label for="deskripsi">Deskripsi *</label>
            <textarea id="deskripsi" name="deskripsi" rows="5" minlength="10" required>{{ old('deskripsi', $course->deskripsi) }}</textarea>
          </div>

          <div class="field">
            <label for="gambar">Ganti Gambar Sampul (JPG/PNG, maks 2 MB)</label>
            <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png" />
            @error('gambar')<p class="field-error">{{ $message }}</p>@enderror
          </div>

          <label class="check-item">
            <input type="checkbox" name="is_published" value="1" {{ old('is_published', $course->is_published) ? 'checked' : '' }} />
            <span>Publikasikan kelas ini</span>
          </label>

          <button type="submit" class="btn btn-full">Simpan Perubahan Kelas</button>
        </form>
      </section>
    </div>
  </section>
</x-layout>
