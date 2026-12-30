@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="tps.documents.title" />

    <div
        class="space-y-6"
        x-data="{
            activeTab: @js($activeTab),
            previewModalOpen: false,
            previewDoc: null,
            openPreview(doc) {
                this.previewDoc = doc;
                this.previewModalOpen = true;
            },
            closePreview() {
                this.previewModalOpen = false;
            }
        }"
        @keydown.escape.window="closePreview()"
    >
        <!-- Header & Primary Action -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.documents.title') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.documents.subtitle') }}
                </p>
            </div>
            <div>
                <a
                    href="{{ route('documents.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700"
                >
                    <x-svg.plus class="size-4" />
                    <span>{{ __('tps.documents.addButton') }}</span>
                </a>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300" role="status">
                {{ session('status') }}
            </div>
        @endif

        <!-- KPI Summary Strip -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.documents.summaryPerizinan') }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white/90">{{ $summary['perizinan'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.documents.summaryIso') }}</p>
                <p class="mt-2 text-2xl font-bold text-brand-700 dark:text-brand-400">{{ $summary['iso'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.documents.summaryWithPdf') }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white/90">{{ $summary['with_pdf'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.documents.summaryAttention') }}</p>
                <p class="mt-2 text-2xl font-bold {{ $summary['attention'] > 0 ? 'text-warning-600 dark:text-warning-400' : 'text-brand-700 dark:text-brand-400' }}">
                    {{ $summary['attention'] }}
                </p>
            </div>
        </div>

        <!-- Search & Status Filter -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <form method="GET" action="{{ route('documents.index') }}" class="grid grid-cols-1 gap-3 md:grid-cols-12">
                <input type="hidden" name="tab" :value="activeTab" />
                <div class="md:col-span-6">
                    <div class="relative">
                        <span class="pointer-events-none absolute start-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                            <x-svg.search class="size-4" />
                        </span>
                        <input
                            type="search"
                            name="search"
                            value="{{ $filters['search'] }}"
                            placeholder="{{ __('tps.documents.searchPlaceholder') }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 ps-10 pe-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        />
                    </div>
                </div>
                <div class="md:col-span-3">
                    <select
                        name="status"
                        class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                    >
                        <option value="">{{ __('tps.documents.allStatuses') }}</option>
                        <option value="{{ \App\Models\ComplianceDocument::STATUS_AKTIF }}" @selected($filters['status'] === \App\Models\ComplianceDocument::STATUS_AKTIF)>
                            {{ __('tps.documents.statusAktif') }}
                        </option>
                        <option value="{{ \App\Models\ComplianceDocument::STATUS_AKAN_BERAKHIR }}" @selected($filters['status'] === \App\Models\ComplianceDocument::STATUS_AKAN_BERAKHIR)>
                            {{ __('tps.documents.statusAkanBerakhir') }}
                        </option>
                        <option value="{{ \App\Models\ComplianceDocument::STATUS_KEDALUWARSA }}" @selected($filters['status'] === \App\Models\ComplianceDocument::STATUS_KEDALUWARSA)>
                            {{ __('tps.documents.statusKedaluwarsa') }}
                        </option>
                    </select>
                </div>
                <div class="flex items-center gap-2 md:col-span-3">
                    <button
                        type="submit"
                        class="inline-flex h-11 flex-1 cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-4 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700"
                    >
                        {{ __('tps.common.filter') }}
                    </button>
                    @if ($filters['search'] !== '' || $filters['status'] !== '')
                        <a
                            href="{{ route('documents.index') }}"
                            class="inline-flex h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-3 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                        >
                            {{ __('tps.common.reset') }}
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- 2-Tab Navigation: A. Perizinan & Regulasi Limbah B3 | B. Sertifikasi & Dokumen ISO -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="mb-6 flex flex-wrap items-center gap-2 border-b border-gray-200 pb-4 dark:border-gray-800" role="tablist">
                <button
                    type="button"
                    role="tab"
                    :aria-selected="activeTab === 'perizinan'"
                    @click="activeTab = 'perizinan'"
                    :class="activeTab === 'perizinan'
                        ? 'bg-brand-700 text-white border-brand-700'
                        : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-gray-100 dark:bg-white/3 dark:text-gray-300 dark:border-gray-700'"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-lg border px-4 py-2.5 text-xs font-semibold transition"
                >
                    <span>{{ __('tps.documents.tabPerizinanHeading') }}</span>
                    <span
                        :class="activeTab === 'perizinan' ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300'"
                        class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-bold"
                    >
                        {{ $perizinanDocuments->count() }}
                    </span>
                </button>

                <button
                    type="button"
                    role="tab"
                    :aria-selected="activeTab === 'iso'"
                    @click="activeTab = 'iso'"
                    :class="activeTab === 'iso'
                        ? 'bg-brand-700 text-white border-brand-700'
                        : 'bg-gray-50 text-gray-700 border-gray-200 hover:bg-gray-100 dark:bg-white/3 dark:text-gray-300 dark:border-gray-700'"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-lg border px-4 py-2.5 text-xs font-semibold transition"
                >
                    <span>{{ __('tps.documents.tabIsoHeading') }}</span>
                    <span
                        :class="activeTab === 'iso' ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300'"
                        class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-bold"
                    >
                        {{ $isoDocuments->count() }}
                    </span>
                </button>
            </div>

            @php
                $docGroups = [
                    \App\Models\ComplianceDocument::GROUP_PERIZINAN => $perizinanDocuments,
                    \App\Models\ComplianceDocument::GROUP_ISO => $isoDocuments,
                ];
            @endphp

            @foreach ($docGroups as $groupKey => $documents)
                <div x-show="activeTab === @js($groupKey)" x-cloak>
                    @if ($documents->isNotEmpty())
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            @foreach ($documents as $doc)
                                @php
                                    $statusLabel = match ($doc->status) {
                                        \App\Models\ComplianceDocument::STATUS_KEDALUWARSA => __('tps.documents.statusKedaluwarsa'),
                                        \App\Models\ComplianceDocument::STATUS_AKAN_BERAKHIR => __('tps.documents.statusAkanBerakhir'),
                                        default => __('tps.documents.statusAktif'),
                                    };
                                    $statusClasses = match ($doc->status) {
                                        \App\Models\ComplianceDocument::STATUS_KEDALUWARSA => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
                                        \App\Models\ComplianceDocument::STATUS_AKAN_BERAKHIR => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
                                        default => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
                                    };

                                    $previewPayload = [
                                        'doc_code' => $doc->doc_code,
                                        'doc_group_label' => $doc->doc_group === \App\Models\ComplianceDocument::GROUP_ISO
                                            ? __('tps.documents.tabIso')
                                            : __('tps.documents.tabPerizinan'),
                                        'title' => $doc->title,
                                        'registration_number' => $doc->registration_number,
                                        'issuer' => $doc->issuer,
                                        'issue_date' => $doc->issue_date?->format('d F Y') ?? '-',
                                        'valid_until_label' => $doc->valid_until_label,
                                        'valid_until_date' => $doc->valid_until_date?->format('d F Y'),
                                        'status' => $doc->status,
                                        'status_label' => $statusLabel,
                                        'summary' => $doc->summary,
                                        'uploader_name' => $doc->uploader?->name ?? '-',
                                        'updated_at' => $doc->updated_at?->format('d/m/Y H:i') ?? '-',
                                        'has_pdf' => $doc->file_path !== null,
                                        'download_url' => $doc->file_path !== null ? route('documents.download', $doc) : null,
                                        'show_url' => route('documents.show', $doc),
                                        'edit_url' => route('documents.edit', $doc),
                                    ];
                                @endphp

                                <div class="flex flex-col justify-between rounded-2xl border border-gray-200 bg-gray-50/70 p-5 transition hover:border-brand-400 dark:border-gray-800 dark:bg-white/3 dark:hover:border-brand-600">
                                    <div>
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="font-mono text-xs font-bold text-brand-700 dark:text-brand-400">
                                                {{ $doc->doc_code }}
                                            </span>
                                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $statusClasses }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </div>

                                        <h3 class="mt-2.5 text-base font-bold text-gray-900 dark:text-white/90">
                                            <a href="{{ route('documents.show', $doc) }}" class="hover:text-brand-700 hover:underline dark:hover:text-brand-400">
                                                {{ $doc->title }}
                                            </a>
                                        </h3>

                                        <dl class="mt-3 space-y-1.5 text-xs">
                                            <div class="flex items-start justify-between gap-2">
                                                <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.documents.form.registrationNumber') }}:</dt>
                                                <dd class="text-end font-mono font-semibold text-gray-800 dark:text-gray-200">{{ $doc->registration_number }}</dd>
                                            </div>
                                            <div class="flex items-start justify-between gap-2">
                                                <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.documents.form.issuer') }}:</dt>
                                                <dd class="text-end font-medium text-gray-800 dark:text-gray-200">{{ $doc->issuer }}</dd>
                                            </div>
                                            <div class="flex items-start justify-between gap-2">
                                                <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.documents.validUntilPrefix') }}:</dt>
                                                <dd class="text-end font-semibold text-brand-700 dark:text-brand-400">{{ $doc->valid_until_label }}</dd>
                                            </div>
                                        </dl>

                                        <p class="mt-3 line-clamp-2 text-xs leading-relaxed text-gray-600 dark:text-gray-400">
                                            {{ $doc->summary }}
                                        </p>
                                    </div>

                                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-gray-200/80 pt-3.5 dark:border-gray-800">
                                        <button
                                            type="button"
                                            @click="openPreview(@js($previewPayload))"
                                            class="inline-flex flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-brand-700"
                                        >
                                            <x-svg.eye class="size-3.5" />
                                            <span>{{ __('tps.documents.previewDetail') }}</span>
                                        </button>

                                        @if ($doc->file_path)
                                            <a
                                                href="{{ route('documents.download', $doc) }}"
                                                class="inline-flex items-center justify-center gap-1 rounded-lg border border-brand-200 bg-brand-50 px-3 py-2 text-xs font-semibold text-brand-700 transition hover:bg-brand-100 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300"
                                            >
                                                <x-svg.paper-clip class="size-3.5" />
                                                <span>PDF</span>
                                            </a>
                                        @endif

                                        <a
                                            href="{{ route('documents.edit', $doc) }}"
                                            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white p-2 text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                                            aria-label="{{ __('tps.common.edit') }} {{ $doc->title }}"
                                        >
                                            <x-svg.pencil class="size-3.5" />
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-2xl border border-dashed border-gray-200 p-10 text-center dark:border-gray-800">
                            <p class="text-sm font-semibold text-gray-800 dark:text-white/90">
                                {{ __('tps.documents.emptyTitle') }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ __('tps.documents.emptyDescription') }}
                            </p>
                            <a
                                href="{{ route('documents.create', ['group' => $groupKey]) }}"
                                class="mt-4 inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-brand-700"
                            >
                                <x-svg.plus class="size-3.5" />
                                <span>{{ __('tps.documents.addButton') }}</span>
                            </a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Document Detail Preview Modal (TailAdmin Alpine Modal) -->
        <div
            x-show="previewModalOpen"
            x-cloak
            class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
        >
            <div @click.outside="closePreview()" class="max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
                <template x-if="previewDoc">
                    <div>
                        <div class="flex items-start justify-between gap-3 border-b border-gray-100 pb-4 dark:border-gray-800">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-mono text-xs font-bold text-brand-700 dark:text-brand-400" x-text="previewDoc.doc_code"></span>
                                    <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-100 px-2.5 py-0.5 text-[11px] font-semibold text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300" x-text="previewDoc.doc_group_label"></span>
                                    <span
                                        class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold"
                                        :class="{
                                            'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300': previewDoc.status === 'kedaluwarsa',
                                            'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300': previewDoc.status === 'akan_berakhir',
                                            'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300': previewDoc.status === 'aktif'
                                        }"
                                        x-text="previewDoc.status_label"
                                    ></span>
                                </div>
                                <h3 class="mt-2 text-lg font-bold text-gray-900 dark:text-white/90" x-text="previewDoc.title"></h3>
                            </div>
                            <button
                                type="button"
                                @click="closePreview()"
                                class="rounded-lg p-1 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/5"
                            >
                                <x-svg.x class="size-5" />
                            </button>
                        </div>

                        <dl class="mt-4 grid grid-cols-1 gap-3 text-xs sm:grid-cols-2">
                            <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/3">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.documents.form.registrationNumber') }}</dt>
                                <dd class="mt-1 font-mono font-bold text-gray-900 dark:text-white/90" x-text="previewDoc.registration_number"></dd>
                            </div>
                            <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/3">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.documents.form.issuer') }}</dt>
                                <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90" x-text="previewDoc.issuer"></dd>
                            </div>
                            <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/3">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.documents.form.issueDate') }}</dt>
                                <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90" x-text="previewDoc.issue_date"></dd>
                            </div>
                            <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/3">
                                <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.documents.validUntilPrefix') }}</dt>
                                <dd class="mt-1 font-semibold text-brand-700 dark:text-brand-400" x-text="previewDoc.valid_until_label"></dd>
                            </div>
                        </dl>

                        <div class="mt-4">
                            <h4 class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                {{ __('tps.documents.form.summary') }}
                            </h4>
                            <div class="mt-1.5 rounded-xl border border-gray-100 bg-gray-50 p-4 text-xs leading-relaxed whitespace-pre-line text-gray-700 dark:border-gray-800 dark:bg-white/3 dark:text-gray-300" x-text="previewDoc.summary"></div>
                        </div>

                        <div class="mt-4 rounded-xl border border-gray-100 bg-gray-50/70 px-3.5 py-2.5 text-[11px] text-gray-500 dark:border-gray-800 dark:bg-white/2 dark:text-gray-400">
                            <span>{{ __('tps.documents.auditNotePrefix') }}:</span>
                            <strong class="text-gray-700 dark:text-gray-300" x-text="previewDoc.uploader_name"></strong>
                            • <span x-text="previewDoc.updated_at"></span> WIB
                        </div>

                        <div class="mt-5 flex flex-wrap items-center justify-between gap-2.5 border-t border-gray-100 pt-4 dark:border-gray-800">
                            <div class="flex flex-wrap items-center gap-2">
                                <a
                                    :href="previewDoc.show_url"
                                    class="inline-flex h-10 items-center justify-center rounded-lg border border-gray-300 bg-white px-3.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200"
                                >
                                    {{ __('tps.documents.openFullPage') }}
                                </a>
                                <a
                                    :href="previewDoc.edit_url"
                                    class="inline-flex h-10 items-center justify-center gap-1 rounded-lg border border-gray-300 bg-white px-3.5 text-xs font-semibold text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200"
                                >
                                    <x-svg.pencil class="size-3.5" />
                                    <span>{{ __('tps.common.edit') }}</span>
                                </a>
                            </div>

                            <div class="flex items-center gap-2">
                                <template x-if="previewDoc.has_pdf">
                                    <a
                                        :href="previewDoc.download_url"
                                        class="inline-flex h-10 items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-4 text-xs font-semibold text-white transition hover:bg-brand-700"
                                    >
                                        <x-svg.paper-clip class="size-4" />
                                        <span>{{ __('tps.documents.downloadPdf') }}</span>
                                    </a>
                                </template>
                                <template x-if="!previewDoc.has_pdf">
                                    <span class="text-xs text-gray-400 dark:text-gray-500">
                                        {{ __('tps.documents.noPdfAttached') }}
                                    </span>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
@endsection
