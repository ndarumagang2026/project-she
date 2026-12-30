@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="tps.inventories.title" :show-title="false" />

    @php
        $hasDisposeErrors = $errors->has('festronik_manifest_no')
            || $errors->has('transporter_name')
            || $errors->has('transaction_date')
            || $errors->has('status');
    @endphp

    <div
        class="space-y-6"
        x-data="{
            incomingModalOpen: false,
            disposeModalOpen: {{ $hasDisposeErrors && old('_dispose_action') ? 'true' : 'false' }},
            disposeAction: @js((string) old('_dispose_action', '')),
            disposeBatchLabel: @js((string) old('_dispose_batch_label', '')),
            openDisposeModal(action, label) {
                this.disposeAction = action;
                this.disposeBatchLabel = label;
                this.disposeModalOpen = true;
            },
            closeDisposeModal() {
                this.disposeModalOpen = false;
            }
        }"
        @keydown.escape.window="incomingModalOpen = false; closeDisposeModal()"
    >
        <!-- Header & Primary Action -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.inventories.title') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.inventories.subtitle') }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('inventories.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700 focus-visible:ring-3 focus-visible:ring-brand-500/25 focus-visible:outline-none"
                >
                    <x-svg.plus class="size-4" />
                    <span>{{ __('tps.inventories.addButton') }}</span>
                </a>
            </div>
        </div>

        <!-- Flash Notification -->
        @if (session('status'))
            <x-ui.alert variant="success" dismissible>
                <x-svg.check-circle class="size-4" />
                <span>{{ session('status') }}</span>
            </x-ui.alert>
        @endif

        @if ($errors->has('status'))
            <x-ui.alert variant="destructive" dismissible>
                <x-svg.octagon-alert class="size-4" />
                <span>{{ $errors->first('status') }}</span>
            </x-ui.alert>
        @endif

        <!-- KPI Summary Strip -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.inventories.summaryStoredWeight') }}</p>
                <p class="mt-2 text-2xl font-bold text-brand-700 dark:text-brand-400">
                    {{ number_format($summary['stored_weight_kg'], 0, ',', '.') }}
                    <span class="text-sm font-medium text-gray-400">kg</span>
                </p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.inventories.summaryStoredBatches') }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white/90">{{ $summary['stored_batches'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.inventories.summaryExpiring') }}</p>
                <p class="mt-2 text-2xl font-bold {{ $summary['expiring_soon'] > 0 ? 'text-warning-600 dark:text-warning-400' : 'text-brand-700 dark:text-brand-400' }}">
                    {{ $summary['expiring_soon'] }}
                </p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.inventories.summaryDisposed') }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white/90">{{ $summary['disposed_batches'] }}</p>
            </div>
        </div>

        <!-- DataTable Card -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <form method="GET" action="{{ route('inventories.index') }}" class="space-y-3 border-b border-gray-200 p-5 dark:border-gray-800">
                @if ($filters['sort'] !== '')
                    <input type="hidden" name="sort" value="{{ $filters['sort'] }}" />
                    <input type="hidden" name="direction" value="{{ $filters['direction'] }}" />
                @endif

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                        <span>{{ __('tps.datatable.show') }}</span>
                        <div class="w-20">
                            <x-ui.select name="per_page" :default-value="(string) $filters['per_page']" :auto-submit="true">
                                <x-ui.select.trigger size="sm">
                                    <x-ui.select.value />
                                </x-ui.select.trigger>
                                <x-ui.select.content>
                                    @foreach ([10, 25, 50] as $sizeOption)
                                        <x-ui.select.item value="{{ $sizeOption }}">{{ $sizeOption }}</x-ui.select.item>
                                    @endforeach
                                </x-ui.select.content>
                            </x-ui.select>
                        </div>
                        <span>{{ __('tps.datatable.entries') }}</span>
                    </div>

                    @if ($filters['search'] !== '' || $filters['hazard'] !== '' || $filters['zone'] !== null || $filters['status'] !== '' || $filters['sort'] !== '')
                        <a
                            href="{{ route('inventories.index') }}"
                            class="inline-flex h-9 items-center justify-center rounded-lg border border-gray-300 bg-white px-3 text-xs font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/5"
                        >
                            {{ __('tps.common.reset') }}
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
                    <div class="md:col-span-4">
                        <div class="relative">
                            <span class="pointer-events-none absolute start-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                                <x-svg.search class="size-4" />
                            </span>
                            <input
                                type="search"
                                name="search"
                                value="{{ $filters['search'] }}"
                                placeholder="{{ __('tps.inventories.searchPlaceholder') }}"
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-transparent py-2.5 ps-10 pe-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                            />
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <x-ui.select name="hazard" :default-value="$filters['hazard']" :auto-submit="true">
                            <x-ui.select.trigger>
                                <x-ui.select.value placeholder="{{ __('tps.inventories.allHazards') }}" />
                            </x-ui.select.trigger>
                            <x-ui.select.content>
                                <x-ui.select.item value="">{{ __('tps.inventories.allHazards') }}</x-ui.select.item>
                                @foreach ($hazards as $hazardOption)
                                    <x-ui.select.item value="{{ $hazardOption }}">{{ $hazardOption }}</x-ui.select.item>
                                @endforeach
                            </x-ui.select.content>
                        </x-ui.select>
                    </div>

                    <div class="md:col-span-2">
                        <x-ui.select name="zone" :default-value="(string) ($filters['zone'] ?? '')" :auto-submit="true">
                            <x-ui.select.trigger>
                                <x-ui.select.value placeholder="{{ __('tps.inventories.allZones') }}" />
                            </x-ui.select.trigger>
                            <x-ui.select.content>
                                <x-ui.select.item value="">{{ __('tps.inventories.allZones') }}</x-ui.select.item>
                                @foreach ($zones as $zone)
                                    <x-ui.select.item value="{{ $zone->id }}">{{ $zone->code }}</x-ui.select.item>
                                @endforeach
                            </x-ui.select.content>
                        </x-ui.select>
                    </div>

                    <div class="md:col-span-2">
                        <x-ui.select name="status" :default-value="$filters['status']" :auto-submit="true">
                            <x-ui.select.trigger>
                                <x-ui.select.value placeholder="{{ __('tps.inventories.allStatuses') }}" />
                            </x-ui.select.trigger>
                            <x-ui.select.content>
                                <x-ui.select.item value="">{{ __('tps.inventories.allStatuses') }}</x-ui.select.item>
                                <x-ui.select.item value="{{ \App\Models\WasteInventory::STATUS_STORED }}">
                                    {{ __('tps.inventories.statusStored') }}
                                </x-ui.select.item>
                                <x-ui.select.item value="{{ \App\Models\WasteInventory::STATUS_SCHEDULED_PICKUP }}">
                                    {{ __('tps.inventories.statusScheduledPickup') }}
                                </x-ui.select.item>
                                <x-ui.select.item value="{{ \App\Models\WasteInventory::STATUS_DISPOSED }}">
                                    {{ __('tps.inventories.statusDisposed') }}
                                </x-ui.select.item>
                            </x-ui.select.content>
                        </x-ui.select>
                    </div>

                    <div class="flex items-center md:col-span-2">
                        <button
                            type="submit"
                            class="inline-flex h-11 w-full cursor-pointer items-center justify-center rounded-[10px] bg-brand-600 px-4 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700"
                        >
                            {{ __('tps.common.search') }}
                        </button>
                    </div>
                </div>
            </form>

            <!-- Data Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-white/3">
                        <tr>
                            <th scope="col" class="px-4 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                <x-ui.datatable-sort column="batch_number" :label="__('tps.inventories.table.batchCode')" :sort="$filters['sort']" :direction="$filters['direction']" />
                            </th>
                            <th scope="col" class="px-4 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                <x-ui.datatable-sort column="entry_date" :label="__('tps.inventories.table.wasteName')" :sort="$filters['sort']" :direction="$filters['direction']" />
                            </th>
                            <th scope="col" class="px-4 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                {{ __('tps.inventories.table.hazard') }}
                            </th>
                            <th scope="col" class="px-4 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                <x-ui.datatable-sort column="weight_kg" :label="__('tps.inventories.table.stockPackage')" :sort="$filters['sort']" :direction="$filters['direction']" />
                            </th>
                            <th scope="col" class="px-4 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                {{ __('tps.inventories.table.zone') }}
                            </th>
                            <th scope="col" class="px-4 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                <x-ui.datatable-sort column="max_expiry_date" :label="__('tps.inventories.table.storagePeriod')" :sort="$filters['sort']" :direction="$filters['direction']" />
                            </th>
                            <th scope="col" class="px-4 py-3.5 text-end text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                {{ __('tps.inventories.table.actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white text-xs dark:divide-gray-800 dark:bg-transparent">
                        @forelse ($inventories as $inventory)
                            @php
                                $category = $inventory->wasteCategory;
                                $hazardName = $category?->hazard_characteristic ?? '-';
                                $linkedMsds = $inventory->msdsDocument ?? $category?->msdsDocuments?->first();

                                $hazardClasses = match ($hazardName) {
                                    'Korosif' => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
                                    'Mudah Terbakar' => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
                                    'Beracun' => 'border-theme-purple-500/30 bg-theme-purple-500/10 text-theme-purple-500 dark:border-theme-purple-500/40 dark:bg-theme-purple-500/15',
                                    default => 'border-gray-200 bg-gray-100 text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                };

                                $daysStored = $inventory->daysStored();
                                $maxDays = (int) ($category?->max_storage_days ?? 90);
                                $remainingDays = $inventory->remainingDays();
                                $isDisposed = $inventory->status === \App\Models\WasteInventory::STATUS_DISPOSED;
                                $isOverdue = ! $isDisposed && $remainingDays < 0;
                                $isWarning = ! $isDisposed && ! $isOverdue && $remainingDays <= 15;

                                $periodClasses = match (true) {
                                    $isDisposed => 'border-gray-200 bg-gray-100 text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                    $isOverdue => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
                                    $isWarning => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
                                    default => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
                                };
                            @endphp

                            <tr class="transition-colors hover:bg-gray-50/70 dark:hover:bg-white/2">
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <div class="font-mono text-xs font-bold text-brand-700 dark:text-brand-400">
                                        {{ $category?->waste_code ?? '-' }}
                                    </div>
                                    <a
                                        href="{{ route('inventories.show', $inventory) }}"
                                        class="mt-0.5 block font-mono text-[11px] text-gray-500 hover:text-brand-700 hover:underline dark:text-gray-400 dark:hover:text-brand-400"
                                    >
                                        {{ $inventory->batch_number }}
                                    </a>
                                </td>

                                <td class="px-4 py-3.5">
                                    <a
                                        href="{{ route('inventories.show', $inventory) }}"
                                        class="font-semibold text-gray-900 hover:text-brand-700 hover:underline dark:text-white/90 dark:hover:text-brand-400"
                                    >
                                        {{ $category?->name ?? '-' }}
                                    </a>
                                    <div class="mt-0.5 text-[11px] text-gray-500 dark:text-gray-400">
                                        {{ __('tps.inventories.entryDateLabel') }}: {{ $inventory->entry_date->format('d/m/Y') }}
                                        @if ($isDisposed && $inventory->manifest_number)
                                            • Manifest: <span class="font-mono font-semibold text-gray-700 dark:text-gray-300">{{ $inventory->manifest_number }}</span>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 font-semibold {{ $hazardClasses }}">
                                        {{ $hazardName }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <div class="font-semibold text-gray-900 dark:text-white/90">
                                        {{ number_format((float) $inventory->weight_kg, 0, ',', '.') }} kg
                                    </div>
                                    <div class="text-[11px] text-gray-500 dark:text-gray-400">
                                        {{ $inventory->package_count }} {{ $inventory->package_type }}
                                    </div>
                                </td>

                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1 font-semibold text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200">
                                        {{ $inventory->storageZone?->code ?? '-' }}
                                    </span>
                                </td>

                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    @if ($isDisposed)
                                        <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 font-semibold {{ $periodClasses }}">
                                            {{ __('tps.inventories.statusDisposed') }}
                                        </span>
                                        <div class="mt-0.5 text-[11px] text-gray-500 dark:text-gray-400">
                                            {{ $inventory->disposed_at?->format('d/m/Y') }}
                                        </div>
                                    @else
                                        <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 font-semibold {{ $periodClasses }}">
                                            {{ __('tps.inventories.daysProgress', ['stored' => $daysStored, 'max' => $maxDays]) }}
                                        </span>
                                        <div class="mt-0.5 text-[11px] {{ $isOverdue ? 'font-semibold text-error-600 dark:text-error-400' : ($isWarning ? 'font-semibold text-warning-700 dark:text-warning-300' : 'text-gray-500 dark:text-gray-400') }}">
                                            @if ($isOverdue)
                                                {{ __('tps.inventories.overdueDays', ['days' => abs($remainingDays)]) }}
                                            @else
                                                {{ __('tps.inventories.remainingDays', ['days' => $remainingDays]) }}
                                            @endif
                                        </div>
                                    @endif
                                </td>

                                <td class="px-4 py-3.5 text-end whitespace-nowrap">
                                    <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                        @if ($linkedMsds !== null)
                                            <a
                                                href="{{ route('msds.show', $linkedMsds) }}"
                                                class="inline-flex items-center gap-1 rounded-lg border border-brand-200 bg-brand-50 px-2.5 py-1.5 text-[11px] font-semibold text-brand-700 transition hover:bg-brand-100 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300"
                                            >
                                                <x-svg.file class="size-3.5" />
                                                <span>{{ __('tps.inventories.viewMsds') }}</span>
                                            </a>
                                        @endif

                                        <a
                                            href="{{ route('inventories.label-pdf', $inventory) }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex items-center gap-1 rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-white/5"
                                        >
                                            <x-svg.page class="size-3.5" />
                                            <span>{{ __('tps.inventories.printLabel') }}</span>
                                        </a>

                                        @if (! $isDisposed)
                                            <button
                                                type="button"
                                                @click="openDisposeModal(@js(route('inventories.dispose', $inventory)), @js($inventory->batch_number.' — '.($category?->waste_code ?? '').' ('.number_format((float) $inventory->weight_kg, 0, ',', '.').' kg)'))"
                                                class="inline-flex cursor-pointer items-center gap-1 rounded-lg bg-brand-600 px-2.5 py-1.5 text-[11px] font-semibold text-white transition hover:bg-brand-700"
                                            >
                                                <span>{{ __('tps.inventories.disposeAction') }}</span>
                                            </button>
                                        @endif

                                        <a
                                            href="{{ route('inventories.show', $inventory) }}"
                                            class="inline-flex items-center rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1.5 text-[11px] font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-white/10"
                                        >
                                            {{ __('tps.inventories.detailAction') }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white/90">
                                        {{ __('tps.inventories.emptyTitle') }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        {{ __('tps.inventories.emptyDescription') }}
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($inventories->total() > 0)
                <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800">
                    {{ $inventories->links() }}
                </div>
            @endif
        </div>

        <!-- Collapsible Segregation Zone Reference -->
        <div x-data="{ guideOpen: false }" class="rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <button
                type="button"
                @click="guideOpen = !guideOpen"
                :aria-expanded="guideOpen ? 'true' : 'false'"
                class="flex w-full cursor-pointer items-center justify-between gap-3 px-5 py-4 text-start text-sm font-semibold text-gray-800 transition hover:bg-gray-50/70 dark:text-white/90 dark:hover:bg-white/2"
            >
                <span>{{ __('tps.inventories.segregationTitle') }}</span>
                <x-svg.chevron-down class="size-4 text-gray-500 transition-transform duration-200" ::class="guideOpen ? 'rotate-180' : ''" />
            </button>
            <div x-show="guideOpen" x-transition x-cloak class="border-t border-gray-100 p-5 dark:border-gray-800">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-4 dark:border-gray-800 dark:bg-white/3">
                        <div class="text-xs font-bold tracking-wider text-error-700 uppercase dark:text-error-400">
                            {{ __('tps.inventories.zoneATitle') }}
                        </div>
                        <p class="mt-1.5 text-xs leading-relaxed text-gray-600 dark:text-gray-400">
                            {{ __('tps.inventories.zoneADesc') }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-4 dark:border-gray-800 dark:bg-white/3">
                        <div class="text-xs font-bold tracking-wider text-warning-700 uppercase dark:text-warning-400">
                            {{ __('tps.inventories.zoneBTitle') }}
                        </div>
                        <p class="mt-1.5 text-xs leading-relaxed text-gray-600 dark:text-gray-400">
                            {{ __('tps.inventories.zoneBDesc') }}
                        </p>
                    </div>
                    <div class="rounded-xl border border-gray-100 bg-gray-50/70 p-4 dark:border-gray-800 dark:bg-white/3">
                        <div class="text-xs font-bold tracking-wider text-brand-700 uppercase dark:text-brand-400">
                            {{ __('tps.inventories.zoneCTitle') }}
                        </div>
                        <p class="mt-1.5 text-xs leading-relaxed text-gray-600 dark:text-gray-400">
                            {{ __('tps.inventories.zoneCDesc') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dispose / Festronik Manifest Modal -->
        <div
            x-show="disposeModalOpen"
            x-cloak
            class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
        >
            <div @click.outside="closeDisposeModal()" class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white/90">
                            {{ __('tps.inventories.disposeModalTitle') }}
                        </h3>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ __('tps.inventories.disposeModalSubtitle') }}
                        </p>
                    </div>
                    <button
                        type="button"
                        @click="closeDisposeModal()"
                        class="rounded-lg p-1 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/5"
                    >
                        <x-svg.x class="size-5" />
                    </button>
                </div>

                <div class="mt-3 rounded-xl border border-brand-200 bg-brand-50 px-3.5 py-2.5 text-xs font-semibold text-brand-800 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300" x-text="disposeBatchLabel"></div>

                <form method="POST" :action="disposeAction" class="mt-4 space-y-4">
                    @csrf
                    <input type="hidden" name="_dispose_action" :value="disposeAction" />
                    <input type="hidden" name="_dispose_batch_label" :value="disposeBatchLabel" />

                    <div>
                        <label for="dispose_manifest_no" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('tps.inventories.form.manifestNo') }}<span class="text-error-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="dispose_manifest_no"
                            name="festronik_manifest_no"
                            value="{{ old('festronik_manifest_no') }}"
                            required
                            maxlength="100"
                            placeholder="{{ __('tps.inventories.form.manifestPlaceholder') }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                        />
                        @error('festronik_manifest_no')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="dispose_transporter_name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('tps.inventories.form.transporterName') }}<span class="text-error-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="dispose_transporter_name"
                            name="transporter_name"
                            value="{{ old('transporter_name') }}"
                            required
                            maxlength="150"
                            placeholder="{{ __('tps.inventories.form.transporterPlaceholder') }}"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                        />
                        @error('transporter_name')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="dispose_transaction_date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('tps.inventories.form.transactionDate') }}<span class="text-error-500">*</span>
                        </label>
                        <input
                            type="date"
                            id="dispose_transaction_date"
                            name="transaction_date"
                            value="{{ old('transaction_date', now()->toDateString()) }}"
                            max="{{ now()->toDateString() }}"
                            required
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                        />
                        @error('transaction_date')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="dispose_notes" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('tps.inventories.form.disposeNotes') }}
                            <span class="text-xs font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
                        </label>
                        <textarea
                            id="dispose_notes"
                            name="notes"
                            rows="2"
                            maxlength="1000"
                            placeholder="{{ __('tps.inventories.form.disposeNotesPlaceholder') }}"
                            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                        >{{ old('notes') }}</textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button
                            type="button"
                            @click="closeDisposeModal()"
                            class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                        >
                            {{ __('tps.common.cancel') }}
                        </button>
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-700"
                        >
                            {{ __('tps.inventories.confirmDisposeButton') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
