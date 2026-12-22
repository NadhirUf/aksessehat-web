@props(['active'])

@php
$classes = ($active ?? false)
    ? 'flex items-center min-h-[48px] w-full ps-4 pe-4 py-3 border-l-4 border-teal-700 text-start text-lg font-semibold text-teal-900 bg-teal-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 transition-colors duration-150'
    : 'flex items-center min-h-[48px] w-full ps-4 pe-4 py-3 border-l-4 border-transparent text-start text-lg font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-400 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 transition-colors duration-150';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
