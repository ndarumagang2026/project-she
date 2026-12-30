@extends('layouts.app')

@section('content')
    @php
        $isResolved = $spill->status === \App\Models\SpillIncident::STATUS_SELESAI;
        $isReportedOnly = $spill->status === \App\Models\SpillIncident::STATUS_DILAPORKAN;
        $linkedMsds = $spill->wasteCategory?->msdsDocuments?->first();

        $statusLabel = match ($spill->status) {
            \App\Models\SpillIncident::STATUS_SELESAI => __('tps.spills.statusSelesai'),
            \App\Models\SpillIncident::STATUS_DALAM_PENANGANAN => __('tps.spills.statusDalamPenanganan'),
            default => __('tps.spills.statusDilaporkan'),
        };
        $statusClasses = match ($spill->status) {
            \App\Models\SpillIncident::STATUS_SELESAI => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
            \App\Models\SpillIncident::STATUS_DALAM_PENANGANAN => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
            default => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
        };

        $severityLabel = match ($spill->severity) {
            \App\Models\SpillIncident::SEVERITY_DARURAT_TINGGI => __('tps.spills.severityDaruratTinggiDesc'),
            \App\Models\SpillIncident::SEVERITY_SEDANG => __('tps.spills.severitySedangDesc'),
            default => __('tps.spills.severityRinganDesc'),
        };
        $severityClasses = match ($spill->severity) {
            \App\Models\SpillIncident::SEVERITY_DARURAT_TINGGI => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
            \App\Models\SpillIncident::SEVERITY_SEDANG => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
            default => 'border-gray-200 bg-gray-100 text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300',
        };
    @endphp

    <x-common.page-breadcrumb pageTitle="tps.spills.detailTitle" />

    <div class="space-y-6" x-data="{ deleteModalOpen: false }" @keydown.escape.window="deleteModalOpen = false">
        <!-- Header & Actions -->
        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-sm font-bold text-gray-700 dark:text-gray-300">
                        {{ $spill->incident_code }}
                    </span>
                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $statusClasses }}">
                        {{ $statusLabel }}
                    </span>
                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $severityClasses }}">
                        {{ $severityLabel }}
                    </span>
                </div>
                <h1 class="mt-2 text-title-sm font-bold text-gray-900 dark:text-white/90">
                    {{ $spill->chemical_name }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ $spill->location_detail }} • {{ __('tps.spills.reportedAtLabel') }}: {{ $spill->reported_at->format('d F Y, H:i') }} WIB
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('spills.index') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                >
                    <x-svg.arrow-left class="size-4 rtl:rotate-180" />
                    <span>{{ __('tps.common.back') }}</span>
                </a>
                @if ($linkedMsds)
                    <a
                        href="{{ route('msds.show', $linkedMsds) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-brand-200 bg-brand-50 px-3.5 py-2.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300"
                    >
                        <x-svg.file class="size-4" />
                        <span>{{ __('tps.inventories.viewMsds') }}</span>
                    </a>
                @endif
                <a
                    href="{{ route('spills.pdf', $spill) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-3.5 py-2.5 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-brand-700"
                >
                    <x-svg.page class="size-4" />
                    <span>{{ __('tps.spills.printReportPdf') }}</span>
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
            <div class="rounded-xl border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('status'))
            <div class="rounded-xl border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300" role="alert">
                {{ $errors->first('status') }}
            </div>
        @endif

        <!-- Mandatory DLH Notification Alert Banner -->
        @if ($spill->requires_dlh_report)
            <div class="rounded-2xl border-2 border-error-300 bg-error-50 p-5 text-error-900 dark:border-error-500/40 dark:bg-error-500/15 dark:text-error-100" role="alert">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3">
                        <x-svg.octagon-alert class="mt-0.5 size-6 shrink-0 text-error-600 dark:text-error-400" />
                        <div>
                            <h2 class="text-sm font-bold uppercase tracking-wide">
                                {{ __('tps.spills.dlhBannerTitle') }}
                            </h2>
                            <p class="mt-1 text-xs leading-relaxed">
                                {{ __('tps.spills.dlhBannerBody') }}
                            </p>
                        </div>
                    </div>
                    <a
                        href="{{ route('emergency.index') }}"
                        class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg bg-error-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-error-700"
                    >
                        <span>{{ __('tps.spills.contactDlhButton') }}</span>
                    </a>
                </div>
            </div>
        @endif

        <!-- Main Detail Grid -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <!-- Left 7 cols: Incident Facts, Chronology & Corrective Action -->
            <div class="space-y-6 lg:col-span-7">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
                    <h2 class="border-b border-gray-100 pb-3 text-base font-bold text-gray-900 dark:border-gray-800 dark:text-white/90">
                        {{ __('tps.spills.infoSectionTitle') }}
                    </h2>

                    <dl class="mt-4 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                        <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                            <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.spills.form.wasteCategory') }}</dt>
                            <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                                @if ($spill->wasteCategory)
                                    <span class="font-mono text-brand-700 dark:text-brand-400">{{ $spill->wasteCategory->waste_code }}</span>
                                    — {{ $spill->wasteCategory->name }}
                                @else
                                    -
                                @endif
                            </dd>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                            <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.spills.form.storageZone') }}</dt>
                            <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                                {{ $spill->storageZone ? $spill->storageZone->code.' — '.$spill->storageZone->name : $spill->location_detail }}
                            </dd>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                            <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.spills.form.volumeLiters') }}</dt>
                            <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                                {{ $spill->volume_label }}
                                <span class="text-xs font-normal text-gray-500 dark:text-gray-400">
                                    ({{ number_format((float) $spill->estimated_volume_liters, 2, ',', '.') }} Liter)
                                </span>
                            </dd>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                            <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.spills.reporterLabel') }}</dt>
                            <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                                {{ $spill->reporter_name }}
                            </dd>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                            <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.spills.recordedByLabel') }}</dt>
                            <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                                {{ $spill->creator?->name ?? '-' }}
                            </dd>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                            <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.spills.dlhStatusLabel') }}</dt>
                            <dd class="mt-1 font-semibold {{ $spill->requires_dlh_report ? 'text-error-700 dark:text-error-400' : 'text-brand-700 dark:text-brand-400' }}">
                                {{ $spill->requires_dlh_report ? __('tps.spills.dlhRequiredYes') : __('tps.spills.dlhRequiredNo') }}
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-5 space-y-4">
                        <div>
                            <h3 class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                {{ __('tps.spills.form.chronology') }}
                            </h3>
                            <div class="mt-2 rounded-xl border border-gray-100 bg-gray-50 p-4 text-sm leading-relaxed whitespace-pre-line text-gray-800 dark:border-gray-800 dark:bg-white/3 dark:text-gray-200">{{ $spill->chronology }}</div>
                        </div>

                        @if ($isResolved)
                            <div>
                                <h3 class="text-xs font-bold tracking-wider text-brand-700 uppercase dark:text-brand-400">
                                    {{ __('tps.spills.correctiveActionLabel') }}
                                </h3>
                                <div class="mt-2 rounded-xl border border-brand-200 bg-brand-50/70 p-4 text-sm leading-relaxed whitespace-pre-line text-brand-950 dark:border-brand-500/30 dark:bg-brand-500/10 dark:text-brand-100">{{ $spill->corrective_action }}</div>
                                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                    {{ __('tps.spills.resolvedMeta', [
                                        'user' => $spill->resolver?->name ?? '-',
                                        'date' => $spill->resolved_at?->format('d F Y, H:i') ?? '-',
                                    ]) }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Evidence Photo Card -->
                @if ($spill->evidence_photo_path)
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
                        <div class="mb-3 flex items-center justify-between gap-2">
                            <h2 class="text-base font-bold text-gray-900 dark:text-white/90">
                                {{ __('tps.spills.evidenceSectionTitle') }}
                            </h2>
                            <a
                                href="{{ route('spills.evidence', $spill) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:underline dark:text-brand-400"
                            >
                                <span>{{ __('tps.spills.openFullImage') }}</span>
                                <x-svg.arrow-right class="size-3.5 rtl:rotate-180" />
                            </a>
                        </div>
                        <div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-950">
                            <img
                                src="{{ route('spills.evidence', $spill) }}"
                                alt="{{ __('tps.spills.evidenceAlt', ['code' => $spill->incident_code]) }}"
                                class="max-h-96 w-full object-contain"
                            />
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right 5 cols: Workflow Actions (Start Handling / Resolve Form) -->
            <div class="space-y-6 lg:col-span-5">
                @if (! $isResolved)
                    @if ($isReportedOnly)
                        <div class="rounded-2xl border border-warning-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-warning-500/30 dark:bg-white/3">
                            <h2 class="text-base font-bold text-gray-900 dark:text-white/90">
                                {{ __('tps.spills.startHandlingTitle') }}
                            </h2>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ __('tps.spills.startHandlingDesc') }}
                            </p>
                            <form method="POST" action="{{ route('spills.in-progress', $spill) }}" class="mt-4">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-warning-500 px-4 text-sm font-semibold text-white transition hover:bg-warning-600"
                                >
                                    <span>{{ __('tps.spills.startHandlingButton') }}</span>
                                </button>
                            </form>
                        </div>
                    @endif

                    <!-- Resolve Form -->
                    <div class="rounded-2xl border border-brand-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-brand-500/30 dark:bg-white/3">
                        <h2 class="text-base font-bold text-gray-900 dark:text-white/90">
                            {{ __('tps.spills.resolveModalTitle') }}
                        </h2>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ __('tps.spills.resolveModalSubtitle') }}
                        </p>

                        <form method="POST" action="{{ route('spills.resolve', $spill) }}" class="mt-4 space-y-4">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="detail_corrective_action" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                    {{ __('tps.spills.form.correctiveAction') }}<span class="text-error-500">*</span>
                                </label>
                                <textarea
                                    id="detail_corrective_action"
                                    name="corrective_action"
                                    rows="5"
                                    required
                                    minlength="10"
                                    maxlength="3000"
                                    placeholder="{{ __('tps.spills.form.correctiveActionPlaceholder') }}"
                                    class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                                >{{ old('corrective_action') }}</textarea>
                                @error('corrective_action')
                                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-lg bg-brand-600 px-4 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700"
                            >
                                <x-svg.check-circle class="size-4" />
                                <span>{{ __('tps.spills.confirmResolveButton') }}</span>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="rounded-2xl border border-brand-200 bg-brand-50 p-5 shadow-theme-xs md:p-6 dark:border-brand-500/30 dark:bg-brand-500/15">
                        <div class="flex items-center gap-2.5 text-brand-800 dark:text-brand-200">
                            <x-svg.check-circle class="size-5 shrink-0" />
                            <h2 class="text-base font-bold">{{ __('tps.spills.closedCardTitle') }}</h2>
                        </div>
                        <p class="mt-2 text-xs leading-relaxed text-brand-900 dark:text-brand-200">
                            {{ __('tps.spills.closedCardBody') }}
                        </p>
                    </div>
                @endif

                <!-- SOP Quick Reminder -->
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white/90">
                        {{ __('tps.spills.sopReminderTitle') }}
                    </h3>
                    <p class="mt-1.5 text-xs leading-relaxed text-gray-600 dark:text-gray-400">
                        {{ __('tps.spills.sopReminderBody') }}
                    </p>
                    <a
                        href="{{ route('emergency.index') }}"
                        class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-brand-700 hover:underline dark:text-brand-400"
                    >
                        <span>{{ __('tps.spills.openSopButton') }}</span>
                        <x-svg.arrow-right class="size-3.5 rtl:rotate-180" />
                    </a>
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
                    {{ __('tps.spills.confirmDeleteTitle') }}
                </h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    <strong>{{ $spill->incident_code }}</strong> {{ __('tps.spills.confirmDeleteMessage') }}
                </p>
                <div class="mt-5 flex items-center justify-end gap-2.5">
                    <button
                        type="button"
                        @click="deleteModalOpen = false"
                        class="inline-flex h-10 cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                    >
                        {{ __('tps.common.cancel') }}
                    </button>
                    <form method="POST" action="{{ route('spills.destroy', $spill) }}">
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
