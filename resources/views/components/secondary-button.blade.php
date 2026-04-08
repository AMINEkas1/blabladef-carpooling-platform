<button {{ $attributes->merge(['type' => 'button', 'class' => 'fr-btn fr-btn--secondary']) }}>
    {{ $slot }}
</button>
