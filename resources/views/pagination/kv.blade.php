@if ($paginator->hasPages())
  @php
    $pageUrl = fn ($page) => $page == 1 ? route('posts.index') : route('posts.page', ['page' => $page]);
    $isFiltered = $query !== '';
  @endphp
  @if ($isFiltered)
    <form action="{{ route('posts.index') }}" method="POST">
      @csrf
      <input type="hidden" name="q" value="{{ $query }}">
  @endif
  <nav aria-label="Pagination">
    @if ($paginator->onFirstPage())
      <span class="is-disabled">Prev</span>
    @elseif ($isFiltered)
      <button type="submit" formaction="{{ $pageUrl($paginator->currentPage() - 1) }}">Prev</button>
    @else
      <a href="{{ $pageUrl($paginator->currentPage() - 1) }}" rel="prev">Prev</a>
    @endif

    @foreach ($elements as $element)
      @if (is_string($element))
        <span class="is-disabled">{{ $element }}</span>
      @endif

      @if (is_array($element))
        @foreach (array_keys($element) as $page)
          @if ($page == $paginator->currentPage())
            <span aria-current="page">{{ $page }}</span>
          @elseif ($isFiltered)
            <button type="submit" formaction="{{ $pageUrl($page) }}">{{ $page }}</button>
          @else
            <a href="{{ $pageUrl($page) }}">{{ $page }}</a>
          @endif
        @endforeach
      @endif
    @endforeach

    @if (!$paginator->hasMorePages())
      <span class="is-disabled">Next</span>
    @elseif ($isFiltered)
      <button type="submit" formaction="{{ $pageUrl($paginator->currentPage() + 1) }}">Next</button>
    @else
      <a href="{{ $pageUrl($paginator->currentPage() + 1) }}" rel="next">Next</a>
    @endif
  </nav>
  @if ($isFiltered)
    </form>
  @endif
@endif
