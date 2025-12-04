@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex w-full items-center gap-3 rounded-[1.75rem] px-4 py-4 border border-white/30 bg-white text-[#0E329B] font-semibold shadow-[0_18px_45px_rgba(14,50,155,0.25)] transition'
            : 'flex w-full items-center gap-3 rounded-[1.75rem] px-4 py-4 border border-white/10 bg-white/5 text-white/80 hover:bg-white/10 hover:text-white transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
