{{-- Select root — behaviour in resources/js/ui/select.js. Compose with trigger / value / content / item. Dispatches `change` with { value }. --}}
@props(['defaultValue' => null, 'multiple' => false, 'name' => null, 'autoSubmit' => false])
<div data-slot="select" data-ui-root x-data="uiSelect({{ \Illuminate\Support\Js::from(['value' => $defaultValue, 'multiple' => (bool) $multiple, 'autoSubmit' => (bool) $autoSubmit]) }})" {{ $attributes->merge(['class' => 'contents']) }}>
    @if ($name && ! $multiple)
        <input type="hidden" name="{{ $name }}" x-bind:value="value ?? ''" />
    @endif
    {{ $slot }}
</div>
