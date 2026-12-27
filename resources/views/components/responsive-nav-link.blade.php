@props(['active'])

@php
    $classes = ($active ?? false)
        ? 'nav-link active fw-semibold bg-light border-start border-4 border-dark'
        : 'nav-link text-secondary border-start border-4 border-transparent';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
