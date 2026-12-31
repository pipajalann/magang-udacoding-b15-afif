@if ($paginator->hasPages())
  <nav class="pagination" aria-label="Navigasi halaman">
    @if ($paginator->onFirstPage())
      <span class="page-link disabled">&laquo; Sebelumnya</span>
    @else
      <a href="{{ $paginator->previousPageUrl() }}" class="page-link">&laquo; Sebelumnya</a>
    @endif

    @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
      <a href="{{ $url }}" class="page-link {{ $page === $paginator->currentPage() ? 'active' : '' }}">{{ $page }}</a>
    @endforeach

    @if ($paginator->hasMorePages())
      <a href="{{ $paginator->nextPageUrl() }}" class="page-link">Berikutnya &raquo;</a>
    @else
      <span class="page-link disabled">Berikutnya &raquo;</span>
    @endif
  </nav>
@endif
