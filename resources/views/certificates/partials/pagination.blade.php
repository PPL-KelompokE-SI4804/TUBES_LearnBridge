{{-- PBI 14 - Pagination daftar sertifikat (dipakai lewat $certificates->links(...)). --}}
@if($paginator->hasPages())
<nav class="cert-pagination" aria-label="Navigasi halaman sertifikat">
    <p>Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} sertifikat</p>
    <div class="cert-pages">
        @if($paginator->onFirstPage())
        <span class="cert-page is-disabled" aria-disabled="true">‹ Sebelumnya</span>
        @else
        <a class="cert-page" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹ Sebelumnya</a>
        @endif

        @foreach($elements as $element)
            @if(is_string($element))
            <span class="cert-page is-gap">{{ $element }}</span>
            @endif
            @if(is_array($element))
                @foreach($element as $page => $url)
                    @if($page == $paginator->currentPage())
                    <span class="cert-page is-current" aria-current="page">{{ $page }}</span>
                    @else
                    <a class="cert-page" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if($paginator->hasMorePages())
        <a class="cert-page" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya ›</a>
        @else
        <span class="cert-page is-disabled" aria-disabled="true">Berikutnya ›</span>
        @endif
    </div>
</nav>
@endif
