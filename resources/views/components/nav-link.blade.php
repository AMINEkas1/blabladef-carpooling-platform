@props(['active'])

@php
$classes = ($active ?? false)
            ? 'fr-nav__link'
            : 'fr-nav__link';
@endphp

<a {{ $attributes->merge(['class' => $classes, 'aria-current' => ($active ?? false) ? 'page' : null]) }}>
    {{ $slot }}
</a>
