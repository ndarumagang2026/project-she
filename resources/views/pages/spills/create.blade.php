@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="tps.spills.createTitle" :show-title="false" :parents="[['label' => 'tps.spills.title', 'url' => route('spills.index')]]" />

    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.spills.createTitle') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.spills.createSubtitle') }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a
                    href="{{ route('emergency.index') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-error-200 bg-error-50 px-3.5 py-2 text-xs font-semibold text-error-700 transition hover:bg-error-100 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300"
                >
                    <x-svg.alert class="size-4" />
                    <span>{{ __('tps.spills.openSopButton') }}</span>
                </a>
                <a
                    href="{{ route('spills.index') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                >
                    <x-svg.arrow-left class="size-4 rtl:rotate-180" />
                    <span>{{ __('tps.common.back') }}</span>
                </a>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
            @include('pages.spills._form', [
                'categories' => $categories,
                'zones' => $zones,
                'compact' => false,
            ])
        </div>
    </div>
@endsection
