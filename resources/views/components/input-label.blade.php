@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-lg font-medium text-slate-900']) }}>
    {{ $value ?? $slot }}
</label>
