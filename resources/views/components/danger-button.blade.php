<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-delete' ]) }}>
    {{ $slot }}
</button>
