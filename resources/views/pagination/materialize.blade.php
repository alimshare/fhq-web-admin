{{-- Paginator bergaya Materialize (dipakai lewat $paginator->links('pagination.materialize')) --}}
@if ($paginator->hasPages())
<ul class="pagination">

    {{-- Sebelumnya --}}
    @if ($paginator->onFirstPage())
        <li class="disabled"><a href="#!"><i class="mdi-navigation-chevron-left"></i></a></li>
    @else
        <li class="waves-effect"><a href="{{ $paginator->previousPageUrl() }}" rel="prev"><i class="mdi-navigation-chevron-left"></i></a></li>
    @endif

    {{-- Nomor halaman --}}
    @foreach ($elements as $element)
        @if (is_string($element))
            <li class="disabled"><a href="#!">{{ $element }}</a></li>
        @endif

        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <li class="active"><a href="#!">{{ $page }}</a></li>
                @else
                    <li class="waves-effect"><a href="{{ $url }}">{{ $page }}</a></li>
                @endif
            @endforeach
        @endif
    @endforeach

    {{-- Berikutnya --}}
    @if ($paginator->hasMorePages())
        <li class="waves-effect"><a href="{{ $paginator->nextPageUrl() }}" rel="next"><i class="mdi-navigation-chevron-right"></i></a></li>
    @else
        <li class="disabled"><a href="#!"><i class="mdi-navigation-chevron-right"></i></a></li>
    @endif

</ul>
@endif
