@props(['label' => null, 'name' => null, 'hint' => null])

<div class="space-y-2">
    @if ($label)
        <label @if($name) for="{{ $name }}" @endif class="flex items-baseline justify-between text-xs font-semibold uppercase tracking-[0.2em] text-ink-soft">
            <span>{{ $label }}</span>
            @if ($hint)
                <span class="text-[10px] font-normal normal-case tracking-normal text-ink-mute">{{ $hint }}</span>
            @endif
        </label>
    @endif
    {{ $slot }}
    @if ($name && $errors->has($name))
        <p class="text-xs text-rust">{{ $errors->first($name) }}</p>
    @endif
</div>
