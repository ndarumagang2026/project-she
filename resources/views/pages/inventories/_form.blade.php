@php
    $inventory ??= null;
    $categories ??= collect();
    $zones ??= collect();
    $msdsDocuments ??= collect();
    $submitLabel ??= 'tps.common.save';
    $cancelUrl ??= route('inventories.index');
    $isEdit = $inventory !== null;

    $categoryMeta = $categories->mapWithKeys(fn ($cat): array => [
        $cat->id => [
            'max_storage_days' => $cat->max_storage_days,
            'default_packaging' => $cat->default_packaging,
            'hazard' => $cat->hazard_characteristic,
        ],
    ]);

    $selectedCategoryId = (string) old('waste_category_id', $inventory?->waste_category_id ?? '');
    $selectedZoneId = (string) old('storage_zone_id', $inventory?->storage_zone_id ?? '');
    $selectedMsdsId = (string) old('msds_document_id', $inventory?->msds_document_id ?? '');
    $selectedStatus = (string) old('status', $inventory?->status ?? \App\Models\WasteInventory::STATUS_STORED);
    $defaultPackageType = (string) old('package_type', $inventory?->package_type ?? '');
    $defaultEntryDate = (string) old('entry_date', $inventory?->entry_date?->toDateString() ?? now()->toDateString());
@endphp

<div
    class="space-y-5"
    x-data="{
        categoryMeta: @js($categoryMeta),
        selectedCategory: @js($selectedCategoryId),
        packageType: @js($defaultPackageType),
        onCategoryChange() {
            const meta = this.categoryMeta[this.selectedCategory];
            if (meta && !this.packageType) {
                this.packageType = meta.default_packaging;
            }
        }
    }"
>
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <!-- Waste Category -->
        <div>
            <label for="waste_category_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.inventories.form.wasteCategory') }}<span class="text-error-500">*</span>
            </label>
            <select
                id="waste_category_id"
                name="waste_category_id"
                x-model="selectedCategory"
                @change="onCategoryChange()"
                required
                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            >
                <option value="">{{ __('tps.inventories.form.selectCategory') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($selectedCategoryId === (string) $category->id)>
                        {{ $category->waste_code }} — {{ $category->name }} ({{ $category->hazard_characteristic }} • Maks. {{ $category->max_storage_days }} hari)
                    </option>
                @endforeach
            </select>
            @error('waste_category_id')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Storage Zone -->
        <div>
            <label for="storage_zone_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.inventories.form.storageZone') }}<span class="text-error-500">*</span>
            </label>
            <select
                id="storage_zone_id"
                name="storage_zone_id"
                required
                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            >
                <option value="">{{ __('tps.inventories.form.selectZone') }}</option>
                @foreach ($zones as $zone)
                    <option value="{{ $zone->id }}" @selected($selectedZoneId === (string) $zone->id)>
                        {{ $zone->code }} — {{ $zone->name }} ({{ $zone->hazard_category }})
                    </option>
                @endforeach
            </select>
            @error('storage_zone_id')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
        <!-- Weight -->
        <div>
            <label for="weight_kg" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.inventories.form.weightKg') }}<span class="text-error-500">*</span>
            </label>
            <input
                type="number"
                step="0.01"
                min="0.01"
                id="weight_kg"
                name="weight_kg"
                value="{{ old('weight_kg', $inventory?->weight_kg) }}"
                required
                placeholder="Contoh: 250.50"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
            />
            @error('weight_kg')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Package Count -->
        <div>
            <label for="package_count" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.inventories.form.packageCount') }}<span class="text-error-500">*</span>
            </label>
            <input
                type="number"
                min="1"
                id="package_count"
                name="package_count"
                value="{{ old('package_count', $inventory?->package_count ?? 1) }}"
                required
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
            />
            @error('package_count')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Package Type -->
        <div>
            <label for="package_type" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.inventories.form.packageType') }}<span class="text-error-500">*</span>
            </label>
            <input
                type="text"
                id="package_type"
                name="package_type"
                x-model="packageType"
                required
                maxlength="100"
                placeholder="{{ __('tps.inventories.form.packageTypePlaceholder') }}"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
            />
            @error('package_type')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <!-- Entry Date -->
        <div>
            <label for="entry_date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.inventories.form.entryDate') }}<span class="text-error-500">*</span>
            </label>
            <input
                type="date"
                id="entry_date"
                name="entry_date"
                value="{{ $defaultEntryDate }}"
                max="{{ now()->toDateString() }}"
                required
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            />
            <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">
                {{ __('tps.inventories.form.autoExpiryHint') }}
            </p>
            @error('entry_date')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Linked MSDS Document -->
        <div>
            <label for="msds_document_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.inventories.form.msdsDocument') }}
                <span class="text-xs font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
            </label>
            <select
                id="msds_document_id"
                name="msds_document_id"
                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            >
                <option value="">{{ __('tps.inventories.form.noMsds') }}</option>
                @foreach ($msdsDocuments as $msdsDoc)
                    <option value="{{ $msdsDoc->id }}" @selected($selectedMsdsId === (string) $msdsDoc->id)>
                        {{ $msdsDoc->chemical_name }} (CAS: {{ $msdsDoc->cas_number }})
                    </option>
                @endforeach
            </select>
            @error('msds_document_id')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @if ($isEdit)
        <div>
            <label for="status" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.inventories.form.status') }}<span class="text-error-500">*</span>
            </label>
            <select
                id="status"
                name="status"
                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            >
                <option value="{{ \App\Models\WasteInventory::STATUS_STORED }}" @selected($selectedStatus === \App\Models\WasteInventory::STATUS_STORED)>
                    {{ __('tps.inventories.statusStored') }}
                </option>
                <option value="{{ \App\Models\WasteInventory::STATUS_SCHEDULED_PICKUP }}" @selected($selectedStatus === \App\Models\WasteInventory::STATUS_SCHEDULED_PICKUP)>
                    {{ __('tps.inventories.statusScheduledPickup') }}
                </option>
            </select>
            @error('status')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>
    @endif

    <!-- Notes -->
    <div>
        <label for="notes" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ __('tps.inventories.form.notes') }}
            <span class="text-xs font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
        </label>
        <textarea
            id="notes"
            name="notes"
            rows="3"
            maxlength="1000"
            placeholder="{{ __('tps.inventories.form.notesPlaceholder') }}"
            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
        >{{ old('notes', $inventory?->notes) }}</textarea>
        @error('notes')
            <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
        @enderror
    </div>

    <!-- Actions -->
    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-200 pt-5 dark:border-gray-800">
        <a
            href="{{ $cancelUrl }}"
            class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/5"
        >
            {{ __('tps.common.cancel') }}
        </a>
        <button
            type="submit"
            class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700 focus-visible:ring-3 focus-visible:ring-brand-500/25 focus-visible:outline-none"
        >
            {{ __($submitLabel) }}
        </button>
    </div>
</div>
