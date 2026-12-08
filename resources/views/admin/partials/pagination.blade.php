@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Страницы списка">
        @if ($paginator->onFirstPage())
            <span>Назад</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Назад</a>
        @endif
        <span>Страница {{ $paginator->currentPage() }} из {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Далее</a>
        @else
            <span>Далее</span>
        @endif
    </nav>
@endif
