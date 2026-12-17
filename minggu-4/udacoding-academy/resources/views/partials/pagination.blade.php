@if ($paginator->hasPages())
  <nav class="pagination" aria-label="Navigasi Halaman">
    @if ($paginator->onFirstPage())
      <span class="page-link disabled">Sebelumnya</span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" class="page-link">Sebelumnya</a>
    @endif

    @for ($page = 1; $page <= $paginator->lastPage(); $page++)
      <a
        href="{{ $paginator->url($page) }}"
        class="page-link {{ $page === $paginator->currentPage() ? 'active' : '' }}"
      >
        {{ $page }}
      </a>
    @endfor

    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" class="page-link">Selanjutnya</a>
    @else
      <span class="page-link disabled">Selanjutnya</span>
    @endif
  </nav>
@endif
