@props(['value'])

<label {{ $attributes->merge(['class' => 'fr-label']) }}>
    {{ $value ?? $slot }}
</label>
