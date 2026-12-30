@extends('layouts.app')

@section('content')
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
    @endphp

    <div class="space-y-6">
        <!-- Page Header & Quick Actions -->
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="mb-1 inline-flex items-center gap-1.5 text-xs font-bold tracking-wider uppercase text-sanoh-navy dark:text-brand-300">
                    <span>{{ __('tps.brand.company') }}</span>
                    <span class="text-sanoh-red">•</span>
                    <span>{{ __('tps.dashboard.plantLabel') }}</span>
                </div>
                <h1 class="text-title-sm font-bold text-gray-900 sm:text-2xl dark:text-white/90">
                    {{ __('tps.dashboard.welcomeTitle') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.dashboard.welcomeSubtitle') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="{{ $inventoriesUrl }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-brand-700 focus-visible:ring-3 focus-visible:ring-brand-500/25 focus-visible:outline-none"
                >
                    <x-svg.box class="size-4" />
                    <span>{{ __('tps.dashboard.actionCheckStock') }}</span>
                </a>
                <a
                    href="{{ $msdsUrl }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-xs font-semibold text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-white/5"
                >
                    <x-svg.file class="size-4" />
                    <span>{{ __('tps.dashboard.actionCheckMsds') }}</span>
                </a>
                <a
                    href="{{ $documentsUrl }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-xs font-semibold text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-white/5"
                >
                    <x-svg.check-circle class="size-4" />
                    <span>{{ __('tps.dashboard.actionCheckDocuments') }}</span>
                </a>
            </div>
        </div>

        <!-- Row 1: 4 KPI Summary Cards -->
        <x-main.tps-dashboard.kpi-cards :kpi="$metrics['kpi']" />

        <!-- Row 2: Weekly Balance Bar Chart + Featured MSDS + Occupancy Gauge -->
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <x-main.tps-dashboard.weekly-balance-chart :weekly-balance="$metrics['weekly_balance']" />
            </div>

            <div class="lg:col-span-4">
                <x-main.tps-dashboard.featured-msds-card :msds="$metrics['featured_msds']" />
            </div>

            <div class="lg:col-span-3">
                <x-main.tps-dashboard.occupancy-gauge :occupancy-gauge="$metrics['occupancy_gauge']" />
            </div>
        </div>

        <!-- Row 3: Recent Stock Table + Active Compliance Summary -->
        <div class="grid grid-cols-1 gap-4 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <x-main.tps-dashboard.recent-stock-table :inventories="$metrics['recent_inventories']" />
            </div>

            <div class="lg:col-span-5">
                <x-main.tps-dashboard.compliance-summary-card :documents="$metrics['compliance_summary']" />
            </div>
        </div>
    </div>
@endsection
