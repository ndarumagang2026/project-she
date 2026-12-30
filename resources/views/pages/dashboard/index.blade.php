@extends('layouts.app')

@section('content')
    @php
        $user = auth()->user();
    @endphp

    <x-common.page-breadcrumb pageTitle="tps.sidebar.items.dashboard" />

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 inline-flex items-center gap-2">
                    <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-3 py-0.5 text-xs font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                        {{ $user?->roleLabel() }}
                    </span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">
                        {{ $user?->department }}
                    </span>
                </div>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.dashboard.welcomeTitle') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.dashboard.welcomeSubtitle', ['name' => $user?->name, 'role' => $user?->roleLabel()]) }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-white/5">
                    {{ __('tps.dashboard.quickProfile') }}
                </a>

                @if ($user?->isSuperAdmin())
                    <a href="{{ route('admin.users.index') }}"
                        class="inline-flex items-center justify-center rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700">
                        {{ __('tps.dashboard.quickUsers') }}
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection
