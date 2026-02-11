@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'rounded-md shadow-sm', 'style' => 'background-color: var(--background-alt-grey); color: var(--text-default-grey); border: 1px solid var(--border-default-grey);']) !!}>
