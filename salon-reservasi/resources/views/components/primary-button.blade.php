<button {{ $attributes->merge(['type' => 'submit', 'class' => 'lux-btn']) }}>
    {{ $slot }}
</button>
