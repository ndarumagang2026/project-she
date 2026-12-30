@extends('layouts.app')

@section('content')
    @php
        $shouldReopenResolveModal = $errors->has('corrective_action') && old('_resolve_action');
    @endphp

    <x-common.page-breadcrumb pageTitle="tps.spills.title" />

    <div
        class="space-y-6"
        x-data="{
            resolveModalOpen: @js((bool) $shouldReopenResolveModal),
            resolveAction: @js((string) old('_resolve_action', '')),
            resolveLabel: @js((string) old('_resolve_label', '')),
            openResolveModal(actionUrl, label) {
                this.resolveAction = actionUrl;
                this.resolveLabel = label;
                this.resolveModalOpen = true;
            },
            closeResolveModal() {
                this.resolveModalOpen = false;
            }
        }"
        @keydown.escape.window="closeResolveModal()"
    >
        <!-- Header & Quick Links -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.spills.title') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.spills.subtitle') }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="{{ route('emergency.index') }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-error-200 bg-error-50 px-4 py-2.5 text-xs font-semibold text-error-700 transition hover:bg-error-100 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300"
                >
                    <x-svg.alert class="size-4" />
                    <span>{{ __('tps.spills.openSopButton') }}</span>
                </a>
                <a
                    href="{{ route('spills.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-error-600 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-error-700"
                >
                    <x-svg.plus class="size-4" />
                    <span>{{ __('tps.spills.createPageButton') }}</span>
                </a>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($summary['active_dlh_required'] > 0)
            <div class="rounded-2xl border border-error-300 bg-error-50 p-4 text-sm text-error-800 dark:border-error-500/40 dark:bg-error-500/15 dark:text-error-200" role="alert">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3">
                        <x-svg.octagon-alert class="mt-0.5 size-5 shrink-0 text-error-600 dark:text-error-400" />
                        <div>
                            <p class="font-bold">
                                {{ __('tps.spills.activeDlhAlertTitle', ['count' => $summary['active_dlh_required']]) }}
                            </p>
                            <p class="mt-0.5 text-xs">
                                {{ __('tps.spills.dlhBannerBody') }}
                            </p>
                        </div>
                    </div>
                    <a
                        href="{{ route('spills.index', ['dlh' => 1]) }}"
                        class="inline-flex shrink-0 items-center justify-center rounded-lg bg-error-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-error-700"
                    >
                        {{ __('tps.spills.filterDlhOnly') }}
                    </a>
                </div>
            </div>
        @endif

        <!-- KPI Summary Strip -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.spills.summaryTotal') }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white/90">{{ $summary['total'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.spills.summaryActive') }}</p>
                <p class="mt-2 text-2xl font-bold text-warning-600 dark:text-warning-400">{{ $summary['active'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.spills.summaryDlh') }}</p>
                <p class="mt-2 text-2xl font-bold text-error-600 dark:text-error-400">{{ $summary['dlh_required'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.spills.summaryResolved') }}</p>
                <p class="mt-2 text-2xl font-bold text-brand-700 dark:text-brand-400">{{ $summary['resolved'] }}</p>
            </div>
        </div>

        <!-- Split 2-Column Workspace: Quick Spill Report Form (5) + Incident Log (7) -->
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
            <!-- Quick Report Form -->
            <div class="xl:col-span-5">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
                    <div class="mb-5 flex items-center gap-3 border-b border-gray-100 pb-4 dark:border-gray-800">
                        <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-400">
                            <x-svg.alert class="size-5" />
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-gray-900 dark:text-white/90">
                                {{ __('tps.spills.quickFormTitle') }}
                            </h2>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ __('tps.spills.quickFormSubtitle') }}
                            </p>
                        </div>
                    </div>

                    @include('pages.spills._form', [
                        'categories' => $categories,
                        'zones' => $zones,
                        'compact' => true,
                    ])
                </div>
            </div>

            <!-- Incident Log & Status Tracking -->
            <div class="xl:col-span-7">
                <div class="flex h-full flex-col justify-between rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
                    <div>
                        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h2 class="text-base font-bold text-gray-900 dark:text-white/90">
                                    {{ __('tps.spills.logTitle') }}
                                </h2>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ __('tps.spills.logSubtitle') }}
                                </p>
                            </div>
                            <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                                Zero Harm Target
                            </span>
                        </div>

                        <!-- Filters -->
                        <form method="GET" action="{{ route('spills.index') }}" class="mb-5 grid grid-cols-1 gap-2.5 sm:grid-cols-12">
                            <div class="sm:col-span-5">
                                <div class="relative">
                                    <span class="pointer-events-none absolute start-3 top-1/2 -translate-y-1/2 text-gray-400">
                                        <x-svg.search class="size-4" />
                                    </span>
                                    <input
                                        type="search"
                                        name="search"
                                        value="{{ $filters['search'] }}"
                                        placeholder="{{ __('tps.spills.searchPlaceholder') }}"
                                        class="h-10 w-full rounded-lg border border-gray-300 bg-transparent py-2 ps-9 pe-3 text-xs text-gray-800 placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                                    />
                                </div>
                            </div>
                            <div class="sm:col-span-3">
                                <select
                                    name="status"
                                    class="h-10 w-full rounded-lg border border-gray-300 bg-white px-2.5 text-xs text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                                >
                                    <option value="">{{ __('tps.spills.allStatuses') }}</option>
                                    <option value="{{ \App\Models\SpillIncident::STATUS_DILAPORKAN }}" @selected($filters['status'] === \App\Models\SpillIncident::STATUS_DILAPORKAN)>
                                        {{ __('tps.spills.statusDilaporkan') }}
                                    </option>
                                    <option value="{{ \App\Models\SpillIncident::STATUS_DALAM_PENANGANAN }}" @selected($filters['status'] === \App\Models\SpillIncident::STATUS_DALAM_PENANGANAN)>
                                        {{ __('tps.spills.statusDalamPenanganan') }}
                                    </option>
                                    <option value="{{ \App\Models\SpillIncident::STATUS_SELESAI }}" @selected($filters['status'] === \App\Models\SpillIncident::STATUS_SELESAI)>
                                        {{ __('tps.spills.statusSelesai') }}
                                    </option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <select
                                    name="severity"
                                    class="h-10 w-full rounded-lg border border-gray-300 bg-white px-2.5 text-xs text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                                >
                                    <option value="">{{ __('tps.spills.allSeverities') }}</option>
                                    <option value="{{ \App\Models\SpillIncident::SEVERITY_RINGAN }}" @selected($filters['severity'] === \App\Models\SpillIncident::SEVERITY_RINGAN)>
                                        {{ __('tps.spills.severityRingan') }}
                                    </option>
                                    <option value="{{ \App\Models\SpillIncident::SEVERITY_SEDANG }}" @selected($filters['severity'] === \App\Models\SpillIncident::SEVERITY_SEDANG)>
                                        {{ __('tps.spills.severitySedang') }}
                                    </option>
                                    <option value="{{ \App\Models\SpillIncident::SEVERITY_DARURAT_TINGGI }}" @selected($filters['severity'] === \App\Models\SpillIncident::SEVERITY_DARURAT_TINGGI)>
                                        {{ __('tps.spills.severityDaruratTinggi') }}
                                    </option>
                                </select>
                            </div>
                            <div class="flex items-center gap-1.5 sm:col-span-2">
                                <button
                                    type="submit"
                                    class="inline-flex h-10 flex-1 cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-3 text-xs font-semibold text-white transition hover:bg-brand-700"
                                >
                                    {{ __('tps.common.filter') }}
                                </button>
                                @if ($filters['search'] !== '' || $filters['status'] !== '' || $filters['severity'] !== '' || $filters['dlh'])
                                    <a
                                        href="{{ route('spills.index') }}"
                                        class="inline-flex h-10 items-center justify-center rounded-lg border border-gray-300 bg-white px-2.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300"
                                    >
                                        {{ __('tps.common.reset') }}
                                    </a>
                                @endif
                            </div>
                        </form>

                        <!-- Incident Cards List -->
                        <div class="space-y-3.5">
                            @forelse ($incidents as $incident)
                                @php
                                    $isResolved = $incident->status === \App\Models\SpillIncident::STATUS_SELESAI;

                                    $statusLabel = match ($incident->status) {
                                        \App\Models\SpillIncident::STATUS_SELESAI => __('tps.spills.statusSelesai'),
                                        \App\Models\SpillIncident::STATUS_DALAM_PENANGANAN => __('tps.spills.statusDalamPenanganan'),
                                        default => __('tps.spills.statusDilaporkan'),
                                    };
                                    $statusClasses = match ($incident->status) {
                                        \App\Models\SpillIncident::STATUS_SELESAI => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
                                        \App\Models\SpillIncident::STATUS_DALAM_PENANGANAN => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
                                        default => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
                                    };

                                    $severityLabel = match ($incident->severity) {
                                        \App\Models\SpillIncident::SEVERITY_DARURAT_TINGGI => __('tps.spills.severityDaruratTinggi'),
                                        \App\Models\SpillIncident::SEVERITY_SEDANG => __('tps.spills.severitySedang'),
                                        default => __('tps.spills.severityRingan'),
                                    };
                                    $severityClasses = match ($incident->severity) {
                                        \App\Models\SpillIncident::SEVERITY_DARURAT_TINGGI => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
                                        \App\Models\SpillIncident::SEVERITY_SEDANG => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
                                        default => 'border-gray-200 bg-gray-100 text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                    };
                                @endphp

                                <div class="rounded-2xl border {{ $incident->requires_dlh_report && ! $isResolved ? 'border-error-200 bg-error-50/30 dark:border-error-500/30 dark:bg-error-500/5' : 'border-gray-200 bg-gray-50/60 dark:border-gray-800 dark:bg-white/2' }} p-4">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a
                                                href="{{ route('spills.show', $incident) }}"
                                                class="font-mono text-xs font-bold text-gray-900 hover:text-brand-700 hover:underline dark:text-white/90 dark:hover:text-brand-400"
                                            >
                                                {{ $incident->incident_code }}
                                            </a>
                                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $statusClasses }}">
                                                {{ $statusLabel }}
                                            </span>
                                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $severityClasses }}">
                                                {{ $severityLabel }}
                                            </span>
                                            @if ($incident->requires_dlh_report)
                                                <span class="inline-flex items-center gap-1 rounded-full border border-error-200 bg-error-50 px-2.5 py-0.5 text-[11px] font-bold text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300">
                                                    {{ __('tps.spills.dlhBadge') }}
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-[11px] text-gray-500 dark:text-gray-400">
                                            {{ $incident->reported_at->format('d/m/Y H:i') }} WIB
                                        </span>
                                    </div>

                                    <h3 class="mt-2 text-sm font-bold text-gray-900 dark:text-white/90">
                                        <a href="{{ route('spills.show', $incident) }}" class="hover:text-brand-700 hover:underline dark:hover:text-brand-400">
                                            {{ $incident->chemical_name }}
                                        </a>
                                    </h3>

                                    <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                                        {{ $incident->location_detail }}
                                        • <strong class="text-gray-800 dark:text-gray-200">{{ $incident->volume_label }}</strong>
                                        ({{ number_format((float) $incident->estimated_volume_liters, 2, ',', '.') }} L)
                                        • {{ __('tps.spills.reporterLabel') }}: {{ $incident->reporter_name }}
                                    </p>

                                    <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-gray-700 dark:text-gray-300">
                                        {{ $incident->chronology }}
                                    </p>

                                    @if ($isResolved && $incident->corrective_action)
                                        <div class="mt-2.5 rounded-xl border border-brand-200 bg-brand-50/70 px-3 py-2 text-xs text-brand-900 dark:border-brand-500/30 dark:bg-brand-500/10 dark:text-brand-200">
                                            <span class="font-semibold">{{ __('tps.spills.correctiveActionLabel') }}:</span>
                                            {{ \Illuminate\Support\Str::limit($incident->corrective_action, 140) }}
                                        </div>
                                    @endif

                                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-gray-200/70 pt-3 dark:border-gray-800">
                                        <div class="flex flex-wrap items-center gap-2 text-[11px] text-gray-500 dark:text-gray-400">
                                            @if ($incident->evidence_photo_path)
                                                <a
                                                    href="{{ route('spills.evidence', $incident) }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="inline-flex items-center gap-1 font-semibold text-brand-700 hover:underline dark:text-brand-400"
                                                >
                                                    <x-svg.camera class="size-3.5" />
                                                    <span>{{ __('tps.spills.viewEvidence') }}</span>
                                                </a>
                                            @endif
                                            <a
                                                href="{{ route('spills.pdf', $incident) }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 font-semibold text-gray-700 hover:underline dark:text-gray-300"
                                            >
                                                <x-svg.page class="size-3.5" />
                                                <span>{{ __('tps.spills.printReportPdf') }}</span>
                                            </a>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-2">
                                            @if (! $isResolved)
                                                <button
                                                    type="button"
                                                    @click="openResolveModal(@js(route('spills.resolve', $incident)), @js($incident->incident_code.' — '.$incident->chemical_name))"
                                                    class="inline-flex cursor-pointer items-center gap-1 rounded-lg bg-brand-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-brand-700"
                                                >
                                                    <x-svg.check-circle class="size-3.5" />
                                                    <span>{{ __('tps.spills.resolveAction') }}</span>
                                                </button>
                                            @endif
                                            <a
                                                href="{{ route('spills.show', $incident) }}"
                                                class="inline-flex items-center gap-1 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-white/5"
                                            >
                                                <span>{{ __('tps.spills.detailAction') }}</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-2xl border border-dashed border-gray-200 p-10 text-center dark:border-gray-800">
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white/90">
                                        {{ __('tps.spills.emptyTitle') }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        {{ __('tps.spills.emptyDescription') }}
                                    </p>
                                </div>
                            @endforelse
                        </div>

                        @if ($incidents->hasPages())
                            <div class="mt-4 border-t border-gray-100 pt-4 dark:border-gray-800">
                                {{ $incidents->links() }}
                            </div>
                        @endif
                    </div>

                    <div class="mt-5 rounded-xl border border-warning-200 bg-warning-50 p-3.5 text-xs text-warning-900 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-200">
                        <strong>{{ __('tps.spills.k3NotePrefix') }}:</strong>
                        {{ __('tps.spills.k3NoteBody') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Resolve Incident Modal -->
        <div
            x-show="resolveModalOpen"
            x-cloak
            class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
        >
            <div @click.outside="closeResolveModal()" class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white/90">
                            {{ __('tps.spills.resolveModalTitle') }}
                        </h3>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ __('tps.spills.resolveModalSubtitle') }}
                        </p>
                    </div>
                    <button
                        type="button"
                        @click="closeResolveModal()"
                        class="rounded-lg p-1 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/5"
                    >
                        <x-svg.x class="size-5" />
                    </button>
                </div>

                <div class="mt-3 rounded-xl border border-brand-200 bg-brand-50 px-3.5 py-2.5 text-xs font-semibold text-brand-800 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300" x-text="resolveLabel"></div>

                <form method="POST" :action="resolveAction" class="mt-4 space-y-4">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_resolve_action" :value="resolveAction" />
                    <input type="hidden" name="_resolve_label" :value="resolveLabel" />

                    <div>
                        <label for="modal_corrective_action" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('tps.spills.form.correctiveAction') }}<span class="text-error-500">*</span>
                        </label>
                        <textarea
                            id="modal_corrective_action"
                            name="corrective_action"
                            rows="4"
                            required
                            minlength="10"
                            maxlength="3000"
                            placeholder="{{ __('tps.spills.form.correctiveActionPlaceholder') }}"
                            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                        >{{ old('corrective_action') }}</textarea>
                        @error('corrective_action')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2.5 border-t border-gray-100 pt-4 dark:border-gray-800">
                        <button
                            type="button"
                            @click="closeResolveModal()"
                            class="inline-flex h-10 cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                        >
                            {{ __('tps.common.cancel') }}
                        </button>
                        <button
                            type="submit"
                            class="inline-flex h-10 cursor-pointer items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-4 text-sm font-semibold text-white transition hover:bg-brand-700"
                        >
                            <x-svg.check-circle class="size-4" />
                            <span>{{ __('tps.spills.confirmResolveButton') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
