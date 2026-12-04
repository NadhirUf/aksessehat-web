@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'min-h-12 px-4 py-2.5 text-base sm:text-lg text-slate-900 bg-white border-2 border-slate-800 rounded-xl focus:border-[#24553F] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white']) }}>
