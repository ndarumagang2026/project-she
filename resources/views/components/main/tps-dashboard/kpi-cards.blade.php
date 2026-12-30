@props(['kpi'])

@php
    $inventoriesUrl = \Illuminate\Support\Facades\Route::has('inventories.index')
        ? route('inventories.index')
        : url('/inventories');
    $msdsUrl = \Illuminate\Support\Facades\Route::has('msds.index')
        ? route('msds.index')
        : url('/msds');
    $documentsUrl = \Illuminate\Support\Facades\Route::has('documents.index')
        ? route('documents.index')
        : url('/documents');

    $formattedWeight = number_format((float) $kpi['total_weight_kg'], 0, ',', '.');
    $formattedCapacity = number_format((float) $kpi['capacity_kg'], 0, ',', '.');
    $formattedOccupancy = number_format((float) $kpi['occupancy_percentage'], 1, '.', '');
    $formattedMsdsPct = number_format((float) $kpi['msds_completeness_percentage'], 1, '.', '');
    if (str_ends_with($formattedMsdsPct, '.0')) {
        $formattedMsdsPct = substr($formattedMsdsPct, 0, -2);
    }

    $urgent = $kpi['most_urgent_batch'];
    $hasExpiring = (int) $kpi['expiring_count'] > 0;

    $complianceStatusLabel = match ($kpi['compliance_status']) {
        'aktif' => __('tps.dashboard.kpi.complianceStatusAktif'),
        'akan_berakhir' => __('tps.dashboard.kpi.complianceStatusAkanBerakhir'),
        'kedaluwarsa' => __('tps.dashboard.kpi.complianceStatusKedaluwarsa'),
        default => __('tps.dashboard.kpi.complianceStatusBelumAda'),
    };

    $complianceBadgeClasses = match ($kpi['compliance_status']) {
        'aktif' => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
        'akan_berakhir' => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
        'kedaluwarsa' => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
        default => 'border-gray-200 bg-gray-100 text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300',
    };
@endphp

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <!-- KPI 1: Total Stok Limbah B3 (Solid SHE Emerald, No Gradient) -->
    <a
        href="{{ $inventoriesUrl }}"
        class="group flex flex-col justify-between rounded-2xl border border-brand-700 bg-brand-700 p-5 text-white shadow-theme-xs transition hover:bg-brand-800 dark:border-brand-700 dark:bg-brand-800 dark:hover:bg-brand-900"
    >
        <div class="flex items-center justify-between gap-2">
            <span class="text-sm font-medium text-brand-100">
                {{ __('tps.dashboard.kpi.totalStockTitle') }}
            </span>
            <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-white text-brand-900 transition group-hover:scale-105">
                <x-svg.arrow-right class="size-4 -rotate-45 rtl:rotate-135" />
            </span>
        </div>

        <div class="mt-3 text-3xl font-bold tracking-tight text-white">
            {{ $formattedWeight }}
            <span class="text-base font-medium text-brand-200">kg</span>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-brand-100">
            <span class="inline-flex items-center rounded-full bg-white/15 px-2.5 py-0.5 font-semibold text-white">
                {{ $formattedOccupancy }}%
            </span>
            <span>{{ __('tps.dashboard.kpi.capacitySubtitle', ['capacity' => $formattedCapacity]) }}</span>
        </div>
    </a>

    <!-- KPI 2: Jenis Limbah & Kelengkapan MSDS -->
    <a
        href="{{ $msdsUrl }}"
        class="group flex flex-col justify-between rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs transition hover:border-brand-500 dark:border-gray-800 dark:bg-white/3 dark:hover:border-brand-500/60"
    >
        <div class="flex items-center justify-between gap-2">
            <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                {{ __('tps.dashboard.kpi.wasteMsdsTitle') }}
            </span>
            <span class="flex size-8 shrink-0 items-center justify-center rounded-full border border-gray-200 text-gray-600 transition group-hover:border-brand-200 group-hover:bg-brand-50 group-hover:text-brand-700 dark:border-gray-700 dark:text-gray-300 dark:group-hover:border-brand-500/30 dark:group-hover:bg-brand-500/15 dark:group-hover:text-brand-300">
                <x-svg.arrow-right class="size-4 -rotate-45 rtl:rotate-135" />
            </span>
        </div>

        <div class="mt-3 text-3xl font-bold tracking-tight text-gray-900 dark:text-white/90">
            {{ $kpi['total_categories'] }}
            <span class="text-base font-medium text-gray-400 dark:text-gray-500">{{ __('tps.dashboard.kpi.wasteCodesUnit') }}</span>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
            <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-2.5 py-0.5 font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                {{ $formattedMsdsPct }}%
            </span>
            <span>{{ __('tps.dashboard.kpi.msdsSubtitle', ['covered' => $kpi['categories_with_msds'], 'total' => $kpi['total_categories']]) }}</span>
        </div>
    </a>

    <!-- KPI 3: Wajib Angkut (<= 15 Hari) -->
    <a
        href="{{ $inventoriesUrl }}"
        class="group flex flex-col justify-between rounded-2xl border bg-white p-5 shadow-theme-xs transition dark:bg-white/3 {{ $hasExpiring ? 'border-warning-300 hover:border-warning-500 dark:border-warning-500/40 dark:hover:border-warning-400' : 'border-gray-200 hover:border-brand-500 dark:border-gray-800 dark:hover:border-brand-500/60' }}"
    >
        <div class="flex items-center justify-between gap-2">
            <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                {{ __('tps.dashboard.kpi.expiringTitle') }}
            </span>
            <span class="flex size-8 shrink-0 items-center justify-center rounded-full border border-gray-200 text-gray-600 transition group-hover:border-warning-200 group-hover:bg-warning-50 group-hover:text-warning-700 dark:border-gray-700 dark:text-gray-300 dark:group-hover:border-warning-500/30 dark:group-hover:bg-warning-500/15 dark:group-hover:text-warning-300">
                <x-svg.arrow-right class="size-4 -rotate-45 rtl:rotate-135" />
            </span>
        </div>

        <div class="mt-3 text-3xl font-bold tracking-tight text-gray-900 dark:text-white/90">
            {{ $kpi['expiring_count'] }}
            <span class="text-base font-medium text-gray-400 dark:text-gray-500">{{ __('tps.dashboard.kpi.batchUnit') }}</span>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs">
            @if ($urgent !== null)
                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 font-mono font-semibold {{ $urgent['remaining_days'] < 0 ? 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300' : 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300' }}">
                    {{ $urgent['waste_code'] }}
                </span>
                <span class="{{ $urgent['remaining_days'] < 0 ? 'text-error-700 dark:text-error-300' : 'text-warning-700 dark:text-warning-300' }}">
                    @if ($urgent['remaining_days'] < 0)
                        {{ __('tps.dashboard.kpi.expiringOverdue', ['days' => abs($urgent['remaining_days']), 'max' => $urgent['max_storage_days']]) }}
                    @else
                        {{ __('tps.dashboard.kpi.expiringUrgent', ['days' => $urgent['remaining_days'], 'max' => $urgent['max_storage_days']]) }}
                    @endif
                </span>
            @else
                <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-2.5 py-0.5 font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                    {{ __('tps.dashboard.kpi.expiringSafeBadge') }}
                </span>
                <span class="text-gray-500 dark:text-gray-400">
                    {{ __('tps.dashboard.kpi.expiringSafe') }}
                </span>
            @endif
        </div>
    </a>

    <!-- KPI 4: Kepatuhan Izin & ISO -->
    <a
        href="{{ $documentsUrl }}"
        class="group flex flex-col justify-between rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs transition hover:border-brand-500 dark:border-gray-800 dark:bg-white/3 dark:hover:border-brand-500/60"
    >
        <div class="flex items-center justify-between gap-2">
            <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                {{ __('tps.dashboard.kpi.complianceTitle') }}
            </span>
            <span class="flex size-8 shrink-0 items-center justify-center rounded-full border border-gray-200 text-gray-600 transition group-hover:border-brand-200 group-hover:bg-brand-50 group-hover:text-brand-700 dark:border-gray-700 dark:text-gray-300 dark:group-hover:border-brand-500/30 dark:group-hover:bg-brand-500/15 dark:group-hover:text-brand-300">
                <x-svg.arrow-right class="size-4 -rotate-45 rtl:rotate-135" />
            </span>
        </div>

        <div class="mt-3 text-3xl font-bold tracking-tight text-gray-900 dark:text-white/90">
            {{ $complianceStatusLabel }}
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 font-semibold {{ $complianceBadgeClasses }}">
                {{ $kpi['compliance_aktif_count'] }}/{{ $kpi['compliance_total_count'] }}
            </span>
            <span>
                {{ __('tps.dashboard.kpi.complianceSubtitle', ['aktif' => $kpi['compliance_aktif_count'], 'total' => $kpi['compliance_total_count']]) }}
            </span>
        </div>
    </a>
</div>
