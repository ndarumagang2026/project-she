@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="tps.users.title" :show-title="false" />

    <div
        class="space-y-6"
        x-data="{
            deleteModalOpen: false,
            deleteAction: '',
            deleteUserName: '',
            openDeleteModal(action, name) {
                this.deleteAction = action;
                this.deleteUserName = name;
                this.deleteModalOpen = true;
            },
            closeDeleteModal() {
                this.deleteModalOpen = false;
                this.deleteAction = '';
                this.deleteUserName = '';
            }
        }"
        @keydown.escape.window="closeDeleteModal()"
    >
        <!-- Header & Primary Action -->
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-title-sm font-semibold text-gray-800 dark:text-white/90">
                    {{ __('tps.users.title') }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    {{ __('tps.users.subtitle') }}
                </p>
            </div>
            <div>
                <a
                    href="{{ route('admin.users.create') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700 focus-visible:ring-3 focus-visible:ring-brand-500/25 focus-visible:outline-none"
                >
                    <x-svg.plus class="size-4" />
                    <span>{{ __('tps.users.addButton') }}</span>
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

        <!-- KPI Summary Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.users.summaryTotal') }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white/90">{{ $summary['total'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.users.summaryActive') }}</p>
                <p class="mt-2 text-2xl font-bold text-brand-700 dark:text-brand-400">{{ $summary['active'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.users.summarySuperAdmin') }}</p>
                <p class="mt-2 text-2xl font-bold text-error-600 dark:text-error-400">{{ $summary['super_admin'] }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">{{ __('tps.users.summaryOperational') }}</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white/90">{{ $summary['operational'] }}</p>
            </div>
        </div>

        <!-- DataTable Card -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-white/3">
            <!-- Filter Bar -->
            <form method="GET" action="{{ route('admin.users.index') }}" class="space-y-3 border-b border-gray-200 p-5 dark:border-gray-800">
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

                    @if ($filters['search'] !== '' || $filters['role'] !== '' || $filters['status'] !== '' || $filters['sort'] !== '')
                        <a
                            href="{{ route('admin.users.index') }}"
                            class="inline-flex h-9 items-center justify-center rounded-lg border border-gray-300 bg-white px-3 text-xs font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-white/5"
                        >
                            {{ __('tps.common.reset') }}
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
                    <div class="md:col-span-5">
                        <div class="relative">
                            <span class="pointer-events-none absolute start-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                                <x-svg.search class="size-4" />
                            </span>
                            <input
                                type="search"
                                name="search"
                                value="{{ $filters['search'] }}"
                                placeholder="{{ __('tps.users.searchPlaceholder') }}"
                                class="h-11 w-full rounded-[10px] border border-gray-300 bg-transparent py-2.5 ps-10 pe-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
                            />
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <x-ui.select name="role" :default-value="$filters['role']" :auto-submit="true">
                            <x-ui.select.trigger>
                                <x-ui.select.value placeholder="{{ __('tps.users.allRoles') }}" />
                            </x-ui.select.trigger>
                            <x-ui.select.content>
                                <x-ui.select.item value="">{{ __('tps.users.allRoles') }}</x-ui.select.item>
                                @foreach ($roles as $roleValue => $roleLabel)
                                    <x-ui.select.item value="{{ $roleValue }}">{{ $roleLabel }}</x-ui.select.item>
                                @endforeach
                            </x-ui.select.content>
                        </x-ui.select>
                    </div>

                    <div class="md:col-span-2">
                        <x-ui.select name="status" :default-value="$filters['status']" :auto-submit="true">
                            <x-ui.select.trigger>
                                <x-ui.select.value placeholder="{{ __('tps.users.allStatuses') }}" />
                            </x-ui.select.trigger>
                            <x-ui.select.content>
                                <x-ui.select.item value="">{{ __('tps.users.allStatuses') }}</x-ui.select.item>
                                <x-ui.select.item value="active">{{ __('tps.common.active') }}</x-ui.select.item>
                                <x-ui.select.item value="inactive">{{ __('tps.common.inactive') }}</x-ui.select.item>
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
                            <th scope="col" class="px-5 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                <x-ui.datatable-sort column="name" :label="__('tps.users.table.user')" :sort="$filters['sort']" :direction="$filters['direction']" />
                            </th>
                            <th scope="col" class="px-5 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                <x-ui.datatable-sort column="employee_id" :label="__('tps.users.table.employeeDept')" :sort="$filters['sort']" :direction="$filters['direction']" />
                            </th>
                            <th scope="col" class="px-5 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                <x-ui.datatable-sort column="role" :label="__('tps.users.table.role')" :sort="$filters['sort']" :direction="$filters['direction']" />
                            </th>
                            <th scope="col" class="px-5 py-3.5 text-start text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                <x-ui.datatable-sort column="is_active" :label="__('tps.users.table.status')" :sort="$filters['sort']" :direction="$filters['direction']" />
                            </th>
                            <th scope="col" class="px-5 py-3.5 text-end text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                {{ __('tps.users.table.actions') }}
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white dark:divide-gray-800 dark:bg-transparent">
                        @forelse ($users as $managedUser)
                            @php
                                $isSelf = auth()->id() === $managedUser->id;
                                $userInitials = strtoupper(
                                    collect(explode(' ', trim($managedUser->name)))
                                        ->filter()
                                        ->map(fn (string $part): string => mb_substr($part, 0, 1))
                                        ->take(2)
                                        ->implode('')
                                ) ?: 'US';

                                $roleBadgeClasses = match ($managedUser->role) {
                                    \App\Models\User::ROLE_SUPER_ADMIN => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
                                    \App\Models\User::ROLE_SHE => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
                                    default => 'border-gray-200 bg-gray-100 text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                };
                            @endphp

                            <tr class="transition-colors hover:bg-gray-50/70 dark:hover:bg-white/2">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-sanoh-navy text-xs font-bold text-white dark:bg-brand-600">
                                            {{ $userInitials }}
                                        </span>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span class="text-sm font-semibold text-gray-800 dark:text-white/90">
                                                    {{ $managedUser->name }}
                                                </span>
                                                @if ($isSelf)
                                                    <span class="inline-flex items-center rounded-full border border-blue-light-200 bg-blue-light-50 px-2 py-0.5 text-[11px] font-semibold text-blue-light-700 dark:border-blue-light-500/30 dark:bg-blue-light-500/15 dark:text-blue-light-300">
                                                        {{ __('tps.users.currentAccountBadge') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $managedUser->email }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-800 dark:text-white/90">
                                        {{ $managedUser->employee_id ?? '-' }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $managedUser->department }}
                                    </div>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $roleBadgeClasses }}">
                                        {{ $managedUser->roleLabel() }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if ($managedUser->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                                            <span class="size-1.5 rounded-full bg-brand-600 dark:bg-brand-400"></span>
                                            {{ __('tps.common.active') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-error-200 bg-error-50 px-2.5 py-0.5 text-xs font-semibold text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300">
                                            <span class="size-1.5 rounded-full bg-error-600 dark:bg-error-400"></span>
                                            {{ __('tps.common.inactive') }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-end whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.users.edit', $managedUser) }}"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200 dark:hover:bg-white/5"
                                        >
                                            <x-svg.pencil class="size-3.5" />
                                            <span>{{ __('tps.common.edit') }}</span>
                                        </a>

                                        @if (! $isSelf)
                                            <form method="POST" action="{{ route('admin.users.toggle-status', $managedUser) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="inline-flex cursor-pointer items-center rounded-lg border px-3 py-1.5 text-xs font-semibold transition {{ $managedUser->is_active ? 'border-warning-200 bg-warning-50 text-warning-700 hover:bg-warning-100 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300' : 'border-brand-200 bg-brand-50 text-brand-700 hover:bg-brand-100 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300' }}"
                                                >
                                                    {{ $managedUser->is_active ? __('tps.users.deactivateAction') : __('tps.users.activateAction') }}
                                                </button>
                                            </form>

                                            <button
                                                type="button"
                                                @click="openDeleteModal(@js(route('admin.users.destroy', $managedUser)), @js($managedUser->name))"
                                                class="inline-flex cursor-pointer items-center rounded-lg border border-error-200 bg-error-50 px-2.5 py-1.5 text-xs font-semibold text-error-700 transition hover:bg-error-100 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300"
                                                aria-label="{{ __('tps.common.delete') }} {{ $managedUser->name }}"
                                            >
                                                <x-svg.trash-bin class="size-3.5" />
                                            </button>
                                        @else
                                            <span class="inline-flex items-center rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1.5 text-xs font-medium text-gray-400 dark:border-gray-800 dark:bg-white/3 dark:text-gray-500">
                                                {{ __('tps.users.selfProtectedHint') }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center">
                                    <p class="text-sm font-semibold text-gray-800 dark:text-white/90">
                                        {{ __('tps.users.emptyTitle') }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                        {{ __('tps.users.emptyDescription') }}
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->total() > 0)
                <div class="border-t border-gray-200 px-5 py-4 dark:border-gray-800">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

        <!-- Delete Confirmation Modal -->
        <div
            x-show="deleteModalOpen"
            x-cloak
            class="fixed inset-0 z-99999 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
        >
            <div @click.outside="closeDeleteModal()" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xl dark:border-gray-800 dark:bg-gray-900">
                <h3 class="text-base font-semibold text-gray-900 dark:text-white/90">
                    {{ __('tps.users.confirmDeleteTitle') }}
                </h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                    <span x-text="deleteUserName" class="font-semibold text-gray-900 dark:text-white"></span>
                    {{ __('tps.users.confirmDeleteMessage') }}
                </p>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <button
                        type="button"
                        @click="closeDeleteModal()"
                        class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                    >
                        {{ __('tps.common.cancel') }}
                    </button>

                    <form method="POST" :action="deleteAction">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-error-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-error-700"
                        >
                            {{ __('tps.common.delete') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
