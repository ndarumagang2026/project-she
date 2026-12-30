@use('App\Support\Ui\AlertVariants')
@props(['variant' => 'default', 'dismissible' => false])
<div
    data-slot="alert"
    role="alert"
    @if ($dismissible)
        x-data="{ open: true }"
        x-show="open"
        x-transition.opacity.duration.200ms
    @endif
    {{ $attributes->except('class') }}
    class="{{ AlertVariants::classes($variant, ($dismissible ? 'pe-11 ' : '') . ($attributes->get('class') ?? '')) }}"
>
    {{ $slot }}
    @if ($dismissible)
        <button
            type="button"
            x-on:click="open = false"
            aria-label="{{ __('tps.common.close') }}"
            class="absolute end-2.5 top-2.5 inline-flex size-7 cursor-pointer items-center justify-center rounded-lg text-current opacity-65 transition hover:bg-black/5 hover:opacity-100 focus-visible:ring-2 focus-visible:ring-current/30 focus-visible:outline-none dark:hover:bg-white/10"
        >
            <x-svg.x class="size-4" />
        </button>
    @endif
</div>
