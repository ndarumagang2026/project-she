@extends('layouts.app')

@section('content')
    @php
        $statusLabel = match ($document->status) {
            \App\Models\ComplianceDocument::STATUS_KEDALUWARSA => __('tps.documents.statusKedaluwarsa'),
            \App\Models\ComplianceDocument::STATUS_AKAN_BERAKHIR => __('tps.documents.statusAkanBerakhir'),
            default => __('tps.documents.statusAktif'),
        };
        $statusClasses = match ($document->status) {
            \App\Models\ComplianceDocument::STATUS_KEDALUWARSA => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
            \App\Models\ComplianceDocument::STATUS_AKAN_BERAKHIR => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
            default => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
        };
        $groupLabel = $document->doc_group === \App\Models\ComplianceDocument::GROUP_ISO
            ? __('tps.documents.tabIso')
            : __('tps.documents.tabPerizinan');
    @endphp

    <x-common.page-breadcrumb pageTitle="tps.documents.detailTitle" :show-title="false" :parents="[['label' => 'tps.documents.title', 'url' => route('documents.index')]]" />

    <div class="mx-auto max-w-4xl space-y-6" x-data="{ deleteModalOpen: false }" @keydown.escape.window="deleteModalOpen = false">
        <!-- Header & Actions -->
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-sm font-bold text-brand-700 dark:text-brand-400">
                        {{ $document->doc_code }}
                    </span>
                    <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                        {{ $groupLabel }}
                    </span>
                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $statusClasses }}">
                        {{ $statusLabel }}
                    </span>
                </div>
                <h1 class="mt-2 text-title-sm font-bold text-gray-900 dark:text-white/90">
                    {{ $document->title }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ $document->issuer }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('documents.index', ['tab' => $document->doc_group]) }}"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                >
                    <x-svg.arrow-left class="size-4 rtl:rotate-180" />
                    <span>{{ __('tps.common.back') }}</span>
                </a>
                @if ($document->file_path)
                    <a
                        href="{{ route('documents.download', $document) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-3.5 py-2.5 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-brand-700"
                    >
                        <x-svg.paper-clip class="size-4" />
                        <span>{{ __('tps.documents.downloadPdf') }}</span>
                    </a>
                @endif
                <a
                    href="{{ route('documents.edit', $document) }}"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                >
                    <x-svg.pencil class="size-4" />
                    <span>{{ __('tps.common.edit') }}</span>
                </a>
                <button
                    type="button"
                    @click="deleteModalOpen = true"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-error-200 bg-error-50 px-3.5 py-2.5 text-xs font-semibold text-error-700 transition hover:bg-error-100 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300"
                >
                    <x-svg.trash-bin class="size-4" />
                    <span>{{ __('tps.common.delete') }}</span>
                </button>
            </div>
        </div>

        @if (session('status'))
            <x-ui.alert variant="success" dismissible>
                <x-svg.check-circle class="size-4" />
                <span>{{ session('status') }}</span>
            </x-ui.alert>
        @endif

        <!-- Document Detail Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
            <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                    <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.documents.form.registrationNumber') }}</dt>
                    <dd class="mt-1 font-mono font-bold text-gray-900 dark:text-white/90">{{ $document->registration_number }}</dd>
                </div>
                <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                    <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.documents.form.issuer') }}</dt>
                    <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">{{ $document->issuer }}</dd>
                </div>
                <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                    <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.documents.form.issueDate') }}</dt>
                    <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                        {{ $document->issue_date?->format('d F Y') ?? '-' }}
                    </dd>
                </div>
                <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                    <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.documents.validUntilPrefix') }}</dt>
                    <dd class="mt-1 font-semibold text-brand-700 dark:text-brand-400">
                        {{ $document->valid_until_label }}
                        @if ($document->valid_until_date)
                            <span class="block text-xs font-normal text-gray-500 dark:text-gray-400">
                                ({{ $document->valid_until_date->format('d F Y') }})
                            </span>
                        @endif
                    </dd>
                </div>
            </dl>

            <div class="mt-6">
                <h2 class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                    {{ __('tps.documents.form.summary') }}
                </h2>
                <div class="mt-2 rounded-xl border border-gray-100 bg-gray-50 p-4 text-sm leading-relaxed whitespace-pre-line text-gray-800 dark:border-gray-800 dark:bg-white/3 dark:text-gray-200">{{ $document->summary }}</div>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-4 text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400">
                <div>
                    {{ __('tps.documents.auditNotePrefix') }}:
                    <strong class="text-gray-700 dark:text-gray-300">{{ $document->uploader?->name ?? '-' }}</strong>
                    • {{ $document->updated_at?->format('d F Y, H:i') }} WIB
                </div>
                <div>
                    @if ($document->file_path)
                        <span class="inline-flex items-center gap-1 rounded-full border border-brand-200 bg-brand-50 px-2.5 py-0.5 font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                            {{ __('tps.documents.pdfPrivateStored') }}
                        </span>
                    @else
                        <span>{{ __('tps.documents.noPdfAttached') }}</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div
            x-show="deleteModalOpen"
            x-cloak
            class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
        >
            <div @click.outside="deleteModalOpen = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white/90">
                    {{ __('tps.documents.confirmDeleteTitle') }}
                </h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    <strong>{{ $document->doc_code }} — {{ $document->title }}</strong> {{ __('tps.documents.confirmDeleteMessage') }}
                </p>
                <div class="mt-5 flex items-center justify-end gap-2.5">
                    <button
                        type="button"
                        @click="deleteModalOpen = false"
                        class="inline-flex h-10 cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                    >
                        {{ __('tps.common.cancel') }}
                    </button>
                    <form method="POST" action="{{ route('documents.destroy', $document) }}">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="inline-flex h-10 cursor-pointer items-center justify-center rounded-lg bg-error-600 px-4 text-sm font-semibold text-white hover:bg-error-700"
                        >
                            {{ __('tps.common.delete') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
