@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Pagination Navigation" style="background: none; padding: 0;">
        @if ($paginator->onFirstPage())
            <span class="pagination-disabled">« Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">« Sebelumnya</a>
        @endif

        <span class="pagination-current">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
        </span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya »</a>
        @else
            <span class="pagination-disabled">Berikutnya »</span>
        @endif
    </nav>
@endif