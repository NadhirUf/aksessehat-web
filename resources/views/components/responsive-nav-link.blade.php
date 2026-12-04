@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-3 w-full min-h-12 ps-4 pe-4 py-3 border-l-4 border-[#24553F] text-start text-lg font-semibold text-[#24553F] bg-[#24553F]/5 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none'
            : 'flex items-center gap-3 w-full min-h-12 ps-4 pe-4 py-3 border-l-4 border-transparent text-start text-lg font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-100 hover:border-slate-300 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
