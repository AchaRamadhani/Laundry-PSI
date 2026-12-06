@props(['paginator', 'label' => 'data'])

@php
    $currentPage = $paginator->currentPage();
    $lastPage = $paginator->lastPage();
    $visiblePages = [];

    if ($lastPage <= 7) {
        $visiblePages = range(1, max(1, $lastPage));
    } else {
        $visiblePages[] = 1;

        if ($currentPage > 3) {
            $visiblePages[] = '...';
        }

        $windowStart = max(2, $currentPage - 1);
        $windowEnd = min($lastPage - 1, $currentPage + 1);

        if ($currentPage <= 3) {
            $windowStart = 2;
            $windowEnd = 4;
        } elseif ($currentPage >= $lastPage - 2) {
            $windowStart = $lastPage - 3;
            $windowEnd = $lastPage - 1;
        }

        for ($page = $windowStart; $page <= $windowEnd; $page++) {
            $visiblePages[] = $page;
        }

        if ($currentPage < $lastPage - 2) {
            $visiblePages[] = '...';
        }

        $visiblePages[] = $lastPage;
    }
@endphp

<div class="admin-pagination">
    <span class="admin-pagination-summary">
        Menampilkan {{ $paginator->firstItem() ?? 0 }}&ndash;{{ $paginator->lastItem() ?? 0 }} dari {{ number_format($paginator->total(), 0, ',', '.') }} {{ $label }}
    </span>

    @if ($paginator->hasPages())
        <nav class="admin-pagination-nav" aria-label="Navigasi halaman">
            @if ($paginator->onFirstPage())
                <span class="page-arrow disabled" aria-hidden="true"><span class="pagination-chevron previous"></span></span>
            @else
                <a class="page-arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"><span class="pagination-chevron previous" aria-hidden="true"></span></a>
            @endif

            @foreach ($visiblePages as $page)
                @if (is_string($page))
                    <span class="page-ellipsis" aria-hidden="true">{{ $page }}</span>
                @elseif ($page === $currentPage)
                    <span class="current" aria-current="page" aria-label="Halaman {{ $page }}">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="page-arrow" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"><span class="pagination-chevron next" aria-hidden="true"></span></a>
            @else
                <span class="page-arrow disabled" aria-hidden="true"><span class="pagination-chevron next"></span></span>
            @endif
        </nav>
    @endif
</div>
