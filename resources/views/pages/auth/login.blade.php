@extends('layouts.fullscreen-layout')

@section('content')
    <div class="relative z-1 bg-white p-6 sm:p-0 dark:bg-gray-900">
        <div class="relative flex min-h-screen w-full flex-col justify-center sm:p-0 lg:flex-row dark:bg-gray-900">
            <!-- Login Form Panel -->
            <div class="flex w-full flex-1 flex-col lg:w-1/2">
                <div class="mx-auto flex w-full max-w-md flex-1 flex-col justify-center py-10">
                    <div>
                        <div class="mb-7">
                            <x-svg.sanoh-logo svg-class="h-8 w-auto max-w-[168px]" />
                        </div>

                        <div class="mb-6">
                            <h1 class="mb-2 text-title-sm font-semibold text-gray-800 sm:text-title-md dark:text-white/90">
                                {{ __('tps.auth.loginHeading') }}
                            </h1>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                {{ __('tps.auth.loginSubtitle') }}
                            </p>
                        </div>

                        @if ($errors->any())
                            <div class="mb-5 rounded-xl border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        @if (session('status'))
                            <div class="mb-5 rounded-xl border border-success-200 bg-success-50 px-4 py-3 text-sm text-success-700 dark:border-success-500/30 dark:bg-success-500/15 dark:text-success-300" role="status">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                            @csrf

                            <!-- Email -->
                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ __('tps.auth.email') }}<span class="text-error-500">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                    placeholder="{{ __('tps.auth.emailPlaceholder') }}"
                                    class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-500"
                                />
                                @error('email')
                                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ __('tps.auth.password') }}<span class="text-error-500">*</span>
                                </label>
                                <div x-data="{ showPassword: false }" class="relative">
                                    <input
                                        :type="showPassword ? 'text' : 'password'"
                                        id="password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="{{ __('tps.auth.passwordPlaceholder') }}"
                                        class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 ps-4 pe-11 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30 dark:focus:border-brand-500"
                                    />
                                    <button
                                        type="button"
                                        @click="showPassword = !showPassword"
                                        aria-label="{{ __('tps.auth.togglePasswordVisibility') }}"
                                        class="absolute end-3.5 top-1/2 z-30 -translate-y-1/2 cursor-pointer text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
                                    >
                                        <svg x-show="!showPassword" class="size-5 fill-current" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M10.0002 13.8619C7.23361 13.8619 4.86803 12.1372 3.92328 9.70241C4.86804 7.26761 7.23361 5.54297 10.0002 5.54297C12.7667 5.54297 15.1323 7.26762 16.0771 9.70243C15.1323 12.1372 12.7667 13.8619 10.0002 13.8619ZM10.0002 4.04297C6.48191 4.04297 3.49489 6.30917 2.4155 9.4593C2.3615 9.61687 2.3615 9.78794 2.41549 9.94552C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C13.5184 15.3619 16.5055 13.0957 17.5849 9.94555C17.6389 9.78797 17.6389 9.6169 17.5849 9.45932C16.5055 6.30919 13.5184 4.04297 10.0002 4.04297ZM9.99151 7.84413C8.96527 7.84413 8.13333 8.67606 8.13333 9.70231C8.13333 10.7286 8.96527 11.5605 9.99151 11.5605H10.0064C11.0326 11.5605 11.8646 10.7286 11.8646 9.70231C11.8646 8.67606 11.0326 7.84413 10.0064 7.84413H9.99151Z" />
                                        </svg>
                                        <svg x-show="showPassword" x-cloak class="size-5 fill-current" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M4.63803 3.57709C4.34513 3.2842 3.87026 3.2842 3.57737 3.57709C3.28447 3.86999 3.28447 4.34486 3.57737 4.63775L4.85323 5.91362C3.74609 6.84199 2.89363 8.06395 2.4155 9.45936C2.3615 9.61694 2.3615 9.78801 2.41549 9.94558C3.49488 13.0957 6.48191 15.3619 10.0002 15.3619C11.255 15.3619 12.4422 15.0737 13.4994 14.5598L15.3625 16.4229C15.6554 16.7158 16.1302 16.7158 16.4231 16.4229C16.716 16.13 16.716 15.6551 16.4231 15.3622L4.63803 3.57709ZM12.3608 13.4212L10.4475 11.5079C10.3061 11.5423 10.1584 11.5606 10.0064 11.5606H9.99151C8.96527 11.5606 8.13333 10.7286 8.13333 9.70237C8.13333 9.5461 8.15262 9.39434 8.18895 9.24933L5.91885 6.97923C5.03505 7.69015 4.34057 8.62704 3.92328 9.70247C4.86803 12.1373 7.23361 13.8619 10.0002 13.8619C10.8326 13.8619 11.6287 13.7058 12.3608 13.4212ZM16.0771 9.70249C15.7843 10.4569 15.3552 11.1432 14.8199 11.7311L15.8813 12.7925C16.6329 11.9813 17.2187 11.0143 17.5849 9.94561C17.6389 9.78803 17.6389 9.61696 17.5849 9.45938C16.5055 6.30925 13.5184 4.04303 10.0002 4.04303C9.13525 4.04303 8.30244 4.17999 7.52218 4.43338L8.75139 5.66259C9.1556 5.58413 9.57311 5.54303 10.0002 5.54303C12.7667 5.54303 15.1323 7.26768 16.0771 9.70249Z" />
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-1.5 text-xs text-error-600 dark:text-error-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Remember me -->
                            <div class="flex items-center justify-between" x-data="{ remember: {{ old('remember') ? 'true' : 'false' }} }">
                                <label for="remember" class="flex cursor-pointer items-center text-sm font-normal text-gray-700 select-none dark:text-gray-300">
                                    <span class="relative">
                                        <input
                                            type="checkbox"
                                            id="remember"
                                            name="remember"
                                            value="1"
                                            x-model="remember"
                                            class="sr-only"
                                        />
                                        <span
                                            :class="remember ? 'border-brand-600 bg-brand-600' : 'border-gray-300 bg-transparent dark:border-gray-700'"
                                            class="me-3 flex size-5 items-center justify-center rounded-md border-[1.25px] transition-colors"
                                        >
                                            <svg x-show="remember" x-cloak width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M11.6666 3.5L5.24992 9.91667L2.33325 7" stroke="white" stroke-width="1.94437" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                    </span>
                                    <span>{{ __('tps.auth.rememberMe') }}</span>
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <div>
                                <button
                                    type="submit"
                                    class="flex w-full cursor-pointer items-center justify-center rounded-lg bg-brand-600 px-4 py-3 text-sm font-semibold text-white shadow-theme-xs transition hover:bg-brand-700 focus-visible:ring-3 focus-visible:ring-brand-500/25 focus-visible:outline-none"
                                >
                                    {{ __('tps.auth.signInButton') }}
                                </button>
                            </div>
                        </form>

                        <div class="mt-6 rounded-xl border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-white/3">
                            <p class="text-xs leading-relaxed text-gray-600 dark:text-gray-400">
                                {{ __('tps.auth.adminProvisionNote') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Identity Panel (Solid SHE Emerald — No Gradient) -->
            <div class="relative hidden w-full items-center bg-brand-950 lg:grid lg:w-1/2 dark:bg-gray-950">
                <div class="z-1 flex items-center justify-center px-10">
                    <x-common.common-grid-shape />
                    <div class="flex max-w-md flex-col items-center text-center">
                        <div class="mb-6 rounded-2xl bg-white px-6 py-4 shadow-theme-sm dark:border dark:border-gray-800 dark:bg-gray-900">
                            <x-svg.sanoh-logo :show-subtitle="false" svg-class="h-9 w-auto" />
                        </div>
                        <span class="mb-3 inline-flex items-center rounded-full border border-brand-400/30 bg-brand-800 px-3 py-1 text-xs font-semibold text-brand-200">
                            {{ __('tps.brand.department') }} &bull; {{ __('tps.brand.facility') }}
                        </span>
                        <h2 class="mb-3 text-title-sm font-semibold text-white">
                            {{ __('tps.auth.sideHeadline') }}
                        </h2>
                        <p class="text-sm leading-relaxed text-brand-100/80">
                            {{ __('tps.auth.sideDescription') }}
                        </p>
                        <div class="mt-6 rounded-full border border-white/15 bg-brand-900 px-4 py-1.5 text-xs font-medium text-brand-200">
                            {{ __('tps.auth.sideCompliance') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Theme Toggler -->
            <div class="fixed end-6 bottom-6 z-50">
                <button
                    type="button"
                    aria-label="{{ __('tps.header.toggleTheme') }}"
                    class="inline-flex size-12 cursor-pointer items-center justify-center rounded-full bg-brand-600 text-white shadow-theme-md transition-colors hover:bg-brand-700"
                    @click.prevent="$store.theme.toggle()"
                >
                    <x-svg.sun x-show="$store.theme.resolvedTheme === 'dark'" x-cloak class="size-5" />
                    <x-svg.moon x-show="$store.theme.resolvedTheme !== 'dark'" class="size-5" />
                </button>
            </div>
        </div>
    </div>
@endsection
