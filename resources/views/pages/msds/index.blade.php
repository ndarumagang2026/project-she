@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="tps.msds.title" />

    <div class="space-y-6">
        <!-- Header & Primary Action -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.msds.title') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.msds.subtitle') }}
                </p>
            </div>
            <div>
                <a
                    href="{{ route('msds.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700 focus-visible:ring-3 focus-visible:ring-brand-500/25 focus-visible:outline-none"
                >
                    <x-svg.plus class="size-4" />
                    <span>{{ __('tps.msds.addButton') }}</span>
                </a>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300" role="status">
                {{ session('status') }}
            </div>
        @endif

        <!-- KPI Summary Strip -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.msds.summaryTotal') }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white/90">{{ $summary['total'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.msds.summaryDanger') }}</p>
                <p class="mt-2 text-2xl font-bold text-error-600 dark:text-error-400">{{ $summary['danger'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.msds.summaryWithPdf') }}</p>
                <p class="mt-2 text-2xl font-bold text-brand-700 dark:text-brand-400">{{ $summary['with_pdf'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.msds.summaryCovered') }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white/90">{{ $summary['categories_covered'] }}</p>
            </div>
        </div>

        <!-- Search & Filter Bar -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <form method="GET" action="{{ route('msds.index') }}" class="grid grid-cols-1 gap-3 md:grid-cols-12">
                <div class="md:col-span-5">
                    <div class="relative">
                        <span class="pointer-events-none absolute start-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <x-svg.search class="size-4" />
                        </span>
                        <input
                            type="search"
                            name="search"
                            value="{{ $filters['search'] }}"
                            placeholder="{{ __('tps.msds.searchPlaceholder') }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 ps-10 pe-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        />
                    </div>
                </div>

                <div class="md:col-span-2">
                    <select
                        name="signal_word"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    >
                        <option value="">{{ __('tps.msds.allSignals') }}</option>
                        <option value="{{ \App\Models\MsdsDocument::SIGNAL_BAHAYA }}" @selected($filters['signal_word'] === \App\Models\MsdsDocument::SIGNAL_BAHAYA)>
                            BAHAYA
                        </option>
                        <option value="{{ \App\Models\MsdsDocument::SIGNAL_PERINGATAN }}" @selected($filters['signal_word'] === \App\Models\MsdsDocument::SIGNAL_PERINGATAN)>
                            PERINGATAN
                        </option>
                    </select>
                </div>

                <div class="md:col-span-3">
                    <select
                        name="category"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    >
                        <option value="">{{ __('tps.msds.allCategories') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($filters['category'] === $category->id)>
                                {{ $category->waste_code }} — {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2 md:col-span-2">
                    <button
                        type="submit"
                        class="inline-flex h-11 flex-1 cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-4 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700"
                    >
                        {{ __('tps.common.filter') }}
                    </button>
                    @if ($filters['search'] !== '' || $filters['signal_word'] !== '' || $filters['category'] !== null)
                        <a
                            href="{{ route('msds.index') }}"
                            class="inline-flex h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                        >
                            {{ __('tps.common.reset') }}
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- MSDS Cards Grid -->
        @if ($msdsDocuments->isNotEmpty())
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($msdsDocuments as $msd)
                    @php
                        $isDanger = $msd->signal_word === \App\Models\MsdsDocument::SIGNAL_BAHAYA;
                        $signalClasses = $isDanger
                            ? 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300'
                            : 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300';
                        $pictograms = is_array($msd->ghs_pictograms) ? $msd->ghs_pictograms : [];
                    @endphp
                    <div class="flex flex-col justify-between rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs transition hover:border-brand-400 dark:border-gray-800 dark:bg-white/3 dark:hover:border-brand-600">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $signalClasses }}">
                                        {{ $msd->signal_word }}
                                    </span>
                                    @if ($msd->is_featured)
                                        <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-2.5 py-0.5 text-[11px] font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                                            {{ __('tps.msds.featuredBadge') }}
                                        </span>
                                    @endif
                                </div>
                                <span class="font-mono text-xs font-semibold text-gray-500 dark:text-gray-400">
                                    CAS: {{ $msd->cas_number }}
                                </span>
                            </div>

                            <h2 class="mt-3 text-base font-bold text-gray-900 dark:text-white/90">
                                <a href="{{ route('msds.show', $msd) }}" class="hover:text-brand-700 hover:underline dark:hover:text-brand-400">
                                    {{ $msd->chemical_name }}
                                </a>
                            </h2>

                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ $msd->chemical_formula }}
                                @if ($msd->un_number)
                                    • {{ $msd->un_number }}
                                @endif
                                @if ($msd->wasteCategory)
                                    • <span class="font-mono font-semibold text-brand-700 dark:text-brand-400">{{ $msd->wasteCategory->waste_code }}</span>
                                @endif
                            </p>

                            @if ($pictograms !== [])
                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                    @foreach ($pictograms as $code)
                                        <x-main.msds.ghs-pictogram :code="$code" size="sm" :show-label="false" />
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-3 rounded-xl bg-gray-50 p-3 text-xs dark:bg-white/3">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="text-gray-500 dark:text-gray-400">{{ __('tps.msds.field.neutralizer') }}:</span>
                                    <span class="text-end font-semibold text-brand-700 dark:text-brand-400">
                                        {{ $msd->neutralizer_agent ?? '-' }}
                                    </span>
                                </div>
                                <div class="mt-1.5 flex items-center justify-between gap-2 border-t border-gray-200/70 pt-1.5 dark:border-gray-800">
                                    <span class="text-gray-500 dark:text-gray-400">{{ __('tps.msds.linkedBatches', ['count' => $msd->waste_inventories_count]) }}</span>
                                    @if ($msd->file_path)
                                        <a
                                            href="{{ route('msds.download', $msd) }}"
                                            class="inline-flex items-center gap-1 font-semibold text-brand-700 hover:underline dark:text-brand-400"
                                        >
                                            <x-svg.paper-clip class="size-3.5" />
                                            <span>{{ __('tps.msds.downloadOriginalPdf') }}</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-gray-100 pt-3.5 dark:border-gray-800">
                            <a
                                href="{{ route('msds.show', $msd) }}"
                                class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-brand-700"
                            >
                                <x-svg.file class="size-3.5" />
                                <span>{{ __('tps.msds.viewDetail') }}</span>
                            </a>
                            <a
                                href="{{ route('msds.pdf', $msd) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-1 rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                            >
                                <x-svg.page class="size-3.5" />
                                <span>PDF</span>
                            </a>
                            <a
                                href="{{ route('msds.edit', $msd) }}"
                                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white p-2 text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                                aria-label="{{ __('tps.common.edit') }} {{ $msd->chemical_name }}"
                            >
                                <x-svg.pencil class="size-3.5" />
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($msdsDocuments->hasPages())
                <div class="rounded-2xl border border-gray-200 bg-white px-5 py-4 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                    {{ $msdsDocuments->links() }}
                </div>
            @endif
        @else
            <div class="rounded-2xl border border-gray-200 bg-white p-12 text-center shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.msds.emptyTitle') }}
                </p>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    {{ __('tps.msds.emptyDescription') }}
                </p>
            </div>
        @endif
    </div>
@endsection
