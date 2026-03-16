@props(['size' => 'sm'])

@php
$classes = match($size) {
    'xs' => 'text-xs px-2 py-1',
    'sm' => 'text-sm px-3 py-1',
    'md' => 'text-md px-4 py-2',
    default => 'text-sm px-3 py-1'
};
@endphp

<a {{ $attributes->merge(['class' => 'bg-white/10 hover:bg-white/25 rounded-xl font-bold transition-colors duration-300 inline-block ' . $classes]) }}>
    {{ $slot }}
</a>