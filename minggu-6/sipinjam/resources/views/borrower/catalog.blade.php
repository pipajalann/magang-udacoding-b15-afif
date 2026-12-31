<x-layout title="Katalog Barang">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge badge-info">Inventaris Kantor Udacoding</span>
        <h1>Katalog Barang</h1>
        <p class="muted">Cek ketersediaan stok barang sebelum mengajukan peminjaman.</p>
      </div>
      <a href="{{ route('borrower.loans.create') }}" class="btn">+ Ajukan Peminjaman</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <form method="GET" class="card filter-bar">
        <div class="field">
          <label for="search">Cari Barang</label>
          <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nama barang atau kode..." />
        </div>
        <div class="field">
          <label for="category_id">Kategori</label>
          <select id="category_id" name="category_id">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
              <option value="{{ $cat->id }}" @selected(($filters['category_id'] ?? '') == $cat->id)>{{ $cat->name }} ({{ $cat->items_count }})</option>
            @endforeach
          </select>
        </div>
        <div class="field">
          <label for="availability">Ketersediaan</label>
          <select id="availability" name="availability">
            <option value="">Semua</option>
            <option value="tersedia" @selected(($filters['availability'] ?? '') === 'tersedia')>Tersedia</option>
            <option value="habis" @selected(($filters['availability'] ?? '') === 'habis')>Stok Habis</option>
          </select>
        </div>
        <div class="actions">
          <button type="submit" class="btn">Filter</button>
          <a href="{{ route('borrower.catalog') }}" class="btn btn-soft">Reset</a>
        </div>
      </form>

      <div class="grid-3">
        @forelse ($items as $item)
          <div class="card">
            @if ($item->photo)
              <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="item-photo" />
            @else
              <div class="item-photo-placeholder">
                <div>{{ $item->code }}</div>
                <small>{{ $item->category?->name }}</small>
              </div>
            @endif

            <div class="row-between">
              <span class="badge badge-info">{{ $item->category?->name }}</span>
              <span class="badge {{ $item->condition_badge_class }}">{{ $item->condition_label }}</span>
            </div>

            <h3>{{ $item->name }}</h3>
            <p class="muted small">{{ $item->description ?: 'Inventaris kantor Udacoding.' }}</p>

            <div class="card-foot">
              <span class="badge {{ $item->stock > 0 ? 'badge-success' : 'badge-danger' }}">
                {{ $item->stock > 0 ? "Stok: {$item->stock} unit" : 'Stok Habis' }}
              </span>
              @if ($item->stock > 0)
                <a href="{{ route('borrower.loans.create', ['item_id' => $item->id]) }}" class="btn btn-sm">Pinjam</a>
              @else
                <span class="muted small">Tidak tersedia</span>
              @endif
            </div>
          </div>
        @empty
          <div class="card">
            <p class="muted">Barang tidak ditemukan.</p>
          </div>
        @endforelse
      </div>

      @include('partials.pagination', ['paginator' => $items])
    </div>
  </section>
</x-layout>
