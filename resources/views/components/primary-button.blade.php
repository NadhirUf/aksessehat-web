<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center min-h-12 px-5 py-2.5 bg-[#24553F] border-2 border-[#24553F] rounded-xl font-semibold text-base text-white hover:bg-[#1B4130] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none']) }}>
    {{ $slot }}
</button>
