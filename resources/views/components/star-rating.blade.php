@props(['name', 'value' => null])

<div x-data="{ rating: {{ (int) ($value ?? 0) }} }" class="flex flex-col items-start gap-2">
    <div class="flex items-center gap-1">
        @for ($i = 1; $i <= 5; $i++)
            <button
                type="button"
                @click="rating = {{ $i }}"
                @mouseenter="hover = {{ $i }}"
                @mouseleave="hover = 0"
                x-data="{ hover: 0 }"
                class="p-0.5 text-ink-mute transition hover:scale-110"
                :class="rating >= {{ $i }} ? 'text-ember' : 'text-sand'"
                aria-label="{{ $i }} bintang"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-8 w-8"><path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd"/></svg>
            </button>
        @endfor
    </div>
    <input type="hidden" name="{{ $name }}" :value="rating">
</div>
