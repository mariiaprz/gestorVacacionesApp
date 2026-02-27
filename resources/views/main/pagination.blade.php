<!-- Plantilla con la paginación del bootstrap descargado -->
@if ($paginator->hasPages())
<ul>
    {{-- Botón Anterior --}}
    @if ($paginator->onFirstPage())
    <li class="disabled" style="opacity: 0.5;"><span>&lt;</span></li>
    @else
    <li><a href="{{ $paginator->previousPageUrl() }}">&lt;</a></li>
    @endif

    @foreach ($elements as $element)
    @if (is_string($element))
    <li class="disabled"><span>{{ $element }}</span></li>
    @endif

    @if (is_array($element))
    @foreach ($element as $page => $url)
    @if ($page == $paginator->currentPage())
    <li class="active"><span>{{ $page }}</span></li>
    @else
    <li><a href="{{ $url }}">{{ $page }}</a></li>
    @endif
    @endforeach
    @endif
    @endforeach

    {{-- Botón Siguiente --}}
    @if ($paginator->hasMorePages())
    <li><a href="{{ $paginator->nextPageUrl() }}">&gt;</a></li>
    @else
    <li class="disabled" style="opacity: 0.5;"><span>&gt;</span></li>
    @endif
</ul>
@endif