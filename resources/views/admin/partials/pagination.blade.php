<nav class="admin-pagination" aria-label="Pagination de la liste">
  <span>
    @if (!$paginator->total())
      Aucun élément
    @elseif ($paginator->count())
      {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} sur {{ $paginator->total() }} ·
      Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}
    @else
      <a href="{{ $paginator->url(1) }}">Revenir à la première page</a>
    @endif
  </span>
  <div class="admin-pagination-controls">
    @if ($paginator->onFirstPage())
      <span aria-disabled="true">Précédent</span>
    @else
      <a rel="prev" href="{{ $paginator->previousPageUrl() }}">Précédent</a>
    @endif

    @foreach ($elements as $element)
      @if (is_string($element))
        <span class="admin-page-number" aria-hidden="true">…</span>
      @else
        @foreach ($element as $page => $url)
          @if ($page == $paginator->currentPage())
            <span class="admin-page-number" aria-current="page">{{ $page }}</span>
          @else
            <a class="admin-page-number" href="{{ $url }}" aria-label="Page {{ $page }}">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    @if ($paginator->hasMorePages())
      <a rel="next" href="{{ $paginator->nextPageUrl() }}">Suivant</a>
    @else
      <span aria-disabled="true">Suivant</span>
    @endif
  </div>
</nav>
