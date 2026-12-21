@props(['course'])

<x-card :badge="$course->category?->nama ?? 'Umum'">
  @if ($course->gambar)
    <img src="{{ asset('storage/' . $course->gambar) }}" alt="Gambar {{ $course->judul }}" class="course-cover" />
  @else
    <div class="course-cover-placeholder" aria-hidden="true">
      <span>{{ $course->category?->nama ?? 'Udacoding' }}</span>
      <small>Level: {{ $course->level }}</small>
    </div>
  @endif

  <h3>{{ $course->judul }}</h3>
  <p class="muted">{{ \Illuminate\Support\Str::limit($course->deskripsi, 105) }}</p>

  <div class="meta-row">
    <span>Level: {{ $course->level }}</span>
    <span>Mentor: {{ $course->mentor?->nama ?? 'Tim Mentor' }}</span>
  </div>

  @if ($course->tags->isNotEmpty())
    <div class="tag-list">
      @foreach ($course->tags as $tag)
        <span class="tag-pill">#{{ $tag->nama }}</span>
      @endforeach
    </div>
  @endif

  <div class="card-foot">
    <span class="price">{{ $course->harga_rupiah }}</span>
    <a href="{{ route('kelas.show', $course) }}" class="btn btn-sm">Detail Kelas</a>
  </div>
</x-card>
