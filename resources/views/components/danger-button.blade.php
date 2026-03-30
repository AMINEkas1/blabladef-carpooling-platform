<button {{ $attributes->merge(['type' => 'submit', 'class' => 'fr-btn fr-btn--secondary']) }}>
    {{ $slot }}
</button>
