@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-bold text-xs uppercase tracking-widest text-gray-500 mb-2']) }}>
    {{ $value ?? $slot }}
</label>