@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-base sm:text-lg text-slate-900']) }}>
    {{ $value ?? $slot }}
</label>
