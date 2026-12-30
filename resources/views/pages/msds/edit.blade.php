@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="tps.msds.editTitle" :show-title="false" :parents="[['label' => 'tps.msds.title', 'url' => route('msds.index')]]" />

    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.msds.editTitle') }} — {{ $msd->chemical_name }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.msds.editSubtitle') }}
                </p>
            </div>
            <a
                href="{{ route('msds.show', $msd) }}"
                class="inline-flex items-center gap-2 self-start rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
            >
                <x-svg.arrow-left class="size-4 rtl:rotate-180" />
                <span>{{ __('tps.common.back') }}</span>
            </a>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <form method="POST" action="{{ route('msds.update', $msd) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('pages.msds._form', [
                    'msd' => $msd,
                    'categories' => $categories,
                    'ghsPictograms' => $ghsPictograms,
                    'submitLabel' => 'tps.common.saveChanges',
                    'cancelUrl' => route('msds.show', $msd),
                ])
            </form>
        </div>
    </div>
@endsection
