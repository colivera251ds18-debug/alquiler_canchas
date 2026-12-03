@if ($paginator->hasPages())
    <nav>
        <ul>
            @unless ($paginator->onFirstPage())
                <li><a href="{{ $paginator->previousPageUrl() }}">« Anterior</a></li>
            @endunless
            <li>Página {{ $paginator->currentPage() }}
                de {{ $paginator->lastPage() }}</li>
            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}">Siguiente »</a></li>
            @endif
        </ul>
    </nav>
@endif
