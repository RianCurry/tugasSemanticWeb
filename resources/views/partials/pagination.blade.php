@if ($paginator->hasPages())
    <nav class="pager" aria-label="Navigasi halaman">
        @if ($paginator->onFirstPage())
            <span class="pager-disabled">‹ Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Sebelumnya</a>
        @endif

        <span class="pager-info">
            Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
            · {{ $paginator->total() }} data
        </span>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya ›</a>
        @else
            <span class="pager-disabled">Berikutnya ›</span>
        @endif
    </nav>
@endif
