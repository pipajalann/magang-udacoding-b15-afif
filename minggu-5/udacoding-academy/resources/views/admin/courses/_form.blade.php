@php
  $selectedTags = old('tags', isset($course) ? $course->tags->pluck('id')->all() : []);
@endphp

<div class="field">
  <label for="judul">Judul Kelas *</label>
  <input
    type="text"
    id="judul"
    name="judul"
    value="{{ old('judul', $course->judul ?? '') }}"
    placeholder="Contoh: Bootcamp Laravel 13 Fullstack"
    minlength="4"
    required
    class="@error('judul') input-error @enderror"
  />
  @error('judul')<p class="field-error">{{ $message }}</p>@enderror
</div>

<div class="grid-2">
  <div class="field">
    <label for="category_id">Kategori *</label>
    <select id="category_id" name="category_id" required class="@error('category_id') input-error @enderror">
      <option value="">-- Pilih kategori --</option>
      @foreach ($categories as $cat)
        <option value="{{ $cat->id }}" {{ (int) old('category_id', $course->category_id ?? 0) === $cat->id ? 'selected' : '' }}>
          {{ $cat->nama }}
        </option>
      @endforeach
    </select>
    @error('category_id')<p class="field-error">{{ $message }}</p>@enderror
  </div>

  <div class="field">
    <label for="mentor_id">Mentor</label>
    <select id="mentor_id" name="mentor_id" class="@error('mentor_id') input-error @enderror">
      <option value="">-- Opsional / Tanpa Mentor --</option>
      @foreach ($mentors as $mentor)
        <option value="{{ $mentor->id }}" {{ (int) old('mentor_id', $course->mentor_id ?? 0) === $mentor->id ? 'selected' : '' }}>
          {{ $mentor->nama }} ({{ $mentor->spesialisasi }})
        </option>
      @endforeach
    </select>
    @error('mentor_id')<p class="field-error">{{ $message }}</p>@enderror
  </div>
</div>

<div class="grid-2">
  <div class="field">
    <label for="harga">Harga (Rupiah, isi 0 jika gratis) *</label>
    <input
      type="number"
      id="harga"
      name="harga"
      min="0"
      required
      value="{{ old('harga', $course->harga ?? 0) }}"
      class="@error('harga') input-error @enderror"
    />
    @error('harga')<p class="field-error">{{ $message }}</p>@enderror
  </div>

  <div class="field">
    <label for="level">Level *</label>
    <select id="level" name="level" required class="@error('level') input-error @enderror">
      @foreach (['Pemula', 'Menengah', 'Mahir'] as $lvl)
        <option value="{{ $lvl }}" {{ old('level', $course->level ?? 'Pemula') === $lvl ? 'selected' : '' }}>
          {{ $lvl }}
        </option>
      @endforeach
    </select>
    @error('level')<p class="field-error">{{ $message }}</p>@enderror
  </div>
</div>

<div class="field">
  <label for="deskripsi">Deskripsi Kelas *</label>
  <textarea
    id="deskripsi"
    name="deskripsi"
    rows="5"
    minlength="10"
    required
    placeholder="Jelaskan materi dan proyek yang akan dipelajari peserta..."
    class="@error('deskripsi') input-error @enderror"
  >{{ old('deskripsi', $course->deskripsi ?? '') }}</textarea>
  @error('deskripsi')<p class="field-error">{{ $message }}</p>@enderror
</div>

<div class="field">
  <label>Tag Kelas (Many-to-Many)</label>
  <div class="check-group">
    @foreach ($tags as $tag)
      <label class="check-item">
        <input
          type="checkbox"
          name="tags[]"
          value="{{ $tag->id }}"
          {{ in_array($tag->id, array_map('intval', (array) $selectedTags), true) ? 'checked' : '' }}
        />
        <span>{{ $tag->nama }}</span>
      </label>
    @endforeach
  </div>
</div>

<div class="field">
  <label for="gambar">Gambar Sampul (JPG/PNG, maks 2 MB)</label>
  @if (!empty($course?->gambar))
    <img src="{{ asset('storage/' . $course->gambar) }}" alt="Gambar saat ini" class="thumb-mini" />
  @endif
  <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png" class="@error('gambar') input-error @enderror" />
  @error('gambar')<p class="field-error">{{ $message }}</p>@enderror
</div>

<label class="check-item">
  <input
    type="checkbox"
    name="is_published"
    value="1"
    {{ old('is_published', isset($course) ? $course->is_published : true) ? 'checked' : '' }}
  />
  <span>Publikasikan kelas ini ke halaman publik</span>
</label>
