<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-rose-700 border border-transparent rounded-lg font-semibold text-lg text-white hover:bg-rose-800 active:bg-rose-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-rose-500 focus-visible:ring-offset-2 transition-colors duration-150']) }}>
    {{ $slot }}
</button>
