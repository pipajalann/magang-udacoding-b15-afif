<x-layout title="Data Barang Inventaris">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge badge-info">Master Data</span>
        <h1>Inventaris Barang</h1>
      </div>
      <a href="{{ route('admin.items.create') }}" class="btn">+ Tambah Barang</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <form method="GET" class="card filter-bar">
        <div class="field">
          <label for="search">Cari Nama / Kode</label>
          <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Misal: INV-0001 atau Laptop" />
        </div>

        <div class="field">
          <label for="category_id">Kategori</label>
          <select id="category_id" name="category_id">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
              <option value="{{ $cat->id }}" @selected(($filters['category_id'] ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="condition">Kondisi</label>
          <select id="condition" name="condition">
            <option value="">Semua Kondisi</option>
            @foreach (\App\Models\Item::CONDITIONS as $val => $label)
              <option value="{{ $val }}" @selected(($filters['condition'] ?? '') === $val)>{{ $label }}</option>
            @endforeach
          </select>
        </div>

        <div class="field">
          <label for="availability">Stok</label>
          <select id="availability" name="availability">
            <option value="">Semua</option>
            <option value="tersedia" @selected(($filters['availability'] ?? '') === 'tersedia')>Tersedia (&gt; 0)</option>
            <option value="habis" @selected(($filters['availability'] ?? '') === 'habis')>Habis (0)</option>
          </select>
        </div>

        <div class="actions">
          <button type="submit" class="btn">Filter</button>
          <a href="{{ route('admin.items.index') }}" class="btn btn-soft">Reset</a>
        </div>
      </form>

      <div class="card">
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th class="center">Foto</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th class="center">Kondisi</th>
                <th class="center">Stok Tersedia</th>
                <th class="center">Sedang Dipinjam</th>
                <th class="center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($items as $item)
                <tr>
                  <td class="center">
                    @if ($item->photo)
                      <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="thumb-mini" />
                    @else
                      <span class="thumb-mini-placeholder">{{ $item->code }}</span>
                    @endif
                  </td>
                  <td><code><strong>{{ $item->code }}</strong></code></td>
                  <td>
                    <a href="{{ route('admin.items.show', $item) }}" class="link-primary">{{ $item->name }}</a>
                  </td>
                  <td>{{ $item->category?->name }}</td>
                  <td class="center"><span class="badge {{ $item->condition_badge_class }}">{{ $item->condition_label }}</span></td>
                  <td class="center">
                    <span class="badge {{ $item->stock > 0 ? 'badge-info' : 'badge-danger' }}">{{ $item->stock }} unit</span>
                  </td>
                  <td class="center">{{ (int) ($item->borrowed_units ?? 0) }} unit</td>
                  <td class="center">
                    <div class="actions" style="justify-content: center;">
                      <a href="{{ route('admin.items.show', $item) }}" class="btn btn-sm btn-soft">Detail</a>
                      <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-sm btn-soft">Edit</a>
                      <form method="POST" action="{{ route('admin.items.destroy', $item) }}" class="inline-form" onsubmit="return confirm('Hapus barang {{ $item->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="center muted">Tidak ada barang yang cocok dengan filter.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @include('partials.pagination', ['paginator' => $items])
      </div>
    </div>
  </section>
</x-layout>
