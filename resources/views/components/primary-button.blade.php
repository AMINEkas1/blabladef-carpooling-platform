<button {{ $attributes->merge(['type' => 'submit', 'class' => 'fr-btn']) }}>
    {{ $slot }}
</button>
