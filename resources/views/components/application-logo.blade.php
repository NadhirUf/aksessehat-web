@props(['variant' => 'full'])

@php
    $src = $variant === 'nav'
        ? asset('images/logo-aksessehat-nav.svg')
        : asset('images/logo-aksessehat.svg');
@endphp

<img src="{{ $src }}" alt="AksesSehat" {{ $attributes }}>
