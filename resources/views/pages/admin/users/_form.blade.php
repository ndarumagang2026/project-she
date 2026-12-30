@php
    $managedUser ??= null;
    $roles ??= [];
    $submitLabel ??= 'tps.common.save';
    $isEdit = $managedUser !== null;
    $isSelf = $isEdit && auth()->id() === $managedUser->id;
    $selectedRole = old('role', $managedUser?->role ?? \App\Models\User::ROLE_GUDANG);
    $isActiveChecked = (bool) old('is_active', $managedUser?->is_active ?? true);
@endphp

<div class="space-y-5">
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <!-- Name -->
        <div>
            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.users.form.name') }}<span class="text-error-500">*</span>
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $managedUser?->name) }}"
                required
                maxlength="150"
                placeholder="{{ __('tps.users.form.namePlaceholder') }}"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
            />
            @error('name')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.users.form.email') }}<span class="text-error-500">*</span>
            </label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $managedUser?->email) }}"
                required
                maxlength="150"
                placeholder="{{ __('tps.users.form.emailPlaceholder') }}"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
            />
            @error('email')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <!-- Employee ID -->
        <div>
            <label for="employee_id" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.users.form.employeeId') }}
                <span class="text-xs font-normal text-gray-400">({{ __('tps.common.optional') }})</span>
            </label>
            <input
                type="text"
                id="employee_id"
                name="employee_id"
                value="{{ old('employee_id', $managedUser?->employee_id) }}"
                maxlength="50"
                placeholder="{{ __('tps.users.form.employeeIdPlaceholder') }}"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
            />
            @error('employee_id')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Department -->
        <div>
            <label for="department" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.users.form.department') }}<span class="text-error-500">*</span>
            </label>
            <input
                type="text"
                id="department"
                name="department"
                value="{{ old('department', $managedUser?->department ?? 'SHE-HRGA') }}"
                required
                maxlength="100"
                placeholder="{{ __('tps.users.form.departmentPlaceholder') }}"
                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30"
            />
            @error('department')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <!-- Role -->
        <div>
            <label for="role" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                {{ __('tps.users.form.role') }}<span class="text-error-500">*</span>
            </label>
            @if ($isSelf)
                <input type="hidden" name="role" value="{{ $managedUser->role }}" />
                <select
                    id="role"
                    disabled
                    class="h-11 w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-500 dark:border-gray-800 dark:bg-gray-800/50 dark:text-gray-400"
                >
                    @foreach ($roles as $roleValue => $roleLabel)
                        <option value="{{ $roleValue }}" @selected($selectedRole === $roleValue)>
                            {{ $roleLabel }}
                        </option>
                    @endforeach
                </select>
            @else
                <select
                    id="role"
                    name="role"
                    required
                    class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                >
                    @foreach ($roles as $roleValue => $roleLabel)
                        <option value="{{ $roleValue }}" @selected($selectedRole === $roleValue)>
                            {{ $roleLabel }}
                        </option>
                    @endforeach
                </select>
            @endif
            @error('role')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>

        <!-- Active Status -->
        <div class="flex flex-col justify-end">
            @if ($isSelf)
                <input type="hidden" name="is_active" value="1" />
                <div class="rounded-lg border border-warning-200 bg-warning-50 px-4 py-3 text-xs text-warning-700 dark:border-warning-500/30 dark:bg-warning-500/15 dark:text-warning-300">
                    {{ __('tps.users.form.selfStatusLocked') }}
                </div>
            @else
                <div x-data="{ active: {{ $isActiveChecked ? 'true' : 'false' }} }" class="flex h-11 items-center rounded-lg border border-gray-200 px-4 dark:border-gray-800">
                    <input type="hidden" name="is_active" value="0" />
                    <label for="is_active" class="flex cursor-pointer items-center text-sm font-medium text-gray-700 select-none dark:text-gray-300">
                        <span class="relative">
                            <input
                                type="checkbox"
                                id="is_active"
                                name="is_active"
                                value="1"
                                x-model="active"
                                class="sr-only"
                            />
                            <span
                                :class="active ? 'border-brand-600 bg-brand-600' : 'border-gray-300 bg-transparent dark:border-gray-700'"
                                class="me-3 flex size-5 items-center justify-center rounded-md border-[1.25px] transition-colors"
                            >
                                <svg x-show="active" x-cloak width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.6666 3.5L5.24992 9.91667L2.33325 7" stroke="white" stroke-width="1.94437" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                        </span>
                        <span>{{ __('tps.users.form.isActive') }}</span>
                    </label>
                </div>
            @endif
            @error('is_active')
                <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Password Fields -->
    <div class="border-t border-gray-200 pt-5 dark:border-gray-800">
        @if ($isEdit)
            <p class="mb-4 text-xs text-gray-500 dark:text-gray-400">
                {{ __('tps.users.form.passwordOptionalHint') }}
            </p>
        @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.users.form.password') }}@if (! $isEdit)<span class="text-error-500">*</span>@endif
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    @required(! $isEdit)
                    autocomplete="new-password"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
                @error('password')
                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    {{ __('tps.users.form.passwordConfirmation') }}@if (! $isEdit)<span class="text-error-500">*</span>@endif
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    @required(! $isEdit)
                    autocomplete="new-password"
                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                />
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-200 pt-5 dark:border-gray-800">
        <a
            href="{{ route('admin.users.index') }}"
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
