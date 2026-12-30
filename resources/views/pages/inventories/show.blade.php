@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="tps.inventories.detailTitle" />

    @php
        $category = $inventory->wasteCategory;
        $linkedMsds = $inventory->msdsDocument ?? $category?->msdsDocuments?->first();
        $isDisposed = $inventory->status === \App\Models\WasteInventory::STATUS_DISPOSED;
        $daysStored = $inventory->daysStored();
        $maxDays = (int) ($category?->max_storage_days ?? 90);
        $remainingDays = $inventory->remainingDays();

        $statusLabel = match ($inventory->status) {
            \App\Models\WasteInventory::STATUS_DISPOSED => __('tps.inventories.statusDisposed'),
            \App\Models\WasteInventory::STATUS_SCHEDULED_PICKUP => __('tps.inventories.statusScheduledPickup'),
            default => __('tps.inventories.statusStored'),
        };
        $statusClasses = match (true) {
            $isDisposed => 'border-gray-200 bg-gray-100 text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300',
            $remainingDays < 0 => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
            $remainingDays <= 15 => 'border-warning-200 bg-warning-50 text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300',
            default => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
        };
    @endphp

    <div
        class="space-y-6"
        x-data="{
            disposeModalOpen: {{ $errors->has('festronik_manifest_no') || $errors->has('transporter_name') || $errors->has('transaction_date') ? 'true' : 'false' }},
            deleteModalOpen: false
        }"
        @keydown.escape.window="disposeModalOpen = false; deleteModalOpen = false"
    >
        <!-- Header & Action Buttons -->
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-sm font-bold text-brand-700 dark:text-brand-400">
                        {{ $inventory->batch_number }}
                    </span>
                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $statusClasses }}">
                        {{ $statusLabel }}
                    </span>
                </div>
                <h1 class="mt-1 text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ $category?->waste_code }} — {{ $category?->name }}
                </h1>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('inventories.index') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-white/5"
                >
                    <x-svg.arrow-left class="size-3.5 rtl:rotate-180" />
                    <span>{{ __('tps.common.back') }}</span>
                </a>

                @if ($linkedMsds !== null)
                    <a
                        href="{{ route('msds.show', $linkedMsds) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-brand-200 bg-brand-50 px-3.5 py-2 text-xs font-semibold text-brand-700 transition hover:bg-brand-100 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300"
                    >
                        <x-svg.file class="size-3.5" />
                        <span>{{ __('tps.inventories.viewMsds') }}</span>
                    </a>
                @endif

                <a
                    href="{{ route('inventories.label-pdf', $inventory) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-white/5"
                >
                    <x-svg.page class="size-3.5" />
                    <span>{{ __('tps.inventories.printLabel') }}</span>
                </a>

                @if (! $isDisposed)
                    <a
                        href="{{ route('inventories.edit', $inventory) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-white/5"
                    >
                        <x-svg.pencil class="size-3.5" />
                        <span>{{ __('tps.common.edit') }}</span>
                    </a>

                    <button
                        type="button"
                        @click="disposeModalOpen = true"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-700"
                    >
                        <span>{{ __('tps.inventories.disposeAction') }}</span>
                    </button>
                @endif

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
            <div class="rounded-xl border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('status'))
            <div class="rounded-xl border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300" role="alert">
                {{ $errors->first('status') }}
            </div>
        @endif

        <!-- Detail Summary Grid -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs lg:col-span-7 dark:border-gray-800 dark:bg-white/3">
                <h2 class="border-b border-gray-100 pb-3 text-base font-semibold text-gray-900 dark:border-gray-800 dark:text-white/90">
                    {{ __('tps.inventories.batchInfoTitle') }}
                </h2>
                <dl class="mt-4 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                        <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.inventories.table.stockPackage') }}</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                            {{ number_format((float) $inventory->weight_kg, 2, ',', '.') }} kg ({{ $inventory->package_count }} {{ $inventory->package_type }})
                        </dd>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                        <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.inventories.table.hazard') }}</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                            {{ $category?->hazard_characteristic ?? '-' }}
                        </dd>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                        <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.inventories.table.zone') }}</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                            {{ $inventory->storageZone?->code }} — {{ $inventory->storageZone?->name }}
                        </dd>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                        <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.inventories.recordedByLabel') }}</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                            {{ $inventory->recorder?->name ?? '-' }}
                        </dd>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                        <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.inventories.entryDateLabel') }}</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                            {{ $inventory->entry_date->format('d/m/Y') }}
                        </dd>
                    </div>
                    <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                        <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.inventories.expiryDateLabel') }}</dt>
                        <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                            {{ $inventory->max_expiry_date->format('d/m/Y') }}
                            <span class="ms-1 text-xs font-normal text-gray-500 dark:text-gray-400">
                                ({{ __('tps.inventories.daysProgress', ['stored' => $daysStored, 'max' => $maxDays]) }})
                            </span>
                        </dd>
                    </div>
                    @if ($isDisposed)
                        <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                            <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.inventories.manifestLabel') }}</dt>
                            <dd class="mt-1 font-mono font-semibold text-brand-700 dark:text-brand-400">
                                {{ $inventory->manifest_number ?? '-' }}
                            </dd>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-3.5 dark:bg-white/3">
                            <dt class="text-xs text-gray-500 dark:text-gray-400">{{ __('tps.inventories.disposedAtLabel') }}</dt>
                            <dd class="mt-1 font-semibold text-gray-900 dark:text-white/90">
                                {{ $inventory->disposed_at?->format('d/m/Y H:i') ?? '-' }}
                            </dd>
                        </div>
                    @endif
                </dl>

                @if ($inventory->notes)
                    <div class="mt-4 rounded-xl border border-gray-100 bg-gray-50 p-3.5 text-xs text-gray-700 dark:border-gray-800 dark:bg-white/3 dark:text-gray-300">
                        <span class="block font-semibold text-gray-900 dark:text-white/90">{{ __('tps.inventories.form.notes') }}</span>
                        <p class="mt-1 leading-relaxed">{{ $inventory->notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Transactions History -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs lg:col-span-5 dark:border-gray-800 dark:bg-white/3">
                <h2 class="border-b border-gray-100 pb-3 text-base font-semibold text-gray-900 dark:border-gray-800 dark:text-white/90">
                    {{ __('tps.inventories.transactionsTitle') }}
                </h2>

                <div class="mt-4 space-y-3">
                    @foreach ($inventory->transactions as $tx)
                        @php
                            $txLabel = match ($tx->transaction_type) {
                                \App\Models\WasteTransaction::TYPE_OUT => __('tps.inventories.transactionOut'),
                                \App\Models\WasteTransaction::TYPE_ADJUSTMENT => __('tps.inventories.transactionAdjustment'),
                                default => __('tps.inventories.transactionIn'),
                            };
                            $txClasses = match ($tx->transaction_type) {
                                \App\Models\WasteTransaction::TYPE_OUT => 'border-blue-light-200 bg-blue-light-50 text-blue-light-700 dark:border-blue-light-500/30 dark:bg-blue-light-500/15 dark:text-blue-light-300',
                                default => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
                            };
                        @endphp
                        <div class="rounded-xl border border-gray-100 bg-gray-50 p-3.5 text-xs dark:border-gray-800 dark:bg-white/3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[11px] font-semibold {{ $txClasses }}">
                                    {{ $txLabel }}
                                </span>
                                <span class="text-gray-500 dark:text-gray-400">
                                    {{ $tx->transaction_date->format('d/m/Y') }}
                                </span>
                            </div>
                            <p class="mt-2 font-semibold text-gray-900 dark:text-white/90">
                                {{ number_format((float) $tx->weight_kg, 2, ',', '.') }} kg
                            </p>
                            @if ($tx->festronik_manifest_no)
                                <p class="mt-1 text-gray-600 dark:text-gray-300">
                                    Manifest: <span class="font-mono font-semibold">{{ $tx->festronik_manifest_no }}</span>
                                </p>
                            @endif
                            @if ($tx->transporter_name)
                                <p class="mt-0.5 text-gray-600 dark:text-gray-300">
                                    Pengangkut: {{ $tx->transporter_name }}
                                </p>
                            @endif
                            @if ($tx->notes)
                                <p class="mt-1 text-gray-500 dark:text-gray-400">{{ $tx->notes }}</p>
                            @endif
                            <p class="mt-1.5 text-[11px] text-gray-400">
                                {{ $tx->creator?->name ?? '-' }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if (! $isDisposed)
            <!-- Dispose Modal -->
            <div
                x-show="disposeModalOpen"
                x-cloak
                class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-xs"
                role="dialog"
                aria-modal="true"
            >
                <div @click.outside="disposeModalOpen = false" class="w-full max-w-lg rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white/90">
                        {{ __('tps.inventories.disposeModalTitle') }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        {{ __('tps.inventories.disposeModalSubtitle') }}
                    </p>

                    <form method="POST" action="{{ route('inventories.dispose', $inventory) }}" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <label for="show_manifest_no" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('tps.inventories.form.manifestNo') }}<span class="text-error-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="show_manifest_no"
                                name="festronik_manifest_no"
                                value="{{ old('festronik_manifest_no') }}"
                                required
                                maxlength="100"
                                placeholder="{{ __('tps.inventories.form.manifestPlaceholder') }}"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                            />
                            @error('festronik_manifest_no')
                                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="show_transporter_name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('tps.inventories.form.transporterName') }}<span class="text-error-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="show_transporter_name"
                                name="transporter_name"
                                value="{{ old('transporter_name') }}"
                                required
                                maxlength="150"
                                placeholder="{{ __('tps.inventories.form.transporterPlaceholder') }}"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                            />
                            @error('transporter_name')
                                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="show_transaction_date" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('tps.inventories.form.transactionDate') }}<span class="text-error-500">*</span>
                            </label>
                            <input
                                type="date"
                                id="show_transaction_date"
                                name="transaction_date"
                                value="{{ old('transaction_date', now()->toDateString()) }}"
                                max="{{ now()->toDateString() }}"
                                required
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                            />
                        </div>
                        <div>
                            <label for="show_dispose_notes" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('tps.inventories.form.disposeNotes') }}
                            </label>
                            <textarea
                                id="show_dispose_notes"
                                name="notes"
                                rows="2"
                                class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                            >{{ old('notes') }}</textarea>
                        </div>
                        <div class="flex items-center justify-end gap-3 pt-2">
                            <button
                                type="button"
                                @click="disposeModalOpen = false"
                                class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                            >
                                {{ __('tps.common.cancel') }}
                            </button>
                            <button
                                type="submit"
                                class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700"
                            >
                                {{ __('tps.inventories.confirmDisposeButton') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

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
                    {{ __('tps.inventories.confirmDeleteTitle') }}
                </h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    <span class="font-mono font-semibold text-gray-900 dark:text-white">{{ $inventory->batch_number }}</span>
                    {{ __('tps.inventories.confirmDeleteMessage') }}
                </p>
                <div class="mt-6 flex items-center justify-end gap-3">
                    <button
                        type="button"
                        @click="deleteModalOpen = false"
                        class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                    >
                        {{ __('tps.common.cancel') }}
                    </button>
                    <form method="POST" action="{{ route('inventories.destroy', $inventory) }}">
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
