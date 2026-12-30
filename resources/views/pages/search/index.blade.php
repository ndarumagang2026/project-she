@extends('layouts.app')

@section('content')
    @php
        $query = $results['query'];
        $counts = $results['counts'];

        $inventoriesBaseUrl = \Illuminate\Support\Facades\Route::has('inventories.index')
            ? route('inventories.index', ['search' => $query])
            : url('/inventories');
        $msdsBaseUrl = \Illuminate\Support\Facades\Route::has('msds.index')
            ? route('msds.index', ['search' => $query])
            : url('/msds');
        $documentsBaseUrl = \Illuminate\Support\Facades\Route::has('documents.index')
            ? route('documents.index', ['search' => $query])
            : url('/documents');
        $spillsBaseUrl = \Illuminate\Support\Facades\Route::has('spills.index')
            ? route('spills.index', ['search' => $query])
            : url('/spills');
    @endphp

    <x-common.page-breadcrumb pageTitle="tps.search.title" :show-title="false" />

    <div class="space-y-6">
        <!-- Header & Search Bar -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
            <h1 class="text-title-sm font-semibold text-gray-900 dark:text-white/90">
                {{ __('tps.search.title') }}
            </h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                {{ __('tps.search.subtitle') }}
            </p>

            <form method="GET" action="{{ route('global.search') }}" class="mt-4 flex flex-col gap-3 sm:flex-row">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute start-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                        <x-svg.search class="size-4" />
                    </span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $query }}"
                        placeholder="{{ __('tps.search.placeholder') }}"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 ps-10 pe-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                        autofocus
                    />
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="inline-flex h-11 cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700"
                    >
                        {{ __('tps.search.submitButton') }}
                    </button>
                    @if ($query !== '')
                        <a
                            href="{{ route('global.search') }}"
                            class="inline-flex h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/5"
                        >
                            {{ __('tps.common.reset') }}
                        </a>
                    @endif
                </div>
            </form>

            @if ($query !== '')
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('tps.search.resultSummary', ['total' => $counts['total'], 'query' => $query]) }}
                    </p>
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-0.5 font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            {{ __('tps.search.groupInventories') }}: {{ $counts['inventories'] }}
                        </span>
                        <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-0.5 font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            {{ __('tps.search.groupMsds') }}: {{ $counts['msds'] }}
                        </span>
                        <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-0.5 font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            {{ __('tps.search.groupCompliance') }}: {{ $counts['compliance'] }}
                        </span>
                        <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-0.5 font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                            {{ __('tps.search.groupSpills') }}: {{ $counts['spills'] }}
                        </span>
                    </div>
                </div>
            @endif
        </div>

        @if ($query === '')
            <!-- Empty Prompt State -->
            <div class="rounded-2xl border border-gray-200 bg-white p-10 text-center shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <div class="mx-auto mb-3 flex size-12 items-center justify-center rounded-full bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-300">
                    <x-svg.search class="size-6" />
                </div>
                <h2 class="text-base font-semibold text-gray-900 dark:text-white/90">
                    {{ __('tps.search.promptTitle') }}
                </h2>
                <p class="mx-auto mt-1.5 max-w-xl text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.search.promptDescription') }}
                </p>
            </div>
        @elseif ($counts['total'] === 0)
            <!-- No Results State -->
            <div class="rounded-2xl border border-gray-200 bg-white p-10 text-center shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <div class="mx-auto mb-3 flex size-12 items-center justify-center rounded-full bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400">
                    <x-svg.search class="size-6" />
                </div>
                <h2 class="text-base font-semibold text-gray-900 dark:text-white/90">
                    {{ __('tps.search.emptyTitle') }}
                </h2>
                <p class="mx-auto mt-1.5 max-w-lg text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.search.emptyDescription') }}
                </p>
            </div>
        @else
            <!-- 1. Waste Inventories Results -->
            @if ($results['inventories']->isNotEmpty())
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-semibold text-gray-900 dark:text-white/90">
                                {{ __('tps.search.groupInventories') }}
                            </h2>
                            <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-2 py-0.5 text-xs font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                                {{ $counts['inventories'] }}
                            </span>
                        </div>
                        <a href="{{ $inventoriesBaseUrl }}" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:underline dark:text-brand-400">
                            <span>{{ __('tps.search.openModule') }}</span>
                            <x-svg.arrow-right class="size-3.5 rtl:rotate-180" />
                        </a>
                    </div>

                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($results['inventories'] as $inventory)
                            @php
                                $statusLabel = match ($inventory->status) {
                                    \App\Models\WasteInventory::STATUS_DISPOSED => __('tps.search.statusDisposed'),
                                    \App\Models\WasteInventory::STATUS_SCHEDULED_PICKUP => __('tps.search.statusScheduledPickup'),
                                    default => __('tps.search.statusStored'),
                                };
                                $statusClasses = match ($inventory->status) {
                                    \App\Models\WasteInventory::STATUS_DISPOSED => 'border-gray-200 bg-gray-100 text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                    \App\Models\WasteInventory::STATUS_SCHEDULED_PICKUP => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
                                    default => $inventory->isExpiringSoon(15)
                                        ? 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300'
                                        : 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
                                };
                                $itemUrl = \Illuminate\Support\Facades\Route::has('inventories.show')
                                    ? route('inventories.show', $inventory)
                                    : $inventoriesBaseUrl;
                            @endphp
                            <div class="flex flex-col gap-2 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-xs font-bold text-brand-700 dark:text-brand-400">
                                            {{ $inventory->wasteCategory?->waste_code ?? '-' }}
                                        </span>
                                        <a href="{{ $itemUrl }}" class="text-sm font-semibold text-gray-900 hover:text-brand-700 hover:underline dark:text-white/90 dark:hover:text-brand-400">
                                            {{ $inventory->wasteCategory?->name ?? '-' }}
                                        </a>
                                        <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[11px] font-semibold {{ $statusClasses }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        {{ $inventory->batch_number }}
                                        • {{ number_format((float) $inventory->weight_kg, 0, ',', '.') }} kg ({{ $inventory->package_count }} {{ $inventory->package_type }})
                                        • {{ $inventory->storageZone?->code ?? '-' }}
                                    </p>
                                </div>
                                <a href="{{ $itemUrl }}" class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-white/10">
                                    <span>{{ __('tps.search.viewDetail') }}</span>
                                    <x-svg.arrow-right class="size-3.5 rtl:rotate-180" />
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- 2. MSDS Documents Results -->
            @if ($results['msds']->isNotEmpty())
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-semibold text-gray-900 dark:text-white/90">
                                {{ __('tps.search.groupMsds') }}
                            </h2>
                            <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-2 py-0.5 text-xs font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                                {{ $counts['msds'] }}
                            </span>
                        </div>
                        <a href="{{ $msdsBaseUrl }}" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:underline dark:text-brand-400">
                            <span>{{ __('tps.search.openModule') }}</span>
                            <x-svg.arrow-right class="size-3.5 rtl:rotate-180" />
                        </a>
                    </div>

                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($results['msds'] as $msdsDoc)
                            @php
                                $msdsItemUrl = \Illuminate\Support\Facades\Route::has('msds.show')
                                    ? route('msds.show', $msdsDoc)
                                    : $msdsBaseUrl;
                            @endphp
                            <div class="flex flex-col gap-2 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ $msdsItemUrl }}" class="text-sm font-semibold text-gray-900 hover:text-brand-700 hover:underline dark:text-white/90 dark:hover:text-brand-400">
                                            {{ $msdsDoc->chemical_name }}
                                        </a>
                                        <span class="inline-flex items-center rounded-full border border-error-200 bg-error-50 px-2 py-0.5 text-[11px] font-semibold text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300">
                                            {{ $msdsDoc->signal_word }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        CAS: {{ $msdsDoc->cas_number }}
                                        @if ($msdsDoc->un_number)
                                            • {{ $msdsDoc->un_number }}
                                        @endif
                                        @if ($msdsDoc->wasteCategory)
                                            • {{ $msdsDoc->wasteCategory->waste_code }}
                                        @endif
                                        @if ($msdsDoc->neutralizer_agent)
                                            • {{ __('tps.search.neutralizerPrefix') }} {{ $msdsDoc->neutralizer_agent }}
                                        @endif
                                    </p>
                                </div>
                                <a href="{{ $msdsItemUrl }}" class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-white/10">
                                    <span>{{ __('tps.search.viewDetail') }}</span>
                                    <x-svg.arrow-right class="size-3.5 rtl:rotate-180" />
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- 3. Compliance & ISO Documents Results -->
            @if ($results['compliance']->isNotEmpty())
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-semibold text-gray-900 dark:text-white/90">
                                {{ __('tps.search.groupCompliance') }}
                            </h2>
                            <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-2 py-0.5 text-xs font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                                {{ $counts['compliance'] }}
                            </span>
                        </div>
                        <a href="{{ $documentsBaseUrl }}" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:underline dark:text-brand-400">
                            <span>{{ __('tps.search.openModule') }}</span>
                            <x-svg.arrow-right class="size-3.5 rtl:rotate-180" />
                        </a>
                    </div>

                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($results['compliance'] as $doc)
                            @php
                                $docUrl = \Illuminate\Support\Facades\Route::has('documents.show')
                                    ? route('documents.show', $doc)
                                    : $documentsBaseUrl;
                                $docStatusClasses = match ($doc->status) {
                                    \App\Models\ComplianceDocument::STATUS_KEDALUWARSA => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
                                    \App\Models\ComplianceDocument::STATUS_AKAN_BERAKHIR => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
                                    default => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
                                };
                                $docStatusLabel = match ($doc->status) {
                                    \App\Models\ComplianceDocument::STATUS_KEDALUWARSA => __('tps.dashboard.complianceCard.statusKedaluwarsa'),
                                    \App\Models\ComplianceDocument::STATUS_AKAN_BERAKHIR => __('tps.dashboard.complianceCard.statusAkanBerakhir'),
                                    default => __('tps.dashboard.complianceCard.statusAktif'),
                                };
                            @endphp
                            <div class="flex flex-col gap-2 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-xs font-bold text-gray-600 dark:text-gray-300">
                                            {{ $doc->doc_code }}
                                        </span>
                                        <a href="{{ $docUrl }}" class="text-sm font-semibold text-gray-900 hover:text-brand-700 hover:underline dark:text-white/90 dark:hover:text-brand-400">
                                            {{ $doc->title }}
                                        </a>
                                        <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[11px] font-semibold {{ $docStatusClasses }}">
                                            {{ $docStatusLabel }}
                                        </span>
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        {{ $doc->registration_number }} • {{ $doc->issuer }}
                                    </p>
                                </div>
                                <a href="{{ $docUrl }}" class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-white/10">
                                    <span>{{ __('tps.search.viewDetail') }}</span>
                                    <x-svg.arrow-right class="size-3.5 rtl:rotate-180" />
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- 4. Spill Incidents Results -->
            @if ($results['spills']->isNotEmpty())
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
                    <div class="mb-4 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-semibold text-gray-900 dark:text-white/90">
                                {{ __('tps.search.groupSpills') }}
                            </h2>
                            <span class="inline-flex items-center rounded-full border border-warning-200 bg-warning-50 px-2 py-0.5 text-xs font-semibold text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300">
                                {{ $counts['spills'] }}
                            </span>
                        </div>
                        <a href="{{ $spillsBaseUrl }}" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:underline dark:text-brand-400">
                            <span>{{ __('tps.search.openModule') }}</span>
                            <x-svg.arrow-right class="size-3.5 rtl:rotate-180" />
                        </a>
                    </div>

                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($results['spills'] as $spill)
                            @php
                                $spillUrl = \Illuminate\Support\Facades\Route::has('spills.show')
                                    ? route('spills.show', $spill)
                                    : $spillsBaseUrl;
                                $spillStatusLabel = match ($spill->status) {
                                    \App\Models\SpillIncident::STATUS_SELESAI => __('tps.search.spillSelesai'),
                                    \App\Models\SpillIncident::STATUS_DALAM_PENANGANAN => __('tps.search.spillDalamPenanganan'),
                                    default => __('tps.search.spillDilaporkan'),
                                };
                                $spillStatusClasses = match ($spill->status) {
                                    \App\Models\SpillIncident::STATUS_SELESAI => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
                                    \App\Models\SpillIncident::STATUS_DALAM_PENANGANAN => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
                                    default => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
                                };
                            @endphp
                            <div class="flex flex-col gap-2 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-mono text-xs font-bold text-gray-700 dark:text-gray-300">
                                            {{ $spill->incident_code }}
                                        </span>
                                        <a href="{{ $spillUrl }}" class="text-sm font-semibold text-gray-900 hover:text-brand-700 hover:underline dark:text-white/90 dark:hover:text-brand-400">
                                            {{ $spill->chemical_name }}
                                        </a>
                                        <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[11px] font-semibold {{ $spillStatusClasses }}">
                                            {{ $spillStatusLabel }}
                                        </span>
                                        @if ($spill->requires_dlh_report)
                                            <span class="inline-flex items-center rounded-full border border-error-200 bg-error-50 px-2 py-0.5 text-[11px] font-semibold text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300">
                                                {{ __('tps.search.dlhRequired') }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        {{ $spill->location_detail }} • {{ $spill->volume_label }} • {{ __('tps.search.reporterPrefix') }} {{ $spill->reporter_name }}
                                    </p>
                                </div>
                                <a href="{{ $spillUrl }}" class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-gray-200 bg-gray-50 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-white/10">
                                    <span>{{ __('tps.search.viewDetail') }}</span>
                                    <x-svg.arrow-right class="size-3.5 rtl:rotate-180" />
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
    </div>
@endsection
