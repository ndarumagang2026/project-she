@extends('layouts.app')

@section('content')
    @php
        $initials = strtoupper(
            collect(explode(' ', trim($user->name)))
                ->filter()
                ->map(fn (string $part): string => mb_substr($part, 0, 1))
                ->take(2)
                ->implode('')
        ) ?: 'SH';

        $roleBadgeClasses = match ($user->role) {
            \App\Models\User::ROLE_SUPER_ADMIN => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
            \App\Models\User::ROLE_SHE => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
            default => 'border-gray-200 bg-gray-100 text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300',
        };
    @endphp

    <x-common.page-breadcrumb pageTitle="tps.profile.title" />

    <div class="space-y-6">
        <!-- Account Summary Card -->
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex size-16 shrink-0 items-center justify-center rounded-full bg-sanoh-navy text-lg font-bold text-white dark:bg-brand-600">
                        {{ $initials }}
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90">
                                {{ $user->name }}
                            </h3>
                            <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $roleBadgeClasses }}">
                                {{ $user->roleLabel() }}
                            </span>
                            <span class="inline-flex items-center rounded-full border border-brand-200 bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300">
                                {{ __('tps.common.active') }}
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            {{ $user->email }}
                            @if ($user->employee_id)
                                <span class="mx-1.5 text-gray-300 dark:text-gray-700">&bull;</span>
                                <span>{{ $user->employee_id }}</span>
                            @endif
                            <span class="mx-1.5 text-gray-300 dark:text-gray-700">&bull;</span>
                            <span>{{ $user->department }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Profile Information Form -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
                <div class="mb-5">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                        {{ __('tps.profile.infoHeading') }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        {{ __('tps.profile.infoSubtitle') }}
                    </p>
                </div>

                @if (session('status'))
                    <div class="mb-5 rounded-xl border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="profile_name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('tps.profile.nameLabel') }}<span class="text-error-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="profile_name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            maxlength="150"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500"
                        />
                        @error('name')
                            <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('tps.profile.emailLabel') }}
                            </label>
                            <input
                                type="email"
                                value="{{ $user->email }}"
                                disabled
                                class="h-11 w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-500 dark:border-gray-800 dark:bg-gray-800/50 dark:text-gray-400"
                            />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('tps.profile.employeeIdLabel') }}
                            </label>
                            <input
                                type="text"
                                value="{{ $user->employee_id ?? '-' }}"
                                disabled
                                class="h-11 w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-500 dark:border-gray-800 dark:bg-gray-800/50 dark:text-gray-400"
                            />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('tps.profile.departmentLabel') }}
                            </label>
                            <input
                                type="text"
                                value="{{ $user->department }}"
                                disabled
                                class="h-11 w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-500 dark:border-gray-800 dark:bg-gray-800/50 dark:text-gray-400"
                            />
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('tps.profile.roleLabel') }}
                            </label>
                            <input
                                type="text"
                                value="{{ $user->roleLabel() }}"
                                disabled
                                class="h-11 w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-500 dark:border-gray-800 dark:bg-gray-800/50 dark:text-gray-400"
                            />
                        </div>
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700 focus-visible:ring-3 focus-visible:ring-brand-500/25 focus-visible:outline-none"
                        >
                            {{ __('tps.profile.updateProfileButton') }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Update Password Form -->
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs md:p-6 dark:border-gray-800 dark:bg-white/3">
                <div class="mb-5">
                    <h3 class="text-base font-semibold text-gray-800 dark:text-white/90">
                        {{ __('tps.profile.passwordHeading') }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        {{ __('tps.profile.passwordSubtitle') }}
                    </p>
                </div>

                @if (session('password_status'))
                    <div class="mb-5 rounded-xl border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300" role="status">
                        {{ session('password_status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('tps.profile.currentPassword') }}<span class="text-error-500">*</span>
                        </label>
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            required
                            autocomplete="current-password"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500"
                        />
                        @error('current_password')
                            <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('tps.profile.newPassword') }}<span class="text-error-500">*</span>
                        </label>
                        <input
                            type="password"
                            id="new_password"
                            name="password"
                            required
                            autocomplete="new-password"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500"
                        />
                        @error('password')
                            <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('tps.profile.confirmPassword') }}<span class="text-error-500">*</span>
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:focus:border-brand-500"
                        />
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="inline-flex cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700 focus-visible:ring-3 focus-visible:ring-brand-500/25 focus-visible:outline-none"
                        >
                            {{ __('tps.profile.updatePasswordButton') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
