@props([
    'pageTitle' => 'Page',
    'showTitle' => true,
    'parents' => [],
])

<div class="{{ $showTitle ? 'mb-6 flex flex-wrap items-center justify-between gap-3' : 'mb-3 flex flex-wrap items-center justify-between gap-2' }}">
    @if ($showTitle)
        <h2 class="text-xl font-semibold text-gray-800 dark:text-white/90">
            {{ __($pageTitle) }}
        </h2>
    @endif
    <nav aria-label="Breadcrumb">
        <ol class="flex flex-wrap items-center gap-1.5 text-sm">
            <li>
                <a
                    class="inline-flex items-center gap-1.5 text-gray-500 transition hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-400"
                    href="{{ url('/') }}"
                >
                    {{ __('tps.breadcrumb.home') }}
                    <svg
                        class="stroke-current rtl:rotate-180"
                        width="16"
                        height="16"
                        viewBox="0 0 17 16"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M6.0765 12.667L10.2432 8.50033L6.0765 4.33366"
                            stroke=""
                            stroke-width="1.2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </a>
            </li>
            @foreach ($parents as $parent)
                <li>
                    <a
                        class="inline-flex items-center gap-1.5 text-gray-500 transition hover:text-brand-600 dark:text-gray-400 dark:hover:text-brand-400"
                        href="{{ $parent['url'] }}"
                    >
                        {{ __($parent['label']) }}
                        <svg
                            class="stroke-current rtl:rotate-180"
                            width="16"
                            height="16"
                            viewBox="0 0 17 16"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M6.0765 12.667L10.2432 8.50033L6.0765 4.33366"
                                stroke=""
                                stroke-width="1.2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </a>
                </li>
            @endforeach
            <li class="font-medium text-gray-800 dark:text-white/90" aria-current="page">
                {{ __($pageTitle) }}
            </li>
        </ol>
    </nav>
</div>
