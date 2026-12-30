@props(['inventories'])

@php
    $inventoriesUrl = \Illuminate\Support\Facades\Route::has('inventories.index')
        ? route('inventories.index')
        : url('/inventories');
@endphp

<div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
    <div class="mb-4 flex items-center justify-between gap-3">
        <h2 class="text-base font-semibold text-gray-900 dark:text-white/90">
            {{ __('tps.dashboard.recentStock.title') }}
        </h2>
        <a
            href="{{ $inventoriesUrl }}"
            class="inline-flex items-center gap-1 text-xs font-semibold text-brand-700 transition hover:text-brand-800 hover:underline dark:text-brand-400 dark:hover:text-brand-300"
        >
            <span>{{ __('tps.dashboard.recentStock.viewAll') }}</span>
            <x-svg.arrow-right class="size-3.5 rtl:rotate-180" />
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-800">
            <thead class="bg-gray-50 dark:bg-white/3">
                <tr>
                    <th scope="col" class="px-3 py-2.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                        {{ __('tps.dashboard.recentStock.colCode') }}
                    </th>
                    <th scope="col" class="px-3 py-2.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                        {{ __('tps.dashboard.recentStock.colName') }}
                    </th>
                    <th scope="col" class="px-3 py-2.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                        {{ __('tps.dashboard.recentStock.colQuantity') }}
                    </th>
                    <th scope="col" class="px-3 py-2.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                        {{ __('tps.dashboard.recentStock.colZone') }}
                    </th>
                    <th scope="col" class="px-3 py-2.5 text-end text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                        {{ __('tps.dashboard.recentStock.colStorageStatus') }}
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-xs dark:divide-gray-800">
                @forelse ($inventories as $inventory)
                    @php
                        $daysStored = $inventory->daysStored();
                        $maxDays = (int) ($inventory->wasteCategory?->max_storage_days ?? 90);
                        $remainingDays = $inventory->remainingDays();
                        $isOverdue = $remainingDays < 0;
                        $isWarning = ! $isOverdue && $inventory->isExpiringSoon(15);

                        $statusBadgeClasses = match (true) {
                            $isOverdue => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
                            $isWarning => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
                            default => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
                        };
                    @endphp
                    <tr class="transition-colors hover:bg-gray-50/70 dark:hover:bg-white/2">
                        <td class="px-3 py-3 font-mono font-bold whitespace-nowrap text-brand-700 dark:text-brand-400">
                            {{ $inventory->wasteCategory?->waste_code ?? '-' }}
                        </td>
                        <td class="px-3 py-3">
                            <a href="{{ route('inventories.show', $inventory) }}" class="font-semibold text-gray-800 transition hover:text-brand-700 hover:underline dark:text-white/90 dark:hover:text-brand-400">
                                {{ $inventory->wasteCategory?->name ?? '-' }}
                            </a>
                            <div class="text-[11px] text-gray-500 dark:text-gray-400">
                                {{ $inventory->batch_number }}
                            </div>
                        </td>
                        <td class="px-3 py-3 whitespace-nowrap text-gray-600 dark:text-gray-300">
                            {{ number_format((float) $inventory->weight_kg, 0, ',', '.') }} kg
                            <span class="text-gray-400 dark:text-gray-500">
                                ({{ $inventory->package_count }} {{ $inventory->package_type }})
                            </span>
                        </td>
                        <td class="px-3 py-3 whitespace-nowrap">
                            <span class="inline-flex items-center rounded-lg border border-gray-200 bg-gray-50 px-2 py-0.5 font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                {{ $inventory->storageZone?->code ?? '-' }}
                            </span>
                        </td>
                        <td class="px-3 py-3 text-end whitespace-nowrap">
                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 font-semibold {{ $statusBadgeClasses }}">
                                {{ __('tps.dashboard.recentStock.daysFormat', ['stored' => $daysStored, 'max' => $maxDays]) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-3 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                            {{ __('tps.dashboard.recentStock.empty') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
