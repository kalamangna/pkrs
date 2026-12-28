@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col sm:flex-row items-center justify-between gap-3">
        <p class="text-xs sm:text-sm text-slate-600">
            @if ($paginator->firstItem())
                <span class="font-semibold text-slate-900">{{ $paginator->firstItem() }}</span>&ndash;<span class="font-semibold text-slate-900">{{ $paginator->lastItem() }}</span>
                dari <span class="font-semibold text-slate-900">{{ $paginator->total() }}</span> data
            @else
                <span class="font-semibold text-slate-900">{{ $paginator->count() }}</span> data
            @endif
        </p>

        <div class="flex flex-wrap items-center justify-center sm:justify-end gap-2 w-full sm:w-auto">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true"
                      class="min-h-11 flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2 rounded-xl border border-slate-200 bg-slate-100 text-xs sm:text-sm font-semibold text-slate-400 cursor-not-allowed">
                    Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="min-h-11 flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Sebelumnya
                </a>
            @endif

            <span class="text-xs sm:text-sm font-semibold text-slate-700 px-2 whitespace-nowrap tabular-nums">
                Hal {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="min-h-11 flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2 rounded-xl border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Berikutnya
                </a>
            @else
                <span aria-disabled="true"
                      class="min-h-11 flex-1 sm:flex-none inline-flex items-center justify-center px-4 py-2 rounded-xl border border-slate-200 bg-slate-100 text-xs sm:text-sm font-semibold text-slate-400 cursor-not-allowed">
                    Berikutnya
                </span>
            @endif
        </div>
    </nav>
@endif
