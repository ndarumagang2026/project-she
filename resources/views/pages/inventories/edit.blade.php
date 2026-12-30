@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="tps.inventories.editTitle" :show-title="false" :parents="[['label' => 'tps.inventories.title', 'url' => route('inventories.index')]]" />

    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.inventories.editTitle') }} — {{ $inventory->batch_number }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.inventories.editSubtitle') }}
                </p>
            </div>
            <a
                href="{{ route('inventories.show', $inventory) }}"
                class="inline-flex items-center gap-2 self-start rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/5"
            >
                <x-svg.arrow-left class="size-4 rtl:rotate-180" />
                <span>{{ __('tps.common.back') }}</span>
            </a>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <form method="POST" action="{{ route('inventories.update', $inventory) }}">
                @csrf
                @method('PUT')
                @include('pages.inventories._form', [
                    'inventory' => $inventory,
                    'categories' => $categories,
                    'zones' => $zones,
                    'msdsDocuments' => $msdsDocuments,
                    'submitLabel' => 'tps.common.saveChanges',
                    'cancelUrl' => route('inventories.show', $inventory),
                ])
            </form>
        </div>
    </div>
@endsection
