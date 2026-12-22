<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-slate-700 rounded-lg font-semibold text-lg text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 disabled:opacity-50 transition-colors duration-150']) }}>
    {{ $slot }}
</button>
