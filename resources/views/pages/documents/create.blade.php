@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="tps.documents.createTitle" :show-title="false" :parents="[['label' => 'tps.documents.title', 'url' => route('documents.index')]]" />

    <div class="mx-auto max-w-4xl space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.documents.createTitle') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.documents.createSubtitle') }}
                </p>
            </div>
            <a
                href="{{ route('documents.index') }}"
                class="inline-flex items-center gap-1.5 self-start rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
            >
                <x-svg.arrow-left class="size-4 rtl:rotate-180" />
                <span>{{ __('tps.common.back') }}</span>
            </a>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
            <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data">
                @csrf
                @include('pages.documents._form', ['defaultGroup' => $defaultGroup])
            </form>
        </div>
    </div>
@endsection
