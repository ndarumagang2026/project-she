@extends('layouts.app')

@section('content')
    @php
        $reopenContactModal = $errors->any() && old('_modal') === 'contact';
        $reopenSopModal = $errors->any() && old('_modal') === 'sop';
    @endphp

    <x-common.page-breadcrumb pageTitle="tps.emergency.title" :show-title="false" />

    <div
        class="space-y-6"
        x-data="{
            toastMessage: '',
            toastTimer: null,

            contactModalOpen: @js($reopenContactModal),
            contactMode: @js((string) old('_contact_mode', 'create')),
            contactAction: @js((string) old('_contact_action', route('emergency.contacts.store'))),
            contactForm: {
                role_title: @js((string) old('role_title', '')),
                organization: @js((string) old('organization', '')),
                phone_number: @js((string) old('phone_number', '')),
                extension_info: @js((string) old('extension_info', '')),
                priority_label: @js((string) old('priority_label', 'Utama Internal')),
                sort_order: @js((int) old('sort_order', $nextContactOrder)),
                is_active: @js($reopenContactModal ? (bool) old('is_active') : true),
            },

            sopModalOpen: @js($reopenSopModal),
            sopMode: @js((string) old('_sop_mode', 'create')),
            sopAction: @js((string) old('_sop_action', route('emergency.sops.store'))),
            sopForm: {
                step_number: @js((int) old('step_number', $nextStepNumber)),
                title: @js((string) old('title', '')),
                description: @js((string) old('description', '')),
                is_active: @js($reopenSopModal ? (bool) old('is_active') : true),
            },

            deleteModalOpen: false,
            deleteAction: '',
            deleteLabel: '',

            showToast(message) {
                this.toastMessage = message;
                if (this.toastTimer) {
                    clearTimeout(this.toastTimer);
                }
                this.toastTimer = setTimeout(() => {
                    this.toastMessage = '';
                }, 3000);
            },

            async copyPhone(phone, label) {
                try {
                    if (navigator.clipboard && window.isSecureContext) {
                        await navigator.clipboard.writeText(phone);
                    } else {
                        const textarea = document.createElement('textarea');
                        textarea.value = phone;
                        textarea.setAttribute('readonly', '');
                        textarea.style.position = 'absolute';
                        textarea.style.left = '-9999px';
                        document.body.appendChild(textarea);
                        textarea.select();
                        document.execCommand('copy');
                        document.body.removeChild(textarea);
                    }
                    this.showToast(@js(__('tps.emergency.copiedToastPrefix')) + ' ' + phone + ' (' + label + ')');
                } catch (e) {
                    this.showToast(phone);
                }
            },

            openCreateContact() {
                this.contactMode = 'create';
                this.contactAction = @js(route('emergency.contacts.store'));
                this.contactForm = {
                    role_title: '',
                    organization: '',
                    phone_number: '',
                    extension_info: '',
                    priority_label: 'Utama Internal',
                    sort_order: @js($nextContactOrder),
                    is_active: true,
                };
                this.contactModalOpen = true;
            },

            openEditContact(contact, actionUrl) {
                this.contactMode = 'edit';
                this.contactAction = actionUrl;
                this.contactForm = {
                    role_title: contact.role_title || '',
                    organization: contact.organization || '',
                    phone_number: contact.phone_number || '',
                    extension_info: contact.extension_info || '',
                    priority_label: contact.priority_label || '',
                    sort_order: contact.sort_order ?? 0,
                    is_active: Boolean(contact.is_active),
                };
                this.contactModalOpen = true;
            },

            openCreateSop() {
                this.sopMode = 'create';
                this.sopAction = @js(route('emergency.sops.store'));
                this.sopForm = {
                    step_number: @js($nextStepNumber),
                    title: '',
                    description: '',
                    is_active: true,
                };
                this.sopModalOpen = true;
            },

            openEditSop(sop, actionUrl) {
                this.sopMode = 'edit';
                this.sopAction = actionUrl;
                this.sopForm = {
                    step_number: sop.step_number ?? 1,
                    title: sop.title || '',
                    description: sop.description || '',
                    is_active: Boolean(sop.is_active),
                };
                this.sopModalOpen = true;
            },

            openDeleteModal(actionUrl, label) {
                this.deleteAction = actionUrl;
                this.deleteLabel = label;
                this.deleteModalOpen = true;
            },

            closeAllModals() {
                this.contactModalOpen = false;
                this.sopModalOpen = false;
                this.deleteModalOpen = false;
            }
        }"
        @keydown.escape.window="closeAllModals()"
    >
        <!-- Copy Toast Notification -->
        <div
            x-show="toastMessage !== ''"
            x-transition
            x-cloak
            class="fixed end-5 bottom-5 z-99999 flex items-center gap-2.5 rounded-xl border border-brand-200 bg-brand-700 py-3 ps-4 pe-3 text-xs font-semibold text-white shadow-theme-lg"
            role="status"
            aria-live="polite"
        >
            <x-svg.check-circle class="size-4 shrink-0" />
            <span x-text="toastMessage"></span>
            <button
                type="button"
                @click="toastMessage = ''"
                aria-label="{{ __('tps.common.close') }}"
                class="ms-1 inline-flex size-6 cursor-pointer items-center justify-center rounded-md text-white/80 transition hover:bg-white/15 hover:text-white"
            >
                <x-svg.x class="size-3.5" />
            </button>
        </div>

        <!-- Page Header -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.emergency.title') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.emergency.subtitle') }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('spills.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-error-600 px-4 py-2.5 text-xs font-semibold text-white shadow-theme-xs transition hover:bg-error-700"
                >
                    <x-svg.alert class="size-4" />
                    <span>{{ __('tps.header.reportSpill') }}</span>
                </a>
            </div>
        </div>

        @if (session('status'))
            <x-ui.alert variant="success" dismissible>
                <x-svg.check-circle class="size-4" />
                <span>{{ session('status') }}</span>
            </x-ui.alert>
        @endif

        <!-- Section 1: Priority 24/7 Emergency Contacts -->
        <div class="rounded-2xl border border-error-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-error-500/30 dark:bg-white/3">
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="relative flex size-3 shrink-0">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-error-400 opacity-75"></span>
                        <span class="relative inline-flex size-3 rounded-full bg-error-600"></span>
                    </span>
                    <div>
                        <h2 class="text-base font-bold text-gray-900 dark:text-white/90">
                            {{ __('tps.emergency.contactsHeading') }}
                        </h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ __('tps.emergency.contactsSubtitle') }}
                        </p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center rounded-full border border-error-200 bg-error-50 px-3 py-1 text-xs font-semibold text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300">
                        {{ __('tps.emergency.standbyBadge') }}
                    </span>
                    <button
                        type="button"
                        @click="openCreateContact()"
                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-700"
                    >
                        <x-svg.plus class="size-3.5" />
                        <span>{{ __('tps.emergency.addContactButton') }}</span>
                    </button>
                </div>
            </div>

            @if ($contacts->isNotEmpty())
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($contacts as $contact)
                        @php
                            $telHref = preg_replace('/[^0-9+]/', '', $contact->phone_number) ?: $contact->phone_number;
                        @endphp
                        <div class="flex flex-col justify-between rounded-2xl border {{ $contact->is_active ? 'border-gray-200 bg-gray-50/70 dark:border-gray-800 dark:bg-white/3' : 'border-dashed border-gray-300 bg-gray-100/60 opacity-75 dark:border-gray-700 dark:bg-white/2' }} p-4 transition hover:border-brand-400 dark:hover:border-brand-600">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex items-center rounded-full border border-error-200 bg-error-50 px-2.5 py-0.5 text-[11px] font-semibold text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300">
                                            {{ $contact->priority_label }}
                                        </span>
                                        @if (! $contact->is_active)
                                            <span class="inline-flex items-center rounded-full border border-gray-300 bg-gray-200 px-2 py-0.5 text-[10px] font-semibold text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                                {{ __('tps.common.inactive') }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <button
                                            type="button"
                                            @click="openEditContact(@js($contact->only(['role_title', 'organization', 'phone_number', 'extension_info', 'priority_label', 'sort_order', 'is_active'])), @js(route('emergency.contacts.update', $contact)))"
                                            class="cursor-pointer rounded-lg p-1.5 text-gray-500 transition hover:bg-white hover:text-brand-700 dark:text-gray-400 dark:hover:bg-white/10"
                                            aria-label="{{ __('tps.common.edit') }} {{ $contact->role_title }}"
                                        >
                                            <x-svg.pencil class="size-3.5" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="openDeleteModal(@js(route('emergency.contacts.destroy', $contact)), @js($contact->role_title))"
                                            class="cursor-pointer rounded-lg p-1.5 text-gray-500 transition hover:bg-error-50 hover:text-error-600 dark:text-gray-400 dark:hover:bg-error-500/15"
                                            aria-label="{{ __('tps.common.delete') }} {{ $contact->role_title }}"
                                        >
                                            <x-svg.trash-bin class="size-3.5" />
                                        </button>
                                    </div>
                                </div>

                                <h3 class="mt-2.5 text-sm font-bold text-gray-900 dark:text-white/90">
                                    {{ $contact->role_title }}
                                </h3>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    {{ $contact->organization }}
                                </p>

                                <div class="mt-3 rounded-xl border border-gray-200 bg-white px-3 py-2.5 dark:border-gray-800 dark:bg-gray-900">
                                    <div class="font-mono text-base font-extrabold text-brand-700 dark:text-brand-400">
                                        {{ $contact->phone_number }}
                                    </div>
                                    @if ($contact->extension_info)
                                        <div class="mt-0.5 text-[11px] text-gray-500 dark:text-gray-400">
                                            {{ $contact->extension_info }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3.5 flex items-center gap-2">
                                <button
                                    type="button"
                                    @click="copyPhone(@js($contact->phone_number), @js($contact->role_title))"
                                    class="inline-flex flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-white/5"
                                >
                                    <x-svg.copy class="size-3.5" />
                                    <span>{{ __('tps.emergency.copyNumber') }}</span>
                                </button>
                                <a
                                    href="tel:{{ $telHref }}"
                                    class="inline-flex flex-1 items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-brand-700"
                                >
                                    <span>{{ __('tps.emergency.callNow') }}</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-dashed border-gray-200 p-8 text-center text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400">
                    {{ __('tps.emergency.emptyContacts') }}
                </div>
            @endif
        </div>

        <!-- Section 2: 6 Steps Spill Response SOP -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-gray-900 dark:text-white/90">
                        {{ __('tps.emergency.sopsHeading') }}
                    </h2>
                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                        {{ __('tps.emergency.sopsSubtitle') }}
                    </p>
                </div>
                <button
                    type="button"
                    @click="openCreateSop()"
                    class="inline-flex cursor-pointer items-center gap-1.5 self-start rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-brand-700"
                >
                    <x-svg.plus class="size-3.5" />
                    <span>{{ __('tps.emergency.addSopButton') }}</span>
                </button>
            </div>

            @if ($sops->isNotEmpty())
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($sops as $sop)
                        <div class="flex flex-col justify-between rounded-2xl border {{ $sop->is_active ? 'border-gray-200 bg-gray-50/70 dark:border-gray-800 dark:bg-white/3' : 'border-dashed border-gray-300 bg-gray-100/60 opacity-75 dark:border-gray-700 dark:bg-white/2' }} p-5">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-extrabold text-white">
                                            {{ $sop->step_number }}
                                        </span>
                                        @if (! $sop->is_active)
                                            <span class="inline-flex items-center rounded-full border border-gray-300 bg-gray-200 px-2 py-0.5 text-[10px] font-semibold text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                                {{ __('tps.common.inactive') }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <button
                                            type="button"
                                            @click="openEditSop(@js($sop->only(['step_number', 'title', 'description', 'is_active'])), @js(route('emergency.sops.update', $sop)))"
                                            class="cursor-pointer rounded-lg p-1.5 text-gray-500 transition hover:bg-white hover:text-brand-700 dark:text-gray-400 dark:hover:bg-white/10"
                                            aria-label="{{ __('tps.common.edit') }} {{ $sop->title }}"
                                        >
                                            <x-svg.pencil class="size-3.5" />
                                        </button>
                                        <button
                                            type="button"
                                            @click="openDeleteModal(@js(route('emergency.sops.destroy', $sop)), @js('Langkah '.$sop->step_number.' — '.$sop->title))"
                                            class="cursor-pointer rounded-lg p-1.5 text-gray-500 transition hover:bg-error-50 hover:text-error-600 dark:text-gray-400 dark:hover:bg-error-500/15"
                                            aria-label="{{ __('tps.common.delete') }} {{ $sop->title }}"
                                        >
                                            <x-svg.trash-bin class="size-3.5" />
                                        </button>
                                    </div>
                                </div>

                                <h3 class="mt-3 text-sm font-bold text-gray-900 dark:text-white/90">
                                    {{ $sop->title }}
                                </h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-gray-600 dark:text-gray-400">
                                    {{ $sop->description }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-dashed border-gray-200 p-8 text-center text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400">
                    {{ __('tps.emergency.emptySops') }}
                </div>
            @endif
        </div>

        <!-- Contact Create / Edit Modal -->
        <div
            x-show="contactModalOpen"
            x-cloak
            class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
        >
            <div @click.outside="contactModalOpen = false" class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white/90"
                        x-text="contactMode === 'edit' ? @js(__('tps.emergency.editContactTitle')) : @js(__('tps.emergency.addContactTitle'))"></h3>
                    <button
                        type="button"
                        @click="contactModalOpen = false"
                        class="rounded-lg p-1 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/5"
                    >
                        <x-svg.x class="size-5" />
                    </button>
                </div>

                <form method="POST" :action="contactAction" class="mt-4 space-y-4">
                    @csrf
                    <template x-if="contactMode === 'edit'">
                        <input type="hidden" name="_method" value="PUT" />
                    </template>
                    <input type="hidden" name="_modal" value="contact" />
                    <input type="hidden" name="_contact_mode" :value="contactMode" />
                    <input type="hidden" name="_contact_action" :value="contactAction" />

                    <div>
                        <label for="contact_role_title" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                            {{ __('tps.emergency.form.roleTitle') }}<span class="text-error-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="contact_role_title"
                            name="role_title"
                            x-model="contactForm.role_title"
                            required
                            maxlength="180"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                        />
                        @if ($reopenContactModal)
                            @error('role_title')
                                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    <div>
                        <label for="contact_organization" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                            {{ __('tps.emergency.form.organization') }}<span class="text-error-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="contact_organization"
                            name="organization"
                            x-model="contactForm.organization"
                            required
                            maxlength="200"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                        />
                        @if ($reopenContactModal)
                            @error('organization')
                                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="contact_phone_number" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                {{ __('tps.emergency.form.phoneNumber') }}<span class="text-error-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="contact_phone_number"
                                name="phone_number"
                                x-model="contactForm.phone_number"
                                required
                                maxlength="50"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                            />
                            @if ($reopenContactModal)
                                @error('phone_number')
                                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>

                        <div>
                            <label for="contact_extension_info" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                {{ __('tps.emergency.form.extensionInfo') }}
                            </label>
                            <input
                                type="text"
                                id="contact_extension_info"
                                name="extension_info"
                                x-model="contactForm.extension_info"
                                maxlength="100"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="contact_priority_label" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                {{ __('tps.emergency.form.priorityLabel') }}<span class="text-error-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="contact_priority_label"
                                name="priority_label"
                                x-model="contactForm.priority_label"
                                required
                                maxlength="60"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                            />
                            @if ($reopenContactModal)
                                @error('priority_label')
                                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>

                        <div>
                            <label for="contact_sort_order" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                {{ __('tps.emergency.form.sortOrder') }}
                            </label>
                            <input
                                type="number"
                                id="contact_sort_order"
                                name="sort_order"
                                x-model="contactForm.sort_order"
                                min="0"
                                max="999"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                            />
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="hidden" name="is_active" value="0" />
                        <input
                            type="checkbox"
                            id="contact_is_active"
                            name="is_active"
                            value="1"
                            x-model="contactForm.is_active"
                            class="size-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500"
                        />
                        <label for="contact_is_active" class="text-xs font-medium text-gray-700 dark:text-gray-300">
                            {{ __('tps.emergency.form.isActive') }}
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 border-t border-gray-100 pt-4 dark:border-gray-800">
                        <button
                            type="button"
                            @click="contactModalOpen = false"
                            class="inline-flex h-10 cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                        >
                            {{ __('tps.common.cancel') }}
                        </button>
                        <button
                            type="submit"
                            class="inline-flex h-10 cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700"
                        >
                            {{ __('tps.common.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- SOP Create / Edit Modal -->
        <div
            x-show="sopModalOpen"
            x-cloak
            class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
        >
            <div @click.outside="sopModalOpen = false" class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="text-base font-semibold text-gray-900 dark:text-white/90"
                        x-text="sopMode === 'edit' ? @js(__('tps.emergency.editSopTitle')) : @js(__('tps.emergency.addSopTitle'))"></h3>
                    <button
                        type="button"
                        @click="sopModalOpen = false"
                        class="rounded-lg p-1 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-white/5"
                    >
                        <x-svg.x class="size-5" />
                    </button>
                </div>

                <form method="POST" :action="sopAction" class="mt-4 space-y-4">
                    @csrf
                    <template x-if="sopMode === 'edit'">
                        <input type="hidden" name="_method" value="PUT" />
                    </template>
                    <input type="hidden" name="_modal" value="sop" />
                    <input type="hidden" name="_sop_mode" :value="sopMode" />
                    <input type="hidden" name="_sop_action" :value="sopAction" />

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                        <div class="sm:col-span-1">
                            <label for="sop_step_number" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                {{ __('tps.emergency.form.stepNumber') }}<span class="text-error-500">*</span>
                            </label>
                            <input
                                type="number"
                                id="sop_step_number"
                                name="step_number"
                                x-model="sopForm.step_number"
                                required
                                min="1"
                                max="99"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-3 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                            />
                            @if ($reopenSopModal)
                                @error('step_number')
                                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>

                        <div class="sm:col-span-3">
                            <label for="sop_title" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                                {{ __('tps.emergency.form.sopTitle') }}<span class="text-error-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="sop_title"
                                name="title"
                                x-model="sopForm.title"
                                required
                                maxlength="180"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                            />
                            @if ($reopenSopModal)
                                @error('title')
                                    <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                                @enderror
                            @endif
                        </div>
                    </div>

                    <div>
                        <label for="sop_description" class="mb-1.5 block text-xs font-semibold text-gray-700 dark:text-gray-300">
                            {{ __('tps.emergency.form.sopDescription') }}<span class="text-error-500">*</span>
                        </label>
                        <textarea
                            id="sop_description"
                            name="description"
                            rows="4"
                            x-model="sopForm.description"
                            required
                            maxlength="3000"
                            class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-white/90"
                        ></textarea>
                        @if ($reopenSopModal)
                            @error('description')
                                <p class="mt-1 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                            @enderror
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="hidden" name="is_active" value="0" />
                        <input
                            type="checkbox"
                            id="sop_is_active"
                            name="is_active"
                            value="1"
                            x-model="sopForm.is_active"
                            class="size-4 rounded border-gray-300 text-brand-600 focus:ring-brand-500"
                        />
                        <label for="sop_is_active" class="text-xs font-medium text-gray-700 dark:text-gray-300">
                            {{ __('tps.emergency.form.sopIsActive') }}
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 border-t border-gray-100 pt-4 dark:border-gray-800">
                        <button
                            type="button"
                            @click="sopModalOpen = false"
                            class="inline-flex h-10 cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                        >
                            {{ __('tps.common.cancel') }}
                        </button>
                        <button
                            type="submit"
                            class="inline-flex h-10 cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-4 text-sm font-semibold text-white hover:bg-brand-700"
                        >
                            {{ __('tps.common.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Shared Delete Confirmation Modal -->
        <div
            x-show="deleteModalOpen"
            x-cloak
            class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
        >
            <div @click.outside="deleteModalOpen = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white/90">
                    {{ __('tps.emergency.confirmDeleteTitle') }}
                </h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    <strong x-text="deleteLabel"></strong> {{ __('tps.emergency.confirmDeleteMessage') }}
                </p>
                <div class="mt-5 flex items-center justify-end gap-2.5">
                    <button
                        type="button"
                        @click="deleteModalOpen = false"
                        class="inline-flex h-10 cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                    >
                        {{ __('tps.common.cancel') }}
                    </button>
                    <form method="POST" :action="deleteAction">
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
