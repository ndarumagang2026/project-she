@props([
    'showSubtitle' => true,
    'svgClass' => 'h-7 w-auto max-w-[148px]',
])

<div {{ $attributes->merge(['class' => 'flex flex-col']) }}>
    <svg class="{{ $svgClass }}" viewBox="0 0 380 138" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Logo PT Sanoh Indonesia">
        <path class="fill-sanoh-navy dark:fill-white" d="M51 22 C42 22 32 23 26 29 C21 34 22 44 29 53 C38 64 53 77 53 98 C53 119 36 135 12 135 L5 135 L5 113 L11 113 C23 113 31 106 31 96 C31 85 21 76 12 65 C3 54 1 41 6 28 C12 13 27 3 47 3 L51 3 Z" />
        <path class="fill-sanoh-navy dark:fill-white" d="M77 2 L92 14 C108 32 117 62 118 102 L119 135 L114 135 L96 98 L95 76 C94 59 91 49 87 44 C82 50 79 62 78 80 L76 100 L61 135 L56 135 L57 102 C58 70 64 44 74 26 L67 19 Z" />
        <polygon class="fill-sanoh-red" points="87,97 65,135 109,135" />
        <path class="fill-sanoh-navy dark:fill-white" d="M132 135 L132 34 C132 15 146 3 167 3 C188 3 202 15 202 34 L202 135 L179 135 L179 38 C179 29 174 24 167 24 C160 24 155 29 155 38 L155 135 Z" />
        <path class="fill-sanoh-navy dark:fill-white" fill-rule="evenodd" clip-rule="evenodd" d="M279 3 C316 3 345 32 345 69 C345 106 316 135 279 135 C242 135 213 106 213 69 C213 32 242 3 279 3 Z M279 26 C255 26 236 45 236 69 C236 93 255 112 279 112 C303 112 322 93 322 69 C322 45 303 26 279 26 Z" />
        <path class="fill-sanoh-navy dark:fill-white" d="M353 3 L376 3 L376 47 C382 47 390 48 396 52 C405 58 409 68 409 82 L409 135 L386 135 L386 84 C386 74 382 69 376 69 L376 135 L353 135 Z" transform="scale(0.92, 1)" />
    </svg>
    @if ($showSubtitle)
        <div class="mt-1.5 flex items-center gap-1.5 text-[11px] font-semibold tracking-wide text-sanoh-navy dark:text-gray-300">
            <span>{{ __('tps.brand.department') }}</span>
            <span class="text-gray-300 dark:text-gray-600">&bull;</span>
            <span class="text-brand-600 dark:text-brand-400">{{ __('tps.brand.facility') }}</span>
        </div>
    @endif
</div>
