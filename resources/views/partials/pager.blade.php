@if ($paginator->hasPages())
<nav class="actions" aria-label="Halaman">
    @unless ($paginator->onFirstPage())<a class="btn btn-outline" rel="prev" href="{{ $paginator->previousPageUrl() }}">&laquo; Sebelumnya</a>@endunless
    @if ($paginator->hasMorePages())<a class="btn btn-outline" rel="next" href="{{ $paginator->nextPageUrl() }}">Berikutnya &raquo;</a>@endif
</nav>
@endif
