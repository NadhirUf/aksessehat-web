@props(['active'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center min-h-[48px] px-3 border-b-2 border-teal-700 text-base font-semibold text-teal-900 bg-teal-50/70 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 transition-colors duration-150'
    : 'inline-flex items-center min-h-[48px] px-3 border-b-2 border-transparent text-base font-medium text-slate-700 hover:text-slate-900 hover:border-slate-400 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 transition-colors duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
