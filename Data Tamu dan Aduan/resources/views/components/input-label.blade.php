@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-xs font-semibold text-gray-700 dark:text-gray-300 uppercase tracking-wider']) }}>
    {{ $value ?? $slot }}
</label>
