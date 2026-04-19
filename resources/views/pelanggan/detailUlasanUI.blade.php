<x-layouts.customer :title="'Ulasan Menu ' . $menu">
    <section>
        <div class="display-rule mb-3">— Ulasan</div>
        <h1 class="font-display text-4xl font-medium leading-tight tracking-[-0.02em] md:text-5xl">
            Apa kata tamu tentang <span class="italic text-terracotta-deep">{{ $menu }}.</span>
        </h1>

        @if (count($ulasanmknn) === 0)
            <div class="mt-10 rounded-xl border border-dashed border-sand bg-white/40 p-10 text-center">
                <p class="font-display text-2xl text-ink">Belum ada ulasan.</p>
                <p class="mt-2 text-sm text-ink-mute">Jadilah tamu pertama yang memberi ulasan.</p>
            </div>
        @else
            <div class="mt-10 space-y-4">
                @foreach ($ulasanmknn as $key => $ul)
                    <article class="rounded-xl border border-sand bg-white p-6 shadow-[0_4px_20px_-14px_rgba(26,20,16,0.15)]">
                        <header class="flex items-center justify-between border-b border-sand pb-3 text-[10px] uppercase tracking-[0.18em] text-ink-mute">
                            <span>Ulasan #{{ $key + 1 }}</span>
                            <time>{{ \Carbon\Carbon::parse($ul->created_at)->format('d M Y · H:i') }}</time>
                        </header>

                        <div class="mt-4 grid grid-cols-1 gap-6 md:grid-cols-[auto_1fr] md:items-start">
                            <div class="flex items-center gap-2">
                                <div class="font-display text-4xl font-semibold text-ink">{{ $ul->nilai }}</div>
                                <div class="flex flex-col">
                                    <div class="flex">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 {{ $s <= $ul->nilai ? 'text-ember' : 'text-sand' }}"><path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd"/></svg>
                                        @endfor
                                    </div>
                                    <span class="mt-0.5 text-[10px] uppercase tracking-[0.18em] text-ink-mute">dari 5</span>
                                </div>
                            </div>

                            <blockquote class="text-sm leading-relaxed text-ink-soft">
                                <span class="font-display text-terracotta-deep">"</span>{{ $ul->komentar }}<span class="font-display text-terracotta-deep">"</span>
                            </blockquote>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <div class="mt-10">
            <a href="{{ URL::previous() }}" class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.18em] text-rust transition hover:text-ink">&larr; Kembali</a>
        </div>
    </section>
</x-layouts.customer>
