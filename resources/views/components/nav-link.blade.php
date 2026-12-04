@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center gap-2 min-h-12 px-3 border-b-2 border-[#24553F] text-base font-semibold leading-5 text-slate-900 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none'
            : 'inline-flex items-center gap-2 min-h-12 px-3 border-b-2 border-transparent text-base font-medium leading-5 text-slate-700 hover:text-slate-900 hover:border-slate-300 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
