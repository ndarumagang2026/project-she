@props([
    'categories',
    'zones',
    'submitLabel' => null,
    'compact' => false,
])

@php
    $defaultReporter = old('reporter_name', auth()->user()?->name ?? '');
    $initialVolume = old('estimated_volume_liters', '');
    $initialSeverity = old('severity', \App\Models\SpillIncident::SEVERITY_RINGAN);
    $categoryMap = $categories->mapWithKeys(fn ($cat): array => [
        (string) $cat->id => $cat->name.' — Kode '.$cat->waste_code,
    ]);
    $zoneMap = $zones->mapWithKeys(fn ($zone): array => [
        (string) $zone->id => $zone->code.' ('.$zone->name.')',
    ]);
@endphp

<div
    x-data="{
        volume: @js((string) $initialVolume),
        severity: @js((string) $initialSeverity),
        categoryLabels: @js($categoryMap),
        zoneLabels: @js($zoneMap),
        get requiresDlh() {
            const parsed = parseFloat(this.volume);
            return (!Number.isNaN(parsed) && parsed > 20) || this.severity === 'darurat_tinggi';
        },
        fillChemical(event) {
            const label = this.categoryLabels[event.target.value];
            if (label && this.$refs.chemicalNameInput && !this.$refs.chemicalNameInput.value.trim()) {
                this.$refs.chemicalNameInput.value = label;
            }
        },
        fillLocation(event) {
            const label = this.zoneLabels[event.target.value];
            if (label && this.$refs.locationDetailInput && !this.$refs.locationDetailInput.value.trim()) {
                this.$refs.locationDetailInput.value = label;
            }
        }
    }"
>
    <form
        method="POST"
        action="{{ route('spills.store') }}"
        enctype="multipart/form-data"
        class="space-y-4"
    >
        @csrf

        <!-- Live K3 DLH Warning Preview -->
        <div
            x-show="requiresDlh"
            x-cloak
            class="rounded-xl border border-error-200 bg-error-50 p-3.5 text-xs text-error-800 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-200"
            role="alert"
        >
            <div class="flex items-start gap-2.5">
                <x-svg.octagon-alert class="mt-0.5 size-4 shrink-0 text-error-600 dark:text-error-400" />
                <div>
                    <p class="font-bold">{{ __('tps.spills.dlhBannerTitle') }}</p>
                    <p class="mt-0.5 leading-relaxed">{{ __('tps.spills.dlhBannerBody') }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 {{ $compact ? '' : 'md:grid-cols-2' }}">
            <!-- Waste Category (Optional quick picker) -->
            <div>
                <label for="spill_waste_category_id" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                    {{ __('tps.spills.form.wasteCategory') }}
                    <span class="font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
                </label>
                <select
                    id="spill_waste_category_id"
                    name="waste_category_id"
                    @change="fillChemical($event)"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    <option value="">{{ __('tps.spills.form.selectCategory') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('waste_category_id') === (string) $category->id)>
                            {{ $category->waste_code }} — {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('waste_category_id')
                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Chemical / Material Name -->
            <div>
                <label for="spill_chemical_name" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                    {{ __('tps.spills.form.chemicalName') }}<span class="text-error-500">*</span>
                </label>
                <input
                    x-ref="chemicalNameInput"
                    type="text"
                    id="spill_chemical_name"
                    name="chemical_name"
                    value="{{ old('chemical_name') }}"
                    required
                    maxlength="200"
                    placeholder="{{ __('tps.spills.form.chemicalNamePlaceholder') }}"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('chemical_name')
                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <!-- Storage Zone -->
            <div>
                <label for="spill_storage_zone_id" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                    {{ __('tps.spills.form.storageZone') }}
                    <span class="font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
                </label>
                <select
                    id="spill_storage_zone_id"
                    name="storage_zone_id"
                    @change="fillLocation($event)"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    <option value="">{{ __('tps.spills.form.selectZone') }}</option>
                    @foreach ($zones as $zone)
                        <option value="{{ $zone->id }}" @selected((string) old('storage_zone_id') === (string) $zone->id)>
                            {{ $zone->code }} — {{ $zone->name }}
                        </option>
                    @endforeach
                </select>
                @error('storage_zone_id')
                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Location Detail -->
            <div>
                <label for="spill_location_detail" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                    {{ __('tps.spills.form.locationDetail') }}<span class="text-error-500">*</span>
                </label>
                <input
                    x-ref="locationDetailInput"
                    type="text"
                    id="spill_location_detail"
                    name="location_detail"
                    value="{{ old('location_detail') }}"
                    required
                    maxlength="200"
                    placeholder="{{ __('tps.spills.form.locationDetailPlaceholder') }}"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('location_detail')
                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <!-- Estimated Volume (Liters) -->
            <div>
                <label for="spill_estimated_volume_liters" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                    {{ __('tps.spills.form.volumeLiters') }}<span class="text-error-500">*</span>
                </label>
                <input
                    type="number"
                    id="spill_estimated_volume_liters"
                    name="estimated_volume_liters"
                    x-model="volume"
                    step="0.01"
                    min="0.01"
                    max="999999.99"
                    required
                    placeholder="Contoh: 5 atau 25.5"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                <p class="mt-1 text-[11px] text-gray-500 dark:text-gray-400">
                    {{ __('tps.spills.form.volumeHint') }}
                </p>
                @error('estimated_volume_liters')
                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Descriptive Volume Label -->
            <div>
                <label for="spill_volume_label" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                    {{ __('tps.spills.form.volumeLabel') }}
                    <span class="font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
                </label>
                <input
                    type="text"
                    id="spill_volume_label"
                    name="volume_label"
                    value="{{ old('volume_label') }}"
                    maxlength="100"
                    placeholder="{{ __('tps.spills.form.volumeLabelPlaceholder') }}"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('volume_label')
                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <!-- Severity -->
            <div>
                <label for="spill_severity" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                    {{ __('tps.spills.form.severity') }}<span class="text-error-500">*</span>
                </label>
                <select
                    id="spill_severity"
                    name="severity"
                    x-model="severity"
                    required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    <option value="{{ \App\Models\SpillIncident::SEVERITY_RINGAN }}">
                        {{ __('tps.spills.severityRinganDesc') }}
                    </option>
                    <option value="{{ \App\Models\SpillIncident::SEVERITY_SEDANG }}">
                        {{ __('tps.spills.severitySedangDesc') }}
                    </option>
                    <option value="{{ \App\Models\SpillIncident::SEVERITY_DARURAT_TINGGI }}">
                        {{ __('tps.spills.severityDaruratTinggiDesc') }}
                    </option>
                </select>
                @error('severity')
                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Reporter Name -->
            <div>
                <label for="spill_reporter_name" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                    {{ __('tps.spills.form.reporterName') }}<span class="text-error-500">*</span>
                </label>
                <input
                    type="text"
                    id="spill_reporter_name"
                    name="reporter_name"
                    value="{{ $defaultReporter }}"
                    required
                    maxlength="150"
                    placeholder="{{ __('tps.spills.form.reporterPlaceholder') }}"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('reporter_name')
                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <!-- Initial Status -->
            <div>
                <label for="spill_status" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                    {{ __('tps.spills.form.initialStatus') }}
                </label>
                <select
                    id="spill_status"
                    name="status"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    <option value="{{ \App\Models\SpillIncident::STATUS_DALAM_PENANGANAN }}" @selected(old('status', \App\Models\SpillIncident::STATUS_DALAM_PENANGANAN) === \App\Models\SpillIncident::STATUS_DALAM_PENANGANAN)>
                        {{ __('tps.spills.statusDalamPenanganan') }}
                    </option>
                    <option value="{{ \App\Models\SpillIncident::STATUS_DILAPORKAN }}" @selected(old('status') === \App\Models\SpillIncident::STATUS_DILAPORKAN)>
                        {{ __('tps.spills.statusDilaporkan') }}
                    </option>
                </select>
                @error('status')
                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Evidence Photo -->
            <div>
                <label for="spill_evidence_photo" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                    {{ __('tps.spills.form.evidencePhoto') }}
                    <span class="font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
                </label>
                <input
                    type="file"
                    id="spill_evidence_photo"
                    name="evidence_photo"
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full rounded-lg border border-gray-300 bg-white text-xs text-gray-700 file:me-3 file:border-0 file:bg-gray-100 file:px-3.5 file:py-2.5 file:text-xs file:font-semibold file:text-gray-700 hover:file:bg-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:file:bg-gray-800 dark:file:text-gray-200"
                />
                <p class="mt-1 text-[11px] text-gray-500 dark:text-gray-400">
                    {{ __('tps.spills.form.evidencePhotoHint') }}
                </p>
                @error('evidence_photo')
                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Chronology -->
        <div>
            <label for="spill_chronology" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                {{ __('tps.spills.form.chronology') }}<span class="text-error-500">*</span>
            </label>
            <textarea
                id="spill_chronology"
                name="chronology"
                rows="3"
                required
                maxlength="3000"
                placeholder="{{ __('tps.spills.form.chronologyPlaceholder') }}"
                class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            >{{ old('chronology') }}</textarea>
            @error('chronology')
                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2.5 pt-1">
            @if (! $compact)
                <a
                    href="{{ route('spills.index') }}"
                    class="inline-flex h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/5"
                >
                    {{ __('tps.common.cancel') }}
                </a>
            @endif
            <button
                type="submit"
                class="inline-flex h-11 {{ $compact ? 'w-full' : '' }} cursor-pointer items-center justify-center gap-2 rounded-lg bg-error-600 px-5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-error-700 focus-visible:ring-3 focus-visible:ring-error-500/25 focus-visible:outline-none"
            >
                <x-svg.alert class="size-4" />
                <span>{{ $submitLabel ?? __('tps.spills.submitButton') }}</span>
            </button>
        </div>
    </form>
</div>
