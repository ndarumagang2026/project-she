@props([
    'column',
    'label',
    'sort' => '',
    'direction' => 'asc',
    'align' => 'start',
])

@php
    $isActive = $sort === $column;
    $nextDirection = $isActive && $direction === 'asc' ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery([
        'sort' => $column,
        'direction' => $nextDirection,
        'page' => null,
    ]);
@endphp

<a
    href="{{ $url }}"
    class="group inline-flex items-center gap-1.5 {{ $align === 'end' ? 'justify-end' : 'justify-start' }} transition-colors hover:text-gray-800 dark:hover:text-white/90 {{ $isActive ? 'text-brand-600 dark:text-brand-400' : '' }}"
>
    <span>{{ $label }}</span>
    <span class="inline-flex flex-col leading-none" aria-hidden="true">
        <svg class="size-2.5 {{ $isActive && $direction === 'asc' ? 'text-brand-600 dark:text-brand-400' : 'text-gray-300 group-hover:text-gray-500 dark:text-gray-600' }}" viewBox="0 0 10 6" fill="currentColor">
            <path d="M5 0.5L9.5 5.5H0.5L5 0.5Z" />
        </svg>
        <svg class="-mt-0.5 size-2.5 {{ $isActive && $direction === 'desc' ? 'text-brand-600 dark:text-brand-400' : 'text-gray-300 group-hover:text-gray-500 dark:text-gray-600' }}" viewBox="0 0 10 6" fill="currentColor">
            <path d="M5 5.5L0.5 0.5H9.5L5 5.5Z" />
        </svg>
    </span>
</a>
