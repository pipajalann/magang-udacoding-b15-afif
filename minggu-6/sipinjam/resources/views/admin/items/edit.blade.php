<x-layout title="Edit Barang">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge badge-info">{{ $item->code }}</span>
        <h1>Edit Barang: {{ $item->name }}</h1>
      </div>
      <a href="{{ route('admin.items.index') }}" class="btn btn-soft">&larr; Kembali</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap auth-wrap stack">
      @include('partials.flash')

      <div class="card form-card">
        <form method="POST" action="{{ route('admin.items.update', $item) }}" enctype="multipart/form-data" class="stack">
          @csrf
          @method('PUT')

          <div class="field">
            <label>Kode Barang (Otomatis)</label>
            <input type="text" value="{{ $item->code }}" disabled />
          </div>

          <div class="field">
            <label for="category_id">Kategori *</label>
            <select id="category_id" name="category_id" required>
              @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $item->category_id) == $cat->id)>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>

          <div class="field">
            <label for="name">Nama Barang *</label>
            <input type="text" id="name" name="name" value="{{ old('name', $item->name) }}" required />
          </div>

          <div class="grid-2">
            <div class="field">
              <label for="condition">Kondisi *</label>
              <select id="condition" name="condition" required>
                @foreach (\App\Models\Item::CONDITIONS as $val => $label)
                  <option value="{{ $val }}" @selected(old('condition', $item->condition) === $val)>{{ $label }}</option>
                @endforeach
              </select>
            </div>
            <div class="field">
              <label for="stock">Stok Tersedia *</label>
              <input type="number" id="stock" name="stock" value="{{ old('stock', $item->stock) }}" min="0" max="9999" required />
            </div>
          </div>

          <div class="field">
            <label for="description">Deskripsi / Kelengkapan</label>
            <textarea id="description" name="description" rows="3">{{ old('description', $item->description) }}</textarea>
          </div>

          @if ($item->photo)
            <div>
              <p class="small muted" style="margin-bottom: 0.4rem;">Foto saat ini:</p>
              <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="item-photo" style="max-width: 16rem;" />
            </div>
          @endif

          <div class="field">
            <label for="photo">Ganti Foto (Opsional, maks 2 MB)</label>
            <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp" />
          </div>

          <button type="submit" class="btn">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </section>
</x-layout>
