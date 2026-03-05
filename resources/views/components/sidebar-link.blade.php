@props(['active' => false])

@php
$classes = ($active ?? false)
    ? 'flex items-center rounded-xl border border-white/70 bg-white/95 px-4 py-3 text-sm font-semibold text-gray-900 shadow-sm backdrop-blur-md transition'
    : 'flex items-center rounded-xl border border-white/50 bg-white/60 px-4 py-3 text-sm font-medium text-gray-700 shadow-sm backdrop-blur-md transition hover:bg-white/85 hover:text-gray-900';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
