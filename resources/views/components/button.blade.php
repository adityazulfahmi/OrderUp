@props(['variant' => 'primary', 'type' => 'submit', 'href' => null, 'size' => 'md'])

@php
    $base = 'group relative inline-flex items-center justify-center gap-2 overflow-hidden font-sans font-semibold tracking-wide transition-all duration-300 ease-out disabled:cursor-not-allowed disabled:opacity-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-offset-cream';

    $sizes = [
        'sm' => 'h-9 px-4 text-xs rounded-md',
        'md' => 'h-12 px-6 text-sm rounded-md',
        'lg' => 'h-14 px-8 text-base rounded-lg',
    ];

    $variants = [
        'primary' => 'bg-ink text-cream hover:bg-rust focus-visible:ring-rust shadow-[0_4px_20px_-6px_rgba(26,20,16,0.4)] hover:shadow-[0_8px_28px_-8px_rgba(139,45,19,0.55)] hover:-translate-y-0.5',
        'ember'   => 'bg-terracotta text-cream hover:bg-rust focus-visible:ring-terracotta shadow-[0_6px_24px_-8px_rgba(212,91,52,0.6)] hover:-translate-y-0.5',
        'ghost'   => 'bg-transparent text-ink border border-sand hover:bg-cream-deep hover:border-terracotta',
        'link'    => 'bg-transparent text-rust underline decoration-dotted underline-offset-4 hover:text-ink',
    ];

    $classes = $base . ' ' . $sizes[$size] . ' ' . $variants[$variant];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
