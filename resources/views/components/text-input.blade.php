@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-dark/50 border-gray-800 focus:border-primary focus:ring-primary rounded-xl shadow-sm text-gray-200 placeholder-gray-500 transition-all']) }}>