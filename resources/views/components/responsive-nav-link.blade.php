@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-2xl px-4 py-3 text-sm font-semibold text-[#14225f] bg-white shadow-lg shadow-[#040c2e]/15 transition'
            : 'block w-full rounded-2xl px-4 py-3 text-sm text-white/80 bg-white/10 border border-white/10 hover:text-white hover:bg-white/20 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
