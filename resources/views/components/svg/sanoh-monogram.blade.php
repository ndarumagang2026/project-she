@props([
    'svgClass' => 'size-7',
])

<div {{ $attributes->merge(['class' => 'flex size-10 items-center justify-center rounded-xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-800']) }} title="{{ __('tps.brand.fullTitle') }}">
    <svg class="{{ $svgClass }}" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Monogram PT Sanoh Indonesia">
        <path class="fill-sanoh-navy dark:fill-white" d="M48 8 L61 19 C75 34 82 58 83 92 L64 62 C63 48 60 39 56 35 C52 40 49 50 48 64 L31 92 C32 64 37 42 46 27 L39 21 Z" />
        <polygon class="fill-sanoh-red" points="56,63 36,92 76,92" />
    </svg>
</div>
