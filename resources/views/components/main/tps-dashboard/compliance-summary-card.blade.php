@props(['documents'])

@php
    $documentsUrl = \Illuminate\Support\Facades\Route::has('documents.index')
        ? route('documents.index')
        : url('/documents');
@endphp

<div class="flex h-full flex-col justify-between rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
    <div>
        <div class="mb-4 flex items-center justify-between gap-3">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white/90">
                {{ __('tps.dashboard.complianceCard.title') }}
            </h2>
            <a
                href="{{ $documentsUrl }}"
                class="inline-flex items-center gap-1 text-xs font-semibold text-brand-700 transition hover:text-brand-800 hover:underline dark:text-brand-400 dark:hover:text-brand-300"
            >
                <span>{{ __('tps.dashboard.complianceCard.viewAll') }}</span>
                <x-svg.arrow-right class="size-3.5 rtl:rotate-180" />
            </a>
        </div>

        <div class="space-y-3">
            @forelse ($documents as $doc)
                @php
                    $isIso = $doc->doc_group === \App\Models\ComplianceDocument::GROUP_ISO;

                    $badgeLabel = match ($doc->status) {
                        \App\Models\ComplianceDocument::STATUS_KEDALUWARSA => __('tps.dashboard.complianceCard.statusKedaluwarsa'),
                        \App\Models\ComplianceDocument::STATUS_AKAN_BERAKHIR => __('tps.dashboard.complianceCard.statusAkanBerakhir'),
                        default => $isIso
                            ? __('tps.dashboard.complianceCard.statusIsoAktif')
                            : __('tps.dashboard.complianceCard.statusAktif'),
                    };

                    $badgeClasses = match ($doc->status) {
                        \App\Models\ComplianceDocument::STATUS_KEDALUWARSA => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
                        \App\Models\ComplianceDocument::STATUS_AKAN_BERAKHIR => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
                        default => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
                    };
                @endphp

                <div class="flex items-start justify-between gap-3 rounded-xl border border-gray-100 bg-gray-50 p-3.5 dark:border-gray-800 dark:bg-white/3">
                    <div class="min-w-0">
                        <div class="truncate text-xs font-semibold text-gray-900 dark:text-white/90">
                            {{ $doc->title }}
                        </div>
                        <div class="mt-0.5 truncate text-[11px] text-gray-500 dark:text-gray-400">
                            {{ __('tps.dashboard.complianceCard.regPrefix') }} {{ $doc->registration_number }}
                        </div>
                    </div>
                    <span class="inline-flex shrink-0 items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold {{ $badgeClasses }}">
                        {{ $badgeLabel }}
                    </span>
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-gray-200 p-6 text-center text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400">
                    {{ __('tps.dashboard.complianceCard.empty') }}
                </div>
            @endforelse
        </div>
    </div>
</div>
