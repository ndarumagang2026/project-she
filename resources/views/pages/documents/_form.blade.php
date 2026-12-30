@props([
    'document' => null,
    'defaultGroup' => \App\Models\ComplianceDocument::GROUP_PERIZINAN,
    'submitLabel' => null,
])

@php
    $isEdit = $document !== null;
    $selectedGroup = old('doc_group', $document?->doc_group ?? $defaultGroup);
    $selectedStatus = old('status', $document?->status ?? \App\Models\ComplianceDocument::STATUS_AKTIF);
    $issueDateValue = old('issue_date', $document?->issue_date?->format('Y-m-d') ?? '');
    $validUntilDateValue = old('valid_until_date', $document?->valid_until_date?->format('Y-m-d') ?? '');
@endphp

<div class="space-y-5">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <!-- Document Group -->
        <div>
            <label for="doc_group" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                {{ __('tps.documents.form.docGroup') }}<span class="text-error-500">*</span>
            </label>
            <select
                id="doc_group"
                name="doc_group"
                required
                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            >
                <option value="{{ \App\Models\ComplianceDocument::GROUP_PERIZINAN }}" @selected($selectedGroup === \App\Models\ComplianceDocument::GROUP_PERIZINAN)>
                    {{ __('tps.documents.tabPerizinan') }}
                </option>
                <option value="{{ \App\Models\ComplianceDocument::GROUP_ISO }}" @selected($selectedGroup === \App\Models\ComplianceDocument::GROUP_ISO)>
                    {{ __('tps.documents.tabIso') }}
                </option>
            </select>
            @error('doc_group')
                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Document Code -->
        <div>
            <label for="doc_code" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                {{ __('tps.documents.form.docCode') }}<span class="text-error-500">*</span>
            </label>
            <input
                type="text"
                id="doc_code"
                name="doc_code"
                value="{{ old('doc_code', $document?->doc_code ?? '') }}"
                required
                maxlength="60"
                placeholder="{{ __('tps.documents.form.docCodePlaceholder') }}"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 font-mono text-sm text-gray-800 uppercase shadow-theme-xs placeholder:font-sans placeholder:normal-case placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            />
            @error('doc_code')
                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Status -->
        <div>
            <label for="doc_status" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                {{ __('tps.documents.form.status') }}<span class="text-error-500">*</span>
            </label>
            <select
                id="doc_status"
                name="status"
                required
                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            >
                <option value="{{ \App\Models\ComplianceDocument::STATUS_AKTIF }}" @selected($selectedStatus === \App\Models\ComplianceDocument::STATUS_AKTIF)>
                    {{ __('tps.documents.statusAktif') }}
                </option>
                <option value="{{ \App\Models\ComplianceDocument::STATUS_AKAN_BERAKHIR }}" @selected($selectedStatus === \App\Models\ComplianceDocument::STATUS_AKAN_BERAKHIR)>
                    {{ __('tps.documents.statusAkanBerakhir') }}
                </option>
                <option value="{{ \App\Models\ComplianceDocument::STATUS_KEDALUWARSA }}" @selected($selectedStatus === \App\Models\ComplianceDocument::STATUS_KEDALUWARSA)>
                    {{ __('tps.documents.statusKedaluwarsa') }}
                </option>
            </select>
            @error('status')
                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Title -->
    <div>
        <label for="doc_title" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
            {{ __('tps.documents.form.title') }}<span class="text-error-500">*</span>
        </label>
        <input
            type="text"
            id="doc_title"
            name="title"
            value="{{ old('title', $document?->title ?? '') }}"
            required
            maxlength="200"
            placeholder="{{ __('tps.documents.form.titlePlaceholder') }}"
            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
        />
        @error('title')
            <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <!-- Registration Number -->
        <div>
            <label for="doc_registration_number" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                {{ __('tps.documents.form.registrationNumber') }}<span class="text-error-500">*</span>
            </label>
            <input
                type="text"
                id="doc_registration_number"
                name="registration_number"
                value="{{ old('registration_number', $document?->registration_number ?? '') }}"
                required
                maxlength="120"
                placeholder="{{ __('tps.documents.form.registrationPlaceholder') }}"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 font-mono text-sm text-gray-800 shadow-theme-xs placeholder:font-sans placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            />
            @error('registration_number')
                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Issuer -->
        <div>
            <label for="doc_issuer" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                {{ __('tps.documents.form.issuer') }}<span class="text-error-500">*</span>
            </label>
            <input
                type="text"
                id="doc_issuer"
                name="issuer"
                value="{{ old('issuer', $document?->issuer ?? '') }}"
                required
                maxlength="200"
                placeholder="{{ __('tps.documents.form.issuerPlaceholder') }}"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            />
            @error('issuer')
                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <!-- Issue Date -->
        <div>
            <label for="doc_issue_date" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                {{ __('tps.documents.form.issueDate') }}
                <span class="font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
            </label>
            <input
                type="date"
                id="doc_issue_date"
                name="issue_date"
                value="{{ $issueDateValue }}"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            />
            @error('issue_date')
                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Valid Until Date -->
        <div>
            <label for="doc_valid_until_date" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                {{ __('tps.documents.form.validUntilDate') }}
                <span class="font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
            </label>
            <input
                type="date"
                id="doc_valid_until_date"
                name="valid_until_date"
                value="{{ $validUntilDateValue }}"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            />
            @error('valid_until_date')
                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Valid Until Label -->
        <div>
            <label for="doc_valid_until_label" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                {{ __('tps.documents.form.validUntilLabel') }}<span class="text-error-500">*</span>
            </label>
            <input
                type="text"
                id="doc_valid_until_label"
                name="valid_until_label"
                value="{{ old('valid_until_label', $document?->valid_until_label ?? '') }}"
                required
                maxlength="150"
                placeholder="{{ __('tps.documents.form.validUntilLabelPlaceholder') }}"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
            />
            @error('valid_until_label')
                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Scope Summary -->
    <div>
        <label for="doc_summary" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
            {{ __('tps.documents.form.summary') }}<span class="text-error-500">*</span>
        </label>
        <textarea
            id="doc_summary"
            name="summary"
            rows="4"
            required
            maxlength="3000"
            placeholder="{{ __('tps.documents.form.summaryPlaceholder') }}"
            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
        >{{ old('summary', $document?->summary ?? '') }}</textarea>
        @error('summary')
            <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
        @enderror
    </div>

    <!-- Private PDF Attachment -->
    <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-white/3">
        <label for="doc_file" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
            {{ __('tps.documents.form.documentFile') }}
            <span class="font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
        </label>
        <input
            type="file"
            id="doc_file"
            name="document_file"
            accept="application/pdf,.pdf"
            class="block w-full rounded-lg border border-gray-300 bg-white text-xs text-gray-700 file:me-3 file:border-0 file:bg-gray-100 file:px-3.5 file:py-2.5 file:text-xs file:font-semibold file:text-gray-700 hover:file:bg-gray-200 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:file:bg-gray-800 dark:file:text-gray-200"
        />
        <p class="mt-1.5 text-[11px] text-gray-500 dark:text-gray-400">
            {{ __('tps.documents.form.documentFileHint') }}
        </p>
        @error('document_file')
            <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
        @enderror

        @if ($isEdit && $document->file_path)
            <div class="mt-3 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-brand-200 bg-brand-50 px-3 py-2 text-xs text-brand-800 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-200">
                <div class="flex items-center gap-2">
                    <x-svg.paper-clip class="size-4 shrink-0" />
                    <span>{{ __('tps.documents.form.currentFile') }}</span>
                </div>
                <a
                    href="{{ route('documents.download', $document) }}"
                    class="font-semibold underline hover:text-brand-900 dark:hover:text-white"
                >
                    {{ __('tps.documents.downloadPdf') }}
                </a>
            </div>
            <label class="mt-2.5 inline-flex cursor-pointer items-center gap-2 text-xs text-error-700 dark:text-error-400">
                <input
                    type="checkbox"
                    name="remove_file"
                    value="1"
                    @checked(old('remove_file'))
                    class="size-4 rounded border-gray-300 text-error-600 focus:ring-error-500"
                />
                <span>{{ __('tps.documents.form.removeFile') }}</span>
            </label>
        @endif
    </div>

    <!-- Form Actions -->
    <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-gray-100 pt-4 dark:border-gray-800">
        <a
            href="{{ $isEdit ? route('documents.show', $document) : route('documents.index') }}"
            class="inline-flex h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/5"
        >
            {{ __('tps.common.cancel') }}
        </a>
        <button
            type="submit"
            class="inline-flex h-11 cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700"
        >
            {{ $submitLabel ?? ($isEdit ? __('tps.common.saveChanges') : __('tps.common.save')) }}
        </button>
    </div>
</div>
