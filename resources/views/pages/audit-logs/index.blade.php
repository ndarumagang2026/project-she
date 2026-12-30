@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="tps.auditLogs.title" />

    <div
        class="space-y-6"
        x-data="{
            diffModalOpen: false,
            selectedLog: null,
            openDiff(payload) {
                this.selectedLog = payload;
                this.diffModalOpen = true;
            },
            closeDiff() {
                this.diffModalOpen = false;
            }
        }"
        @keydown.escape.window="closeDiff()"
    >
        <!-- Header & Read-Only Compliance Indicator -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.auditLogs.title') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.auditLogs.subtitle') }}
                </p>
            </div>
            <div class="flex items-center">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-3.5 py-1.5 text-xs font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                    <span class="size-2 rounded-full bg-brand-600 dark:bg-brand-400"></span>
                    <span>{{ __('tps.auditLogs.readOnlyBadge') }}</span>
                </span>
            </div>
        </div>

        <!-- KPI Summary Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.auditLogs.summaryTotal') }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white/90">{{ number_format($summary['total'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.auditLogs.summaryToday') }}</p>
                <p class="mt-2 text-2xl font-bold text-brand-700 dark:text-brand-400">{{ number_format($summary['today'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.auditLogs.summaryLast7Days') }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white/90">{{ number_format($summary['last_7_days'], 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.auditLogs.summaryUsers') }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white/90">{{ number_format($summary['distinct_users'], 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Filter & Table Card -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <!-- Filter Bar -->
            <form method="GET" action="{{ route('audit-logs.index') }}" class="border-b border-gray-200 p-5 dark:border-gray-800">
                <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
                    <div class="md:col-span-4">
                        <label for="audit-search" class="sr-only">{{ __('tps.common.search') }}</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute start-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                                <x-svg.search class="size-4" />
                            </span>
                            <input
                                id="audit-search"
                                type="search"
                                name="search"
                                value="{{ $filters['search'] }}"
                                placeholder="{{ __('tps.auditLogs.searchPlaceholder') }}"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 ps-10 pe-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                            />
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <label for="audit-user" class="sr-only">{{ __('tps.auditLogs.filterUser') }}</label>
                        <select
                            id="audit-user"
                            name="user_id"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                            <option value="">{{ __('tps.auditLogs.allUsers') }}</option>
                            @foreach ($users as $userOption)
                                <option value="{{ $userOption->id }}" @selected($filters['user_id'] === $userOption->id)>
                                    {{ $userOption->name }} ({{ $userOption->roleLabel() }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="audit-action" class="sr-only">{{ __('tps.auditLogs.filterAction') }}</label>
                        <select
                            id="audit-action"
                            name="action"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                            <option value="">{{ __('tps.auditLogs.allActions') }}</option>
                            @foreach ($actions as $actionOption)
                                <option value="{{ $actionOption }}" @selected($filters['action'] === $actionOption)>
                                    {{ $actionLabels[$actionOption] ?? $actionOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label for="audit-model" class="sr-only">{{ __('tps.auditLogs.filterModel') }}</label>
                        <select
                            id="audit-model"
                            name="auditable_type"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                            <option value="">{{ __('tps.auditLogs.allModels') }}</option>
                            @foreach ($auditableTypes as $modelClass => $modelLabel)
                                <option value="{{ $modelClass }}" @selected($filters['auditable_type'] === $modelClass)>
                                    {{ $modelLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label for="audit-date-from" class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">
                            {{ __('tps.auditLogs.dateFrom') }}
                        </label>
                        <input
                            id="audit-date-from"
                            type="date"
                            name="date_from"
                            value="{{ $filters['date_from'] }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        />
                    </div>

                    <div class="md:col-span-3">
                        <label for="audit-date-to" class="mb-1 block text-xs font-medium text-gray-500 dark:text-gray-400">
                            {{ __('tps.auditLogs.dateTo') }}
                        </label>
                        <input
                            id="audit-date-to"
                            type="date"
                            name="date_to"
                            value="{{ $filters['date_to'] }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        />
                    </div>

                    <div class="flex items-end gap-2 md:col-span-6 md:justify-end">
                        <button
                            type="submit"
                            class="inline-flex h-11 cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700"
                        >
                            {{ __('tps.common.filter') }}
                        </button>
                        @if ($filters['search'] !== '' || $filters['user_id'] !== null || $filters['action'] !== '' || $filters['auditable_type'] !== '' || $filters['date_from'] !== '' || $filters['date_to'] !== '')
                            <a
                                href="{{ route('audit-logs.index') }}"
                                class="inline-flex h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/5"
                            >
                                {{ __('tps.common.reset') }}
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <!-- Data Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-white/3">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                {{ __('tps.auditLogs.table.timestamp') }}
                            </th>
                            <th scope="col" class="px-5 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                {{ __('tps.auditLogs.table.user') }}
                            </th>
                            <th scope="col" class="px-5 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                {{ __('tps.auditLogs.table.action') }}
                            </th>
                            <th scope="col" class="px-5 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                {{ __('tps.auditLogs.table.entity') }}
                            </th>
                            <th scope="col" class="px-5 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                {{ __('tps.auditLogs.table.ipAddress') }}
                            </th>
                            <th scope="col" class="px-5 py-3.5 text-end text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                {{ __('tps.auditLogs.table.changes') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-transparent">
                        @forelse ($auditLogs as $log)
                            @php
                                $item = $logPresentations[$log->id];
                                $actionBadgeClasses = match ($item['action_tone']) {
                                    'brand' => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
                                    'warning' => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
                                    'blue' => 'border-blue-light-200 bg-blue-light-50 text-blue-light-700 dark:border-blue-light-500/30 dark:bg-blue-light-500/15 dark:text-blue-light-300',
                                    'error' => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
                                    default => 'border-gray-200 bg-gray-100 text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                };
                            @endphp

                            <tr class="transition-colors hover:bg-gray-50/70 dark:hover:bg-white/2">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-mono text-xs font-semibold text-gray-800 dark:text-white/90">
                                        {{ $log->created_at?->format('d/m/Y') ?? '-' }}
                                    </div>
                                    <div class="font-mono text-xs text-gray-500 dark:text-gray-400">
                                        {{ $log->created_at?->format('H:i:s') ?? '-' }} WIB
                                    </div>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-800 dark:text-white/90">
                                        {{ $item['user_name'] }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $item['user_role_label'] }} • {{ $item['user_email'] }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $actionBadgeClasses }}">
                                        {{ $item['action_label'] }}
                                    </span>
                                    <div class="mt-1 font-mono text-[11px] text-gray-400 dark:text-gray-500">
                                        {{ $item['action'] }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-800 dark:text-white/90">
                                        {{ $item['model_label'] }}
                                    </div>
                                    @if ($item['auditable_id'] !== null)
                                        <div class="font-mono text-xs text-gray-500 dark:text-gray-400">
                                            ID #{{ $item['auditable_id'] }}
                                        </div>
                                    @endif
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="font-mono text-xs text-gray-600 dark:text-gray-300">
                                        {{ $item['ip_address'] }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-end whitespace-nowrap">
                                    @if ($item['diff_count'] > 0)
                                        <button
                                            type="button"
                                            @click="openDiff(@js($item))"
                                            class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300"
                                        >
                                            <x-svg.eye class="size-3.5" />
                                            <span>{{ __('tps.auditLogs.viewDiffButton', ['count' => $item['diff_count']]) }}</span>
                                        </button>
                                    @else
                                        <span class="text-xs text-gray-400 dark:text-gray-500">
                                            {{ __('tps.auditLogs.noAttributeDiff') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center">
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white/90">
                                        {{ __('tps.auditLogs.emptyTitle') }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        {{ __('tps.auditLogs.emptyDescription') }}
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($auditLogs->hasPages())
                <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800">
                    {{ $auditLogs->links() }}
                </div>
            @endif
        </div>

        <!-- Diff Detail Modal (Read-Only) -->
        <div
            x-show="diffModalOpen"
            x-cloak
            class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
        >
            <div @click.outside="closeDiff()" class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
                <template x-if="selectedLog">
                    <div>
                        <div class="flex items-start justify-between gap-3 border-b border-gray-100 pb-4 dark:border-gray-800">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300" x-text="selectedLog.action_label"></span>
                                    <span class="font-mono text-xs text-gray-500 dark:text-gray-400" x-text="selectedLog.action"></span>
                                </div>
                                <h3 class="mt-2 text-base font-bold text-gray-900 dark:text-white/90">
                                    {{ __('tps.auditLogs.modalTitle') }} —
                                    <span x-text="selectedLog.model_label"></span>
                                    <template x-if="selectedLog.auditable_id !== null">
                                        <span class="font-mono text-sm text-gray-500 dark:text-gray-400" x-text="'#' + selectedLog.auditable_id"></span>
                                    </template>
                                </h3>
                            </div>
                            <button
                                type="button"
                                @click="closeDiff()"
                                class="rounded-lg p-1 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/5"
                                aria-label="{{ __('tps.common.cancel') }}"
                            >
                                <x-svg.x class="size-5" />
                            </button>
                        </div>

                        <dl class="mt-4 grid grid-cols-1 gap-3 text-xs sm:grid-cols-3">
                            <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/3">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.auditLogs.table.user') }}</dt>
                                <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90" x-text="selectedLog.user_name"></dd>
                                <dd class="text-[11px] text-gray-500 dark:text-gray-400" x-text="selectedLog.user_role_label"></dd>
                            </div>
                            <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/3">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.auditLogs.table.timestamp') }}</dt>
                                <dd class="mt-1 font-mono font-semibold text-gray-900 dark:text-white/90" x-text="selectedLog.created_at + ' WIB'"></dd>
                            </div>
                            <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/3">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.auditLogs.table.ipAddress') }}</dt>
                                <dd class="mt-1 font-mono font-semibold text-gray-900 dark:text-white/90" x-text="selectedLog.ip_address"></dd>
                            </div>
                        </dl>

                        <div class="mt-5 overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
                            <table class="min-w-full divide-y divide-gray-100 text-xs dark:divide-gray-800">
                                <thead class="bg-gray-50 dark:bg-white/3">
                                    <tr>
                                        <th scope="col" class="px-4 py-2.5 text-start font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                            {{ __('tps.auditLogs.diffAttribute') }}
                                        </th>
                                        <th scope="col" class="px-4 py-2.5 text-start font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                            {{ __('tps.auditLogs.diffOldValue') }}
                                        </th>
                                        <th scope="col" class="px-4 py-2.5 text-start font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                            {{ __('tps.auditLogs.diffNewValue') }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                    <template x-for="row in selectedLog.rows" :key="row.field">
                                        <tr :class="row.changed ? 'bg-warning-50/40 dark:bg-warning-500/5' : ''">
                                            <td class="px-4 py-2.5 align-top font-mono font-semibold text-gray-800 dark:text-gray-200" x-text="row.field"></td>
                                            <td class="px-4 py-2.5 align-top break-all text-error-700 dark:text-error-300" x-text="row.old"></td>
                                            <td class="px-4 py-2.5 align-top break-all text-brand-700 dark:text-brand-300" x-text="row.new"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-5 flex justify-end border-t border-gray-100 pt-4 dark:border-gray-800">
                            <button
                                type="button"
                                @click="closeDiff()"
                                class="inline-flex h-10 cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200"
                            >
                                {{ __('tps.auditLogs.closeModal') }}
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
@endsection
