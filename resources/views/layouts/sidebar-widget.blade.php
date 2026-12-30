@php
    $emergencyUrl = \Illuminate\Support\Facades\Route::has('emergency.index')
        ? route('emergency.index')
        : url('/emergency');
@endphp

<div class="mb-4">
    <div class="rounded-2xl border border-brand-800 bg-brand-700 p-4 text-start text-white shadow-theme-xs dark:border-brand-700 dark:bg-brand-800">
        <div class="mb-1.5 flex items-center gap-2 text-xs font-semibold text-brand-100">
            <span class="relative flex size-2">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-error-400 opacity-75"></span>
                <span class="relative inline-flex size-2 rounded-full bg-error-500"></span>
            </span>
            <span>{{ __('tps.sidebar.widget.badge') }}</span>
        </div>

        <h3 class="text-sm font-bold leading-snug text-white">
            {{ __('tps.sidebar.widget.title') }}
        </h3>

        <p class="mt-1 text-xs text-brand-100">
            {{ __('tps.sidebar.widget.contact') }}
        </p>

        <a href="{{ $emergencyUrl }}"
            class="mt-3 flex w-full items-center justify-center gap-1.5 rounded-lg bg-brand-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-brand-500 dark:bg-brand-700 dark:hover:bg-brand-600">
            <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
            </svg>
            <span>{{ __('tps.sidebar.widget.action') }}</span>
        </a>
    </div>
</div>
