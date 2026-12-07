@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row items-center justify-between gap-2.5">
        <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">
            Menampilkan
            <span class="font-bold text-slate-700 dark:text-slate-200 font-mono-num">{{ $paginator->firstItem() ?? 0 }}</span>
            –
            <span class="font-bold text-slate-700 dark:text-slate-200 font-mono-num">{{ $paginator->lastItem() ?? 0 }}</span>
            dari
            <span class="font-bold text-slate-700 dark:text-slate-200 font-mono-num">{{ method_exists($paginator, 'total') ? $paginator->total() : $paginator->count() }}</span>
            data
        </div>

        <div class="flex items-center gap-1 flex-wrap">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center justify-center h-7 min-w-[28px] px-2 rounded-lg text-xs border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 text-slate-300 dark:text-slate-600 cursor-not-allowed">
                    <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="inline-flex items-center justify-center h-7 min-w-[28px] px-2 rounded-lg text-xs border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <span class="inline-flex items-center justify-center h-7 min-w-[28px] px-2 rounded-lg text-xs text-slate-400 font-mono-num">{{ $element }}</span>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  style="background-color: var(--theme-color-1, #2563eb);"
                                  class="inline-flex items-center justify-center h-7 min-w-[28px] px-2 rounded-lg text-xs text-white font-bold font-mono-num shadow-xs">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="inline-flex items-center justify-center h-7 min-w-[28px] px-2 rounded-lg text-xs font-medium font-mono-num border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="inline-flex items-center justify-center h-7 min-w-[28px] px-2 rounded-lg text-xs border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            @else
                <span class="inline-flex items-center justify-center h-7 min-w-[28px] px-2 rounded-lg text-xs border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 text-slate-300 dark:text-slate-600 cursor-not-allowed">
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </span>
            @endif
        </div>
    </nav>
@endif
