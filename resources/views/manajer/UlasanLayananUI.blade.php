@php
    $total = count($ulasan);
    $avg = $total > 0 ? collect($ulasan)->avg('nilai') : 0;
@endphp

<x-layouts.staff
    title="Ulasan Layanan"
    pageEyebrow="Manajer &middot; Ulasan"
    pageTitle="Ulasan layanan tamu"
    pageLead="Semua ulasan layanan yang ditulis oleh tamu setelah pembayaran."
>
    <div class="grid gap-6 md:grid-cols-3">
        <div class="rounded-xl border border-sand bg-ink p-6 text-cream md:col-span-2">
            <div class="text-[10px] font-semibold uppercase tracking-[0.22em] text-ember">Rating rata-rata</div>
            <div class="mt-3 flex items-end gap-3">
                <span class="font-display text-6xl font-semibold">{{ number_format($avg, 1) }}</span>
                <span class="pb-2 text-sm uppercase tracking-[0.18em] text-cream/70">/ 5</span>
            </div>
            <div class="mt-3 flex">
                @for ($i = 1; $i <= 5; $i++)
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5 {{ $i <= round($avg) ? 'text-ember' : 'text-cream/20' }}"><path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd"/></svg>
                @endfor
            </div>
        </div>
        <div class="rounded-xl border border-sand bg-white p-6">
            <div class="text-[10px] font-semibold uppercase tracking-[0.22em] text-ink-mute">Total ulasan</div>
            <div class="mt-2 font-display text-5xl font-semibold">{{ $total }}</div>
            <p class="mt-3 text-sm text-ink-mute">ditulis oleh tamu</p>
        </div>
    </div>

    @if ($total === 0)
        <div class="mt-10 rounded-xl border border-dashed border-sand bg-white/40 p-10 text-center">
            <p class="font-display text-2xl text-ink">Belum ada ulasan.</p>
            <p class="mt-2 text-sm text-ink-mute">Ulasan akan muncul setelah tamu selesai membayar.</p>
        </div>
    @else
        <div class="mt-10 space-y-4">
            @foreach ($ulasan as $u)
                <article class="rounded-xl border border-sand bg-white p-6 shadow-[0_4px_20px_-14px_rgba(26,20,16,0.15)]">
                    <header class="flex items-center justify-between border-b border-sand pb-3 text-[10px] uppercase tracking-[0.18em] text-ink-mute">
                        <span>Ulasan #{{ $u->id_review }}</span>
                        <time>{{ \Carbon\Carbon::parse($u->created_at)->format('d M Y · H:i') }}</time>
                    </header>
                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-[auto_1fr] md:items-start">
                        <div class="flex items-center gap-3">
                            <span class="font-display text-4xl font-semibold text-ink">{{ $u->nilai }}</span>
                            <div class="flex">
                                @for ($s = 1; $s <= 5; $s++)
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 {{ $s <= $u->nilai ? 'text-ember' : 'text-sand' }}"><path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd"/></svg>
                                @endfor
                            </div>
                        </div>
                        <blockquote class="text-sm leading-relaxed text-ink-soft">
                            <span class="font-display text-terracotta-deep">"</span>{{ $u->review }}<span class="font-display text-terracotta-deep">"</span>
                        </blockquote>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</x-layouts.staff>
