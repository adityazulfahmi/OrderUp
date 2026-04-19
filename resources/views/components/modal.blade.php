@props(['name', 'title' => null, 'subtitle' => null, 'size' => 'md'])

@php
    $sizes = [
        'sm' => 'max-w-md',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
    ];
@endphp

<div
    x-data="{ open: false }"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true"
    x-on:close-modal.window="open = false"
    x-on:keydown.escape.window="open = false"
>
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-end justify-center overflow-y-auto px-4 py-10 md:items-center" x-transition.opacity>
        <div x-show="open" class="absolute inset-0 bg-ink/40 backdrop-blur-sm" @click="open = false" x-transition.opacity></div>

        <div
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative w-full {{ $sizes[$size] }} overflow-hidden rounded-xl bg-cream shadow-[0_30px_80px_-20px_rgba(139,45,19,0.35)]"
        >
            @if ($title)
                <header class="flex items-start justify-between gap-4 border-b border-sand px-6 pb-4 pt-6">
                    <div>
                        <h3 class="font-display text-2xl font-medium tracking-tight text-ink">{{ $title }}</h3>
                        @if ($subtitle)
                            <p class="mt-1 text-sm text-ink-mute">{{ $subtitle }}</p>
                        @endif
                    </div>
                    <button type="button" @click="open = false" class="rounded-full p-2 text-ink-mute transition hover:bg-ink/5 hover:text-ink" aria-label="Tutup">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                    </button>
                </header>
            @endif

            <div class="p-6">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
