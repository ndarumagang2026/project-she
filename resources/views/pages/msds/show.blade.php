@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb :pageTitle="$msd->chemical_name" :show-title="false" :parents="[['label' => 'tps.msds.title', 'url' => route('msds.index')]]" />

    @php
        $physical = is_array($msd->physical_properties) ? $msd->physical_properties : [];
        $firstAid = is_array($msd->first_aid_measures) ? $msd->first_aid_measures : [];
        $ppe = is_array($msd->required_ppe) ? $msd->required_ppe : [];
        $pictograms = is_array($msd->ghs_pictograms) ? $msd->ghs_pictograms : [];
        $isDanger = $msd->signal_word === \App\Models\MsdsDocument::SIGNAL_BAHAYA;
    @endphp

    <div
        class="space-y-6"
        x-data="{ deleteModalOpen: false }"
        @keydown.escape.window="deleteModalOpen = false"
    >
        <!-- Header & Actions -->
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-3 py-0.5 text-xs font-bold text-brand-800 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                        LDKB / MSDS • GHS
                    </span>
                    @if ($msd->is_featured)
                        <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                            {{ __('tps.msds.featuredBadge') }}
                        </span>
                    @endif
                </div>
                <h1 class="mt-1.5 text-title-sm font-bold text-gray-900 dark:text-white/90">
                    {{ $msd->chemical_name }}
                </h1>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Referensi keselamatan penanganan, penyimpanan, dan tanggap darurat sesuai GHS &amp; Permenperin No. 23/M-IND/PER/4/2013.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('msds.index') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                >
                    <x-svg.arrow-left class="size-3.5 rtl:rotate-180" />
                    <span>{{ __('tps.common.back') }}</span>
                </a>

                @if ($msd->file_path)
                    <a
                        href="{{ route('msds.download', $msd) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-brand-200 bg-brand-50 px-3.5 py-2 text-xs font-semibold text-brand-700 transition hover:bg-brand-100 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300"
                    >
                        <x-svg.paper-clip class="size-3.5" />
                        <span>{{ __('tps.msds.downloadOriginalPdf') }}</span>
                    </a>
                @endif

                <a
                    href="{{ route('msds.pdf', $msd) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-700"
                >
                    <x-svg.page class="size-3.5" />
                    <span>{{ __('tps.msds.printSummaryPdf') }}</span>
                </a>

                <a
                    href="{{ route('msds.edit', $msd) }}"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200"
                >
                    <x-svg.pencil class="size-3.5" />
                    <span>{{ __('tps.common.edit') }}</span>
                </a>

                <button
                    type="button"
                    @click="deleteModalOpen = true"
                    class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-error-200 bg-error-50 px-3 py-2 text-xs font-semibold text-error-700 transition hover:bg-error-100 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300"
                >
                    <x-svg.trash-bin class="size-3.5" />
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

        <!-- Block 1: Identity & GHS Hazard Pictograms -->
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <div class="grid grid-cols-1 items-center gap-6 lg:grid-cols-12">
                <div class="space-y-3 lg:col-span-8">
                    <h2 class="border-b border-gray-100 pb-2 text-base font-bold text-gray-900 dark:border-gray-800 dark:text-white/90">
                        {{ __('tps.msds.section1Title') }}
                    </h2>
                    <div class="grid grid-cols-1 gap-3 text-xs sm:grid-cols-2">
                        <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                            <span class="block text-gray-500 dark:text-gray-400">{{ __('tps.msds.field.synonyms') }}</span>
                            <strong class="mt-0.5 block text-sm text-gray-900 dark:text-white/90">{{ $msd->synonyms ?? $msd->chemical_name }}</strong>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                            <span class="block text-gray-500 dark:text-gray-400">{{ __('tps.msds.field.chemicalFormula') }} &amp; {{ __('tps.msds.field.molecularWeight') }}</span>
                            <strong class="mt-0.5 block text-sm text-gray-900 dark:text-white/90">
                                {{ $msd->chemical_formula }}
                                @if ($msd->molecular_weight)
                                    • {{ $msd->molecular_weight }}
                                @endif
                            </strong>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                            <span class="block text-gray-500 dark:text-gray-400">{{ __('tps.msds.field.casNumber') }} / {{ __('tps.msds.field.unNumber') }}</span>
                            <strong class="mt-0.5 block font-mono text-sm text-gray-900 dark:text-white/90">
                                CAS: {{ $msd->cas_number }} | {{ $msd->un_number ?? '-' }}
                            </strong>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                            <span class="block text-gray-500 dark:text-gray-400">{{ __('tps.msds.field.wasteCategory') }}</span>
                            <strong class="mt-0.5 block text-sm text-brand-700 dark:text-brand-400">
                                @if ($msd->wasteCategory)
                                    {{ $msd->wasteCategory->waste_code }} ({{ $msd->wasteCategory->name }})
                                @else
                                    -
                                @endif
                            </strong>
                        </div>
                    </div>
                </div>

                <!-- GHS Panel -->
                <div class="flex flex-col items-center rounded-2xl border p-4 text-center lg:col-span-4 {{ $isDanger ? 'border-error-200 bg-error-50/70 dark:border-error-500/30 dark:bg-error-500/10' : 'border-warning-200 bg-warning-50/70 dark:border-warning-500/30 dark:bg-warning-500/10' }}">
                    <span class="mb-3 inline-flex items-center rounded-full px-3 py-0.5 text-[11px] font-extrabold tracking-wider text-white uppercase {{ $isDanger ? 'bg-error-600' : 'bg-warning-600' }}">
                        {{ __('tps.msds.signalPrefix') }} {{ $msd->signal_word }}
                    </span>

                    <div class="my-2 flex flex-wrap items-center justify-center gap-4">
                        @foreach ($pictograms as $code)
                            <x-main.msds.ghs-pictogram :code="$code" size="md" :show-label="true" />
                        @endforeach
                    </div>

                    <p class="mt-2 text-xs leading-relaxed font-medium {{ $isDanger ? 'text-error-800 dark:text-error-200' : 'text-warning-800 dark:text-warning-200' }}">
                        {{ $msd->hazard_statements }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Blocks 2, 3, 4, 5 Grid -->
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <!-- Block 2: Composition & Physical/Chemical Properties -->
            <div class="space-y-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <h2 class="flex items-center gap-2 text-sm font-bold text-brand-800 dark:text-brand-300">
                    <span class="flex size-6 items-center justify-center rounded-lg bg-brand-100 text-xs font-extrabold text-brand-800 dark:bg-brand-500/20 dark:text-brand-300">2</span>
                    <span>{{ __('tps.msds.section2Title') }}</span>
                </h2>
                <dl class="divide-y divide-gray-100 text-xs dark:divide-gray-800">
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.msds.field.composition') }}</dt>
                        <dd class="text-end font-semibold text-gray-900 dark:text-white/90">{{ $msd->composition }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.msds.field.formColor') }}</dt>
                        <dd class="text-end font-semibold text-gray-900 dark:text-white/90">{{ $physical['form_color'] ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.msds.field.odor') }}</dt>
                        <dd class="text-end font-semibold text-gray-900 dark:text-white/90">{{ $physical['odor'] ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.msds.field.ph') }}</dt>
                        <dd class="text-end font-bold text-error-700 dark:text-error-400">{{ $physical['ph'] ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.msds.field.boilingPoint') }} / {{ __('tps.msds.field.meltingPoint') }}</dt>
                        <dd class="text-end font-semibold text-gray-900 dark:text-white/90">
                            {{ $physical['boiling_point'] ?? '-' }} / {{ $physical['melting_point'] ?? '-' }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.msds.field.specificGravity') }}</dt>
                        <dd class="text-end font-semibold text-gray-900 dark:text-white/90">{{ $physical['specific_gravity'] ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-gray-500 dark:text-gray-400">{{ __('tps.msds.field.solubility') }}</dt>
                        <dd class="text-end font-semibold text-warning-700 dark:text-warning-300">{{ $physical['solubility'] ?? '-' }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Block 3: First Aid Measures (P3K) -->
            <div class="space-y-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <h2 class="flex items-center gap-2 text-sm font-bold text-brand-800 dark:text-brand-300">
                    <span class="flex size-6 items-center justify-center rounded-lg bg-brand-100 text-xs font-extrabold text-brand-800 dark:bg-brand-500/20 dark:text-brand-300">3</span>
                    <span>{{ __('tps.msds.section3Title') }}</span>
                </h2>
                <ul class="space-y-2.5 text-xs text-gray-700 dark:text-gray-300">
                    <li class="rounded-xl bg-gray-50 p-3 dark:bg-white/3">
                        <strong class="block text-gray-900 dark:text-white/90">• {{ __('tps.msds.field.eyeContact') }}:</strong>
                        <p class="mt-0.5 leading-relaxed">{{ $firstAid['eye_contact'] ?? '-' }}</p>
                    </li>
                    <li class="rounded-xl bg-gray-50 p-3 dark:bg-white/3">
                        <strong class="block text-gray-900 dark:text-white/90">• {{ __('tps.msds.field.skinContact') }}:</strong>
                        <p class="mt-0.5 leading-relaxed">{{ $firstAid['skin_contact'] ?? '-' }}</p>
                    </li>
                    <li class="rounded-xl bg-gray-50 p-3 dark:bg-white/3">
                        <strong class="block text-gray-900 dark:text-white/90">• {{ __('tps.msds.field.inhalation') }}:</strong>
                        <p class="mt-0.5 leading-relaxed">{{ $firstAid['inhalation'] ?? '-' }}</p>
                    </li>
                    <li class="rounded-xl bg-gray-50 p-3 dark:bg-white/3">
                        <strong class="block text-gray-900 dark:text-white/90">• {{ __('tps.msds.field.ingestion') }}:</strong>
                        <p class="mt-0.5 leading-relaxed">{{ $firstAid['ingestion'] ?? '-' }}</p>
                    </li>
                </ul>
            </div>

            <!-- Block 4: Required PPE -->
            <div class="space-y-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <h2 class="flex items-center gap-2 text-sm font-bold text-brand-800 dark:text-brand-300">
                    <span class="flex size-6 items-center justify-center rounded-lg bg-brand-100 text-xs font-extrabold text-brand-800 dark:bg-brand-500/20 dark:text-brand-300">4</span>
                    <span>{{ __('tps.msds.section4Title') }}</span>
                </h2>
                <div class="grid grid-cols-1 gap-3 text-xs sm:grid-cols-2">
                    <div class="rounded-xl border border-brand-100 bg-brand-50/50 p-3.5 dark:border-brand-500/20 dark:bg-brand-500/10">
                        <div class="font-bold text-brand-900 dark:text-brand-300">{{ __('tps.msds.field.ppeEyeFace') }}</div>
                        <p class="mt-1 leading-relaxed text-gray-600 dark:text-gray-300">{{ $ppe['eye_face'] ?? '-' }}</p>
                    </div>
                    <div class="rounded-xl border border-brand-100 bg-brand-50/50 p-3.5 dark:border-brand-500/20 dark:bg-brand-500/10">
                        <div class="font-bold text-brand-900 dark:text-brand-300">{{ __('tps.msds.field.ppeHands') }}</div>
                        <p class="mt-1 leading-relaxed text-gray-600 dark:text-gray-300">{{ $ppe['hands'] ?? '-' }}</p>
                    </div>
                    <div class="rounded-xl border border-brand-100 bg-brand-50/50 p-3.5 dark:border-brand-500/20 dark:bg-brand-500/10">
                        <div class="font-bold text-brand-900 dark:text-brand-300">{{ __('tps.msds.field.ppeBodyFeet') }}</div>
                        <p class="mt-1 leading-relaxed text-gray-600 dark:text-gray-300">{{ $ppe['body_feet'] ?? '-' }}</p>
                    </div>
                    <div class="rounded-xl border border-brand-100 bg-brand-50/50 p-3.5 dark:border-brand-500/20 dark:bg-brand-500/10">
                        <div class="font-bold text-brand-900 dark:text-brand-300">{{ __('tps.msds.field.ppeRespiratory') }}</div>
                        <p class="mt-1 leading-relaxed text-gray-600 dark:text-gray-300">{{ $ppe['respiratory'] ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Block 5: Storage, Neutralizer & Incompatibility -->
            <div class="space-y-3 rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <h2 class="flex items-center gap-2 text-sm font-bold text-brand-800 dark:text-brand-300">
                    <span class="flex size-6 items-center justify-center rounded-lg bg-brand-100 text-xs font-extrabold text-brand-800 dark:bg-brand-500/20 dark:text-brand-300">5</span>
                    <span>{{ __('tps.msds.section5Title') }}</span>
                </h2>

                @if ($msd->neutralizer_agent)
                    <div class="rounded-xl border border-brand-200 bg-brand-50 p-3.5 text-xs dark:border-brand-500/30 dark:bg-brand-500/15">
                        <span class="block font-semibold text-brand-800 dark:text-brand-300">{{ __('tps.msds.field.neutralizer') }}</span>
                        <p class="mt-0.5 text-sm font-bold text-brand-900 dark:text-white">{{ $msd->neutralizer_agent }}</p>
                    </div>
                @endif

                <div class="rounded-xl border border-error-200/70 bg-error-50/40 p-3.5 text-xs leading-relaxed text-gray-700 dark:border-error-500/20 dark:bg-error-500/10 dark:text-gray-300">
                    <span class="block font-bold text-error-700 dark:text-error-300">{{ __('tps.msds.field.storageIncompatibility') }}</span>
                    <p class="mt-1">{{ $msd->storage_incompatibility }}</p>
                </div>

                @if ($msd->wasteInventories->isNotEmpty())
                    <div class="border-t border-gray-100 pt-3 dark:border-gray-800">
                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">
                            {{ __('tps.msds.linkedBatches', ['count' => $msd->wasteInventories->count()]) }}
                        </span>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($msd->wasteInventories as $inv)
                                <a
                                    href="{{ route('inventories.show', $inv) }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1 text-xs font-medium text-gray-700 transition hover:border-brand-500 hover:text-brand-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200"
                                >
                                    <span class="font-mono font-bold">{{ $inv->batch_number }}</span>
                                    <span>({{ $inv->storageZone?->code ?? '-' }})</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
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
                    {{ __('tps.msds.confirmDeleteTitle') }}
                </h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    <span class="font-semibold text-gray-900 dark:text-white">{{ $msd->chemical_name }}</span>
                    {{ __('tps.msds.confirmDeleteMessage') }}
                </p>
                <div class="mt-6 flex items-center justify-end gap-3">
                    <button
                        type="button"
                        @click="deleteModalOpen = false"
                        class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                    >
                        {{ __('tps.common.cancel') }}
                    </button>
                    <form method="POST" action="{{ route('msds.destroy', $msd) }}">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-error-600 px-4 py-2 text-sm font-semibold text-white hover:bg-error-700"
                        >
                            {{ __('tps.common.delete') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
