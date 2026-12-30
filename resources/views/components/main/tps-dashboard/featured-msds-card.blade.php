@props(['msds'])

@php
    $msdsIndexUrl = \Illuminate\Support\Facades\Route::has('msds.index')
        ? route('msds.index')
        : url('/msds');
    $msdsDetailUrl = $msds !== null && \Illuminate\Support\Facades\Route::has('msds.show')
        ? route('msds.show', $msds)
        : $msdsIndexUrl;

    $primaryInventory = $msds?->wasteInventories?->first();
    $primaryZone = $primaryInventory?->storageZone;
    $ppe = is_array($msds?->required_ppe) ? $msds->required_ppe : [];
    $ppeSummary = collect([$ppe['eye_face'] ?? null, $ppe['hands'] ?? null, $ppe['body_feet'] ?? null])
        ->filter()
        ->take(2)
        ->implode(', ');
@endphp

<div class="flex h-full flex-col justify-between rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
    @if ($msds !== null)
        <div>
            <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                <span class="inline-flex items-center rounded-full border border-error-200 bg-error-50 px-2.5 py-0.5 text-xs font-semibold text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300">
                    {{ __('tps.dashboard.featuredMsds.priorityBadge', ['signal' => $msds->signal_word]) }}
                </span>
                <span class="font-mono text-xs font-semibold text-gray-500 dark:text-gray-400">
                    CAS: {{ $msds->cas_number }}
                </span>
            </div>

            <h2 class="text-base font-bold text-gray-900 dark:text-white/90">
                {{ __('tps.dashboard.featuredMsds.titlePrefix') }} {{ $msds->chemical_name }}
            </h2>

            <p class="mt-1.5 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                {{ __('tps.dashboard.featuredMsds.wasteCodeLabel') }}
                <strong class="font-semibold text-gray-800 dark:text-white/90">
                    {{ $msds->wasteCategory?->waste_code ?? '-' }}
                    @if ($msds->wasteCategory?->name)
                        ({{ $msds->wasteCategory->name }})
                    @endif
                </strong>
                @if ($primaryZone !== null)
                    • {{ $primaryZone->code }} ({{ $primaryZone->name }})
                @endif
            </p>

            <div class="mt-4 space-y-2.5 rounded-xl border border-gray-100 bg-gray-50 p-3.5 text-xs dark:border-gray-800 dark:bg-white/3">
                <div class="flex flex-col gap-0.5 sm:flex-row sm:items-start sm:justify-between sm:gap-3">
                    <span class="shrink-0 text-gray-500 dark:text-gray-400">{{ __('tps.dashboard.featuredMsds.ppeLabel') }}</span>
                    <span class="text-start font-semibold text-gray-800 sm:text-end dark:text-white/90">
                        {{ $ppeSummary !== '' ? $ppeSummary : '-' }}
                    </span>
                </div>
                <div class="flex flex-col gap-0.5 border-t border-gray-200/70 pt-2 sm:flex-row sm:items-start sm:justify-between sm:gap-3 dark:border-gray-800">
                    <span class="shrink-0 text-gray-500 dark:text-gray-400">{{ __('tps.dashboard.featuredMsds.neutralizerLabel') }}</span>
                    <span class="text-start font-semibold text-brand-700 sm:text-end dark:text-brand-400">
                        {{ $msds->neutralizer_agent ?? '-' }}
                    </span>
                </div>
            </div>
        </div>

        <a
            href="{{ $msdsDetailUrl }}"
            class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-brand-700 focus-visible:ring-3 focus-visible:ring-brand-500/25 focus-visible:outline-none"
        >
            <x-svg.file class="size-4" />
            <span>{{ __('tps.dashboard.featuredMsds.action') }}</span>
        </a>
    @else
        <div class="flex flex-1 flex-col items-center justify-center py-6 text-center">
            <p class="text-sm font-semibold text-gray-800 dark:text-white/90">
                {{ __('tps.dashboard.featuredMsds.emptyTitle') }}
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                {{ __('tps.dashboard.featuredMsds.emptyDescription') }}
            </p>
        </div>
    @endif
</div>
