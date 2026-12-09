<a {{ $attributes->merge(['class' => 'flex items-center min-h-[48px] w-full px-4 py-3 text-start text-base font-medium leading-5 text-slate-800 hover:bg-slate-100 focus:outline-none focus-visible:bg-slate-100 focus-visible:ring-2 focus-visible:ring-teal-600 transition-colors duration-150']) }}>
    {{ $slot }}
</a>
