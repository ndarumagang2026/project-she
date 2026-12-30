@props(['weeklyBalance'])

@php
    $chartConfig = [
        'categories' => $weeklyBalance['categories'],
        'dates' => $weeklyBalance['dates'],
        'data' => $weeklyBalance['data'],
        'seriesName' => __('tps.dashboard.weeklyChart.seriesName'),
    ];
    $formattedTotal = number_format((float) $weeklyBalance['total_kg'], 0, ',', '.');
@endphp

<div class="flex h-full flex-col justify-between rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h2 class="text-base font-semibold text-gray-900 dark:text-white/90">
                {{ __('tps.dashboard.weeklyChart.title') }}
            </h2>
            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                {{ __('tps.dashboard.weeklyChart.subtitle') }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                {{ $weeklyBalance['period_label'] }}
            </span>
        </div>
    </div>

    <div class="mt-4 w-full overflow-x-auto custom-scrollbar">
        <div
            id="tpsWeeklyBalanceChart"
            class="min-w-[320px]"
            data-dashboard-chart="tps-weekly-balance"
            data-config="{{ json_encode($chartConfig, JSON_THROW_ON_ERROR) }}"
        ></div>
    </div>

    <div class="mt-2 flex items-center justify-between border-t border-gray-100 pt-3 text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400">
        <span>{{ __('tps.dashboard.weeklyChart.total7Days', ['weight' => $formattedTotal]) }}</span>
        <span class="font-medium text-brand-700 dark:text-brand-400">{{ __('tps.dashboard.weeklyChart.windowLabel') }}</span>
    </div>
</div>
