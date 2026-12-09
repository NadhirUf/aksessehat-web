<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-teal-700 border border-transparent rounded-lg font-semibold text-lg text-white hover:bg-teal-800 active:bg-teal-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150']) }}>
    {{ $slot }}
</button>
