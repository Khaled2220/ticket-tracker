@props(['active'])

@php
    $classes = ($active ?? false)
        ? 'nav-link active fw-semibold border-bottom border-2 border-dark'
        : 'nav-link text-secondary border-bottom border-2 border-transparent';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
