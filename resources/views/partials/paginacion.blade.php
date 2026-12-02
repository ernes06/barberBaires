{{-- Pie de los listados: un texto a la izquierda y Anterior / Siguiente a la derecha. Recibe $paginas (un paginador) y $texto. --}}
<div class="paginacion">
    <p class="paginacion-texto">{{ $texto }}</p>

    @if ($paginas->hasPages())
        <nav class="paginacion-botones" aria-label="Páginas">
            @if ($paginas->onFirstPage())
                <span class="btn-bb btn-bb-linea" aria-disabled="true"><x-icono nombre="flecha-izquierda" /> Anterior</span>
            @else
                <a href="{{ $paginas->previousPageUrl() }}" class="btn-bb btn-bb-linea" rel="prev"><x-icono nombre="flecha-izquierda" /> Anterior</a>
            @endif

            <span class="paginacion-pagina">Página {{ $paginas->currentPage() }} de {{ $paginas->lastPage() }}</span>

            @if ($paginas->hasMorePages())
                <a href="{{ $paginas->nextPageUrl() }}" class="btn-bb btn-bb-linea" rel="next">Siguiente <x-icono nombre="flecha" /></a>
            @else
                <span class="btn-bb btn-bb-linea" aria-disabled="true">Siguiente <x-icono nombre="flecha" /></span>
            @endif
        </nav>
    @endif
</div>
