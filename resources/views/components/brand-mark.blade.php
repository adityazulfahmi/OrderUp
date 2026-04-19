@props(['size' => 'md', 'variant' => 'ink'])

@php
    $sizes = [
        'sm' => 'h-8 w-8',
        'md' => 'h-12 w-12',
        'lg' => 'h-20 w-20',
        'xl' => 'h-28 w-28',
    ];
    $stroke = $variant === 'cream' ? '#FBF6EE' : '#1A1410';
    $fill = $variant === 'cream' ? '#FBF6EE' : '#B23A1B';
@endphp

<div {{ $attributes->merge(['class' => 'relative inline-flex items-center justify-center ' . $sizes[$size]]) }}>
    <svg viewBox="0 0 80 80" class="h-full w-full" aria-hidden="true">
        <circle cx="40" cy="40" r="38" fill="none" stroke="{{ $stroke }}" stroke-width="1.2" stroke-dasharray="2 3" opacity="0.4"/>
        <circle cx="40" cy="40" r="30" fill="none" stroke="{{ $stroke }}" stroke-width="1.5"/>
        <g stroke="{{ $fill }}" stroke-width="2" stroke-linecap="round" fill="none">
            <path d="M 28 30 L 28 44"/>
            <path d="M 28 30 L 25 26 M 28 30 L 31 26"/>
            <path d="M 40 28 L 40 44"/>
            <circle cx="40" cy="30" r="3"/>
            <path d="M 52 30 L 52 44"/>
            <path d="M 52 30 C 50 30 50 34 52 34 C 54 34 54 30 52 30"/>
        </g>
        <text x="40" y="58" text-anchor="middle" font-family="Fraunces, serif" font-size="9" font-weight="600" fill="{{ $stroke }}" letter-spacing="1">ORDER UP</text>
    </svg>
</div>
