@props(['occupancyGauge'])

@php
    $statusLabel = match ($occupancyGauge['status']) {
        'penuh' => __('tps.dashboard.occupancy.statusPenuh'),
        'waspada' => __('tps.dashboard.occupancy.statusWaspada'),
        default => __('tps.dashboard.occupancy.statusAman'),
    };

    $statusBadgeClasses = match ($occupancyGauge['status']) {
        'penuh' => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
        'waspada' => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
        default => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
    };

    $dotClass = match ($occupancyGauge['status']) {
        'penuh' => 'bg-error-600 dark:bg-error-400',
        'waspada' => 'bg-warning-600 dark:bg-warning-400',
        default => 'bg-brand-600 dark:bg-brand-400',
    };

    $usedTons = number_format((float) $occupancyGauge['used_tons'], 2, ',', '.');
    $remainingTons = number_format((float) $occupancyGauge['remaining_tons'], 2, ',', '.');
    $usedKg = number_format((float) $occupancyGauge['used_kg'], 0, ',', '.');

    $gaugeConfig = [
        'series' => $occupancyGauge['series'],
        'percentage' => $occupancyGauge['percentage'],
        'usedLabel' => __('tps.dashboard.occupancy.usedLabel', ['tons' => $usedTons]),
        'status' => $occupancyGauge['status'],
    ];
@endphp

<div class="flex h-full flex-col justify-between rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
    <div class="flex items-center justify-between gap-2">
        <h2 class="text-base font-semibold text-gray-900 dark:text-white/90">
            {{ __('tps.dashboard.occupancy.title') }}
        </h2>
        <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $statusBadgeClasses }}">
            {{ $statusLabel }}
        </span>
    </div>

    <div class="my-2 flex items-center justify-center">
        <div
            id="tpsOccupancyGaugeChart"
            class="w-full max-w-[240px]"
            data-dashboard-chart="tps-occupancy-gauge"
            data-config="{{ json_encode($gaugeConfig, JSON_THROW_ON_ERROR) }}"
        ></div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 pt-3 text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400">
        <span class="inline-flex items-center gap-1.5">
            <span class="size-2.5 rounded-full {{ $dotClass }}"></span>
            <span>{{ __('tps.dashboard.occupancy.usedLegend', ['kg' => $usedKg]) }}</span>
        </span>
        <span class="inline-flex items-center gap-1.5">
            <span class="size-2.5 rounded-full bg-gray-200 dark:bg-gray-700"></span>
            <span>{{ __('tps.dashboard.occupancy.remainingLegend', ['tons' => $remainingTons]) }}</span>
        </span>
    </div>
</div>
