<x-layout :title="'Admin Detail - ' . $course->judul">
  <section class="page-banner">
    <div class="wrap row-between">
      <div class="stack-sm">
        <span class="badge">Detail Kelas Admin</span>
        <h1>{{ $course->judul }}</h1>
        <p class="muted">Slug: <code>{{ $course->slug }}</code></p>
      </div>
      <div class="actions">
        <a href="{{ route('admin.courses.index') }}" class="btn btn-soft">Kembali</a>
        <a href="{{ route('admin.courses.edit', $course) }}" class="btn">Edit</a>
        @if ($course->is_published)
          <a href="{{ route('kelas.show', $course) }}" class="btn btn-teal">Lihat Halaman Publik</a>
        @endif
      </div>
    </div>
  </section>

  <section class="section">
    <div class="wrap grid-2">
      <x-card badge="Konten & Gambar">
        @if ($course->gambar)
          <img src="{{ asset('storage/' . $course->gambar) }}" alt="Gambar {{ $course->judul }}" class="course-cover" />
        @else
          <div class="course-cover-placeholder" aria-hidden="true">
            <span>Belum ada gambar</span>
            <small>Upload lewat halaman Edit</small>
          </div>
        @endif

        <h3>Deskripsi</h3>
        <div class="article-body">
          @foreach (explode("\n\n", $course->deskripsi) as $paragraf)
            <p class="muted">{{ $paragraf }}</p>
          @endforeach
        </div>
      </x-card>

      <x-card badge="Metadata" badgeClass="badge badge-teal">
        <ul class="info-list">
          <li>Kategori: {{ $course->category?->nama ?? '-' }}</li>
          <li>Mentor: {{ $course->mentor?->nama ?? '-' }}</li>
          <li>Level: {{ $course->level }}</li>
          <li>Harga: {{ $course->harga_rupiah }}</li>
          <li>Status: {{ $course->is_published ? 'Terbit (Publik)' : 'Draft' }}</li>
          <li>Dibuat: {{ $course->created_at?->format('d M Y H:i') }}</li>
        </ul>

        @if ($course->tags->isNotEmpty())
          <div class="tag-list">
            @foreach ($course->tags as $tag)
              <span class="tag-pill">#{{ $tag->nama }}</span>
            @endforeach
          </div>
        @endif

        <form
          method="POST"
          action="{{ route('admin.courses.destroy', $course) }}"
          onsubmit="return confirm('Pindahkan kelas ini ke Sampah?');"
        >
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger btn-full">Pindahkan ke Sampah</button>
        </form>
      </x-card>
    </div>
  </section>
</x-layout>
