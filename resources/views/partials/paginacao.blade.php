@if ($paginator->hasPages())
    <nav class="mt-4 flex items-center justify-between gap-3 text-sm print:hidden" aria-label="Paginação">
        @if ($paginator->onFirstPage())
            <span class="btn opacity-40">Anterior</span>
        @else
            <a class="btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>
        @endif

        <span class="text-slate-600">Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }} ({{ $paginator->total() }} registros)</span>

        @if ($paginator->hasMorePages())
            <a class="btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Próxima</a>
        @else
            <span class="btn opacity-40">Próxima</span>
        @endif
    </nav>
@endif
