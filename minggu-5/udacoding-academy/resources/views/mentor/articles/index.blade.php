<x-layout title="Kelola Artikel">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge badge-teal">Panel Artikel</span>
        <h1>Artikel Saya</h1>
        <p class="muted">Buat, edit, unggah gambar sampul, dan kelola artikel milikmu sendiri.</p>
      </div>
      <a href="{{ route('mentor.articles.create') }}" class="btn">+ Tulis Artikel</a>
    </div>
  </section>

  <section class="section">
    <div class="wrap stack">
      @include('partials.flash')

      <section class="card table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Sampul</th>
              <th>Judul Artikel</th>
              <th>Penulis</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($articles as $article)
              <tr>
                <td>
                  @if ($article->gambar)
                    <img src="{{ asset('storage/' . $article->gambar) }}" alt="Sampul {{ $article->judul }}" class="thumb-mini" />
                  @else
                    <span class="muted">-</span>
                  @endif
                </td>
                <td class="text-left">
                  <strong>{{ $article->judul }}</strong><br />
                  <small class="muted">{{ $article->slug }}</small>
                </td>
                <td>{{ $article->user?->name ?? '-' }}</td>
                <td>
                  <span class="badge {{ $article->published_at ? 'badge-teal' : 'badge-draft' }}">
                    {{ $article->published_at ? 'Terbit' : 'Draft' }}
                  </span>
                </td>
                <td>
                  <div class="actions actions-center">
                    @if ($article->published_at)
                      <a href="{{ route('artikel.show', $article) }}" class="btn btn-sm btn-soft">Baca</a>
                    @endif
                    @can('update', $article)
                      <a href="{{ route('mentor.articles.edit', $article) }}" class="btn btn-sm">Edit</a>
                    @endcan
                    @can('delete', $article)
                      <form
                        method="POST"
                        action="{{ route('mentor.articles.destroy', $article) }}"
                        class="inline-form"
                        onsubmit="return confirm('Yakin ingin menghapus artikel {{ $article->judul }}?');"
                      >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                      </form>
                    @endcan
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5">Belum ada artikel. Klik tombol "+ Tulis Artikel" untuk mulai menulis.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </section>

      @include('partials.pagination', ['paginator' => $articles])
    </div>
  </section>
</x-layout>
