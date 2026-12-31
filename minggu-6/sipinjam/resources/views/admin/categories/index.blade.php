<x-layout title="Kategori Barang">
  <section class="page-header">
    <div class="wrap row-between">
      <div>
        <span class="badge badge-info">Master Data</span>
        <h1>Kategori Inventaris</h1>
      </div>
      <a href="{{ route('admin.categories.create') }}" class="btn">+ Tambah Kategori</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <form method="GET" class="card filter-bar">
        <div class="field">
          <label for="search">Cari Kategori</label>
          <input type="text" id="search" name="search" value="{{ $search }}" placeholder="Nama kategori..." />
        </div>
        <div class="actions">
          <button type="submit" class="btn">Cari</button>
          @if ($search)
            <a href="{{ route('admin.categories.index') }}" class="btn btn-soft">Reset</a>
          @endif
        </div>
      </form>

      <div class="card">
        <div class="table-wrap">
          <table class="data-table">
            <thead>
              <tr>
                <th>Nama Kategori</th>
                <th>Slug</th>
                <th>Deskripsi</th>
                <th class="center">Jumlah Barang</th>
                <th class="center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($categories as $category)
                <tr>
                  <td><strong>{{ $category->name }}</strong></td>
                  <td><code>{{ $category->slug }}</code></td>
                  <td class="muted">{{ $category->description ?: '-' }}</td>
                  <td class="center"><span class="badge badge-info">{{ $category->items_count }} barang</span></td>
                  <td class="center">
                    <div class="actions" style="justify-content: center;">
                      <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-soft">Edit</a>
                      <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline-form" onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="center muted">Belum ada data kategori.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @include('partials.pagination', ['paginator' => $categories])
      </div>
    </div>
  </section>
</x-layout>
