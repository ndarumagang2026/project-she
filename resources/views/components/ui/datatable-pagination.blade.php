@if ($paginator->total() > 0)
    <div class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="text-xs text-gray-500 dark:text-gray-400">
            {{ __('tps.datatable.showing', [
                'from' => number_format($paginator->firstItem() ?? 0, 0, ',', '.'),
                'to' => number_format($paginator->lastItem() ?? 0, 0, ',', '.'),
                'total' => number_format($paginator->total(), 0, ',', '.'),
            ]) }}
        </p>

        @if ($paginator->hasPages())
            <nav role="navigation" aria-label="Pagination" class="flex items-center gap-1">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span class="inline-flex h-9 items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 px-3 text-xs font-medium text-gray-400 dark:border-gray-800 dark:bg-white/3 dark:text-gray-600">
                        <x-svg.chevron-left class="size-4 rtl:rotate-180" />
                        <span class="hidden sm:inline">{{ __('tps.datatable.previous') }}</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                        class="inline-flex h-9 items-center gap-1 rounded-lg border border-gray-300 bg-white px-3 text-xs font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/5">
                        <x-svg.chevron-left class="size-4 rtl:rotate-180" />
                        <span class="hidden sm:inline">{{ __('tps.datatable.previous') }}</span>
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="inline-flex size-9 items-center justify-center text-xs text-gray-400 dark:text-gray-500">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page"
                                    class="inline-flex size-9 items-center justify-center rounded-lg bg-brand-600 text-xs font-semibold text-white shadow-theme-xs">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                    class="inline-flex size-9 items-center justify-center rounded-lg border border-gray-200 bg-white text-xs font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/5">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                        class="inline-flex h-9 items-center gap-1 rounded-lg border border-gray-300 bg-white px-3 text-xs font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/5">
                        <span class="hidden sm:inline">{{ __('tps.datatable.next') }}</span>
                        <x-svg.chevron-right class="size-4 rtl:rotate-180" />
                    </a>
                @else
                    <span class="inline-flex h-9 items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 px-3 text-xs font-medium text-gray-400 dark:border-gray-800 dark:bg-white/3 dark:text-gray-600">
                        <span class="hidden sm:inline">{{ __('tps.datatable.next') }}</span>
                        <x-svg.chevron-right class="size-4 rtl:rotate-180" />
                    </span>
                @endif
            </nav>
        @endif
    </div>
@endif
