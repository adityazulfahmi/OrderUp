@props(['name', 'type' => 'text', 'value' => '', 'placeholder' => '', 'autocomplete' => null, 'required' => false, 'autofocus' => false, 'icon' => null])

<div class="relative">
    @if ($icon)
        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-ink-mute">
            {!! $icon !!}
        </div>
    @endif
    <input
        {{ $attributes->merge([
            'type' => $type,
            'name' => $name,
            'id' => $name,
            'value' => old($name, $value),
            'placeholder' => $placeholder,
            'autocomplete' => $autocomplete,
            'required' => $required,
            'autofocus' => $autofocus,
            'class' => 'peer block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3.5 text-base text-ink shadow-inner outline-none transition placeholder:text-ink-mute/70 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20 ' . ($icon ? 'pl-11 ' : ''),
        ]) }}
    >
</div>
