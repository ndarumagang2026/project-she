@props([
    'code',
    'size' => 'md',
    'showLabel' => true,
])

@php
    $normalizedCode = strtoupper((string) $code);
    $label = \App\Models\MsdsDocument::GHS_PICTOGRAMS[$normalizedCode] ?? $normalizedCode;
    $sizeClasses = match ($size) {
        'sm' => 'size-10',
        'lg' => 'size-20',
        default => 'size-16',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex flex-col items-center text-center']) }}>
    <svg class="{{ $sizeClasses }} shrink-0" viewBox="0 0 100 100" role="img" aria-label="{{ $label }} ({{ $normalizedCode }})">
        <polygon points="50,4 96,50 50,96 4,50" fill="white" stroke="#dc2626" stroke-width="6" />

        @switch($normalizedCode)
            @case('GHS01')
                {{-- Exploding Bomb --}}
                <circle cx="42" cy="58" r="10" fill="#111827" />
                <path d="M48 48 L57 38 M52 52 L66 47 M46 44 L48 30 M56 58 L70 60 M52 64 L62 72" stroke="#111827" stroke-width="3.2" stroke-linecap="round" />
                <polygon points="60,34 65,30 63,37" fill="#111827" />
                @break

            @case('GHS02')
                {{-- Flame --}}
                <path d="M50 24 C57 34 66 42 64 56 C63 65 57 71 50 71 C41 71 36 64 37 54 C38 47 42 42 44 37 C45 43 48 45 50 40 C51 35 49 29 50 24 Z" fill="#111827" />
                <line x1="33" y1="74" x2="67" y2="74" stroke="#111827" stroke-width="3.5" stroke-linecap="round" />
                @break

            @case('GHS03')
                {{-- Flame Over Circle --}}
                <circle cx="50" cy="60" r="10" fill="none" stroke="#111827" stroke-width="4" />
                <path d="M50 25 C56 33 61 39 59 47 C58 51 54 53 50 53 C45 53 42 49 43 43 C44 38 48 33 50 25 Z" fill="#111827" />
                <line x1="34" y1="74" x2="66" y2="74" stroke="#111827" stroke-width="3.5" stroke-linecap="round" />
                @break

            @case('GHS04')
                {{-- Gas Cylinder --}}
                <rect x="33" y="44" width="38" height="14" rx="7" fill="#111827" transform="rotate(-35 50 50)" />
                <rect x="64" y="34" width="7" height="6" rx="1" fill="#111827" transform="rotate(-35 67 37)" />
                @break

            @case('GHS05')
                {{-- Corrosion --}}
                <rect x="30" y="34" width="16" height="6" rx="1" fill="#111827" transform="rotate(-25 38 37)" />
                <rect x="54" y="34" width="16" height="6" rx="1" fill="#111827" transform="rotate(25 62 37)" />
                <path d="M31 58 L47 58 L47 64 L31 64 Z" fill="#111827" />
                <path d="M53 62 Q63 56 72 62 L70 67 Q62 63 53 67 Z" fill="#111827" />
                <circle cx="38" cy="49" r="2.2" fill="#111827" />
                <circle cx="62" cy="49" r="2.2" fill="#111827" />
                @break

            @case('GHS06')
                {{-- Skull and Crossbones --}}
                <circle cx="50" cy="42" r="13" fill="#111827" />
                <circle cx="45" cy="40" r="2.5" fill="white" />
                <circle cx="55" cy="40" r="2.5" fill="white" />
                <rect x="45" y="51" width="10" height="5" fill="#111827" />
                <line x1="33" y1="62" x2="67" y2="72" stroke="#111827" stroke-width="4" stroke-linecap="round" />
                <line x1="67" y1="62" x2="33" y2="72" stroke="#111827" stroke-width="4" stroke-linecap="round" />
                @break

            @case('GHS07')
                {{-- Exclamation Mark --}}
                <rect x="45.5" y="28" width="9" height="29" rx="4.5" fill="#111827" />
                <circle cx="50" cy="67" r="5" fill="#111827" />
                @break

            @case('GHS08')
                {{-- Health Hazard --}}
                <circle cx="50" cy="34" r="7" fill="#111827" />
                <path d="M35 72 C35 55 41 44 50 44 C59 44 65 55 65 72 Z" fill="#111827" />
                <polygon points="50,48 53,55 60,55 54,59 56,66 50,62 44,66 46,59 40,55 47,55" fill="white" />
                @break

            @case('GHS09')
                {{-- Environment --}}
                <path d="M38 66 L38 40 M38 48 L30 40 M38 45 L46 37 M38 54 L31 50" stroke="#111827" stroke-width="3" stroke-linecap="round" />
                <ellipse cx="60" cy="62" rx="9" ry="4.5" fill="#111827" />
                <polygon points="68,62 74,58 74,66" fill="#111827" />
                <path d="M29 70 Q50 66 72 70" fill="none" stroke="#111827" stroke-width="2.5" />
                @break

            @default
                <text x="50" y="55" text-anchor="middle" font-size="14" font-weight="bold" fill="#111827">{{ $normalizedCode }}</text>
        @endswitch
    </svg>

    @if ($showLabel)
        <span class="mt-1 text-[11px] font-bold text-gray-800 dark:text-gray-200">
            {{ $label }} ({{ $normalizedCode }})
        </span>
    @endif
</div>
