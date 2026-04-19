<x-layouts.staff
    :title="'Ulasan ' . $menu"
    pageEyebrow="Manajer &middot; Ulasan"
    :pageTitle="'Ulasan menu: ' . $menu"
    pageLead="Semua ulasan yang ditulis oleh tamu untuk menu ini."
>
    @if (count($ulasanmknn) <= 0)
        <div class="rounded-xl border border-dashed border-sand bg-white/40 p-10 text-center">
            <p class="font-display text-2xl text-ink">Belum ada ulasan untuk {{ $menu }}.</p>
            <p class="mt-2 text-sm text-ink-mute">Ulasan akan muncul setelah tamu memberi penilaian.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($ulasanmknn as $key => $um)
                <article class="rounded-xl border border-sand bg-white p-6 shadow-[0_4px_20px_-14px_rgba(26,20,16,0.15)]">
                    <header class="flex items-center justify-between border-b border-sand pb-3 text-[10px] uppercase tracking-[0.18em] text-ink-mute">
                        <span>Ulasan #{{ $key + 1 }}</span>
                        <time>{{ \Carbon\Carbon::parse($um->created_at)->format('d M Y · H:i') }}</time>
                    </header>
                    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-[auto_1fr] md:items-start">
                        <div class="flex items-center gap-3">
                            <span class="font-display text-4xl font-semibold text-ink">{{ $um->nilai }}</span>
                            <div class="flex">
                                @for ($s = 1; $s <= 5; $s++)
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 {{ $s <= $um->nilai ? 'text-ember' : 'text-sand' }}"><path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd"/></svg>
                                @endfor
                            </div>
                        </div>
                        <blockquote class="text-sm leading-relaxed text-ink-soft">
                            <span class="font-display text-terracotta-deep">"</span>{{ $um->komentar }}<span class="font-display text-terracotta-deep">"</span>
                        </blockquote>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <div class="mt-10">
        <a href="{{ URL::previous() }}" class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.18em] text-rust transition hover:text-ink">&larr; Kembali ke menu</a>
    </div>
</x-layouts.staff>
