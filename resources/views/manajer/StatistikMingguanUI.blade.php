@php
    $data = $minggus[$namaMinggu] ?? ['menu' => [], 'jumlah' => 0];
    $menus = $data['menu'];
    $totalPorsi = $data['jumlah'];
    $top = $menus[0] ?? null;
@endphp

<x-layouts.staff
    :title="'Statistik ' . $namaMinggu"
    pageEyebrow="Manajer &middot; Statistik"
    pageTitle="Statistik mingguan"
    :pageLead="'Menu terlaris untuk periode: ' . $namaMinggu"
>
    <x-slot:actions>
        <label class="relative">
            <select class="appearance-none rounded-md border border-sand bg-white px-4 py-2 pr-10 text-xs font-semibold uppercase tracking-[0.14em] text-ink-soft outline-none transition hover:border-ink focus:border-terracotta focus:ring-2 focus:ring-terracotta/20"
                onchange="this.options[this.selectedIndex].value && (window.location = this.options[this.selectedIndex].value);">
                @foreach ($minggus as $key => $value)
                    <option value="{{ $key }}" {{ $namaMinggu === $key ? 'selected' : '' }}>{{ $key }}</option>
                @endforeach
            </select>
            <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-ink-mute">▾</span>
        </label>
    </x-slot:actions>

    @if ($top)
        <section class="grid gap-6 rounded-xl border border-sand bg-white p-6 md:grid-cols-[1fr_1.2fr] md:items-center md:p-8">
            <div class="aspect-[4/3] overflow-hidden rounded-xl border border-sand bg-cream-deep">
                <img src="{{ asset('storage/app/' . $top['image']) }}" alt="{{ $top['nama'] }}" class="h-full w-full object-cover">
            </div>
            <div>
                <div class="display-rule mb-3">— Peringkat 1</div>
                <h2 class="font-display text-4xl font-medium leading-tight tracking-tight">{{ $top['nama'] }}</h2>
                <div class="mt-6 flex items-baseline gap-2">
                    <span class="font-display text-5xl font-semibold">{{ $top['jumlah'] }}</span>
                    <span class="text-sm uppercase tracking-[0.2em] text-ink-mute">porsi terjual</span>
                </div>
                <p class="mt-4 text-sm text-ink-mute">Menu paling laris pada {{ $namaMinggu }}.</p>
            </div>
        </section>
    @endif

    <section class="mt-8 rounded-xl border border-sand bg-white">
        <header class="flex items-center justify-between border-b border-sand px-5 py-4">
            <h2 class="font-display text-lg font-medium tracking-tight">Menu lainnya</h2>
            <span class="text-[10px] uppercase tracking-[0.22em] text-ink-mute">Total: {{ $totalPorsi }} porsi</span>
        </header>
        <ul class="divide-y divide-sand">
            @foreach ($menus as $i => $v)
                @if ($i === 0) @continue @endif
                <li class="flex items-center justify-between px-5 py-3">
                    <div class="flex items-center gap-4">
                        <span class="w-8 text-center font-display text-lg font-medium text-ink-mute">#{{ $i + 1 }}</span>
                        <span class="font-medium text-ink">{{ $v['nama'] }}</span>
                    </div>
                    <span class="text-sm font-semibold text-ink-soft">{{ $v['jumlah'] }} porsi</span>
                </li>
            @endforeach
            @if (count($menus) <= 1)
                <li class="px-5 py-6 text-center text-sm text-ink-mute">Tidak ada data tambahan untuk minggu ini.</li>
            @endif
        </ul>
    </section>
</x-layouts.staff>
