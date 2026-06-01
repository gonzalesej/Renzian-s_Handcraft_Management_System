@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}">
        <div class="flex justify-between">
            @if ($paginator->onFirstPage())
                <span></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev">« Previous</a>
            @endif
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next">Next »</a>
            @endif
        </div>
    </nav>
@endif