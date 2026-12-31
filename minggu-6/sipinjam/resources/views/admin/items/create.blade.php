<x-layout title="Tambah Barang">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge badge-info">Master Data</span>
        <h1>Tambah Barang Baru</h1>
      </div>
      <a href="{{ route('admin.items.index') }}" class="btn btn-soft">&larr; Kembali</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap auth-wrap stack">
      @include('partials.flash')

      <div class="card form-card">
        <div class="alert alert-info">
          Kode barang akan dibuat otomatis oleh sistem: <strong>{{ $nextCode }}</strong>
        </div>

        <form method="POST" action="{{ route('admin.items.store') }}" enctype="multipart/form-data" class="stack">
          @csrf

          <div class="field">
            <label for="category_id">Kategori *</label>
            <select id="category_id" name="category_id" required>
              <option value="">-- Pilih Kategori --</option>
              @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="field">
            <label for="name">Nama Barang *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: MacBook Pro M3 14&quot;" required />
          </div>

          <div class="grid-2">
            <div class="field">
              <label for="condition">Kondisi *</label>
              <select id="condition" name="condition" required>
                @foreach (\App\Models\Item::CONDITIONS as $val => $label)
                  <option value="{{ $val }}" @selected(old('condition', 'baik') === $val)>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <div class="field">
              <label for="stock">Stok Awal *</label>
              <input type="number" id="stock" name="stock" value="{{ old('stock', 1) }}" min="0" max="9999" required />
            </div>
          </div>

          <div class="field">
            <label for="description">Deskripsi / Kelengkapan</label>
            <textarea id="description" name="description" rows="3" placeholder="Spesifikasi singkat, aksesoris bawaan, lokasi penyimpanan...">{{ old('description') }}</textarea>
          </div>

          <div class="field">
            <label for="photo">Foto Barang (JPG/PNG/WEBP, maks 2 MB)</label>
            <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp" />
          </div>

          <button type="submit" class="btn">Simpan Barang</button>
        </form>
      </div>
    </div>
  </section>
</x-layout>
