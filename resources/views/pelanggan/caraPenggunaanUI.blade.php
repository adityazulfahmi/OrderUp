@php
    $tutorials = [
        [
            'label' => 'Langkah 01',
            'title' => 'Melakukan pemesanan',
            'lead'  => 'Pilih kategori, lihat menu, lalu pesan langsung dari meja Anda.',
            'images' => ['assets/img/tutor/pesan1.png', 'assets/img/tutor/pesan2.png', 'assets/img/tutor/pesan3.png'],
        ],
        [
            'label' => 'Langkah 02',
            'title' => 'Membatalkan pesanan',
            'lead'  => 'Pesanan dapat dibatalkan selama belum memasuki tahap pembuatan.',
            'images' => ['assets/img/tutor/batal-pesan1.png', 'assets/img/tutor/batal-pesan2.png', 'assets/img/tutor/batal-pesan3.png'],
        ],
        [
            'label' => 'Langkah 03',
            'title' => 'Melakukan pembayaran',
            'lead'  => 'Pilih metode, konfirmasi nominal, lalu tuntaskan. Bill akan segera diantar.',
            'images' => ['assets/img/tutor/bayar1.png', 'assets/img/tutor/bayar2.png', 'assets/img/tutor/bayar3.png'],
        ],
    ];
@endphp

<x-layouts.customer title="Cara Penggunaan">
    <section>
        <div class="display-rule mb-3">— Panduan Cepat</div>
        <h1 class="font-display text-4xl font-medium leading-tight tracking-[-0.02em] md:text-5xl">
            Tiga langkah, <span class="italic text-terracotta-deep">meja Anda siap.</span>
        </h1>

        <div class="mt-12 space-y-14">
            @foreach ($tutorials as $i => $tut)
                <article class="grid gap-8 md:grid-cols-[1fr_1.5fr] md:items-start">
                    <header class="md:sticky md:top-24">
                        <span class="text-[10px] font-semibold uppercase tracking-[0.22em] text-rust">{{ $tut['label'] }}</span>
                        <h2 class="mt-2 font-display text-3xl font-medium leading-tight tracking-tight">{{ $tut['title'] }}</h2>
                        <p class="mt-3 text-sm text-ink-soft leading-relaxed">{{ $tut['lead'] }}</p>
                    </header>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        @foreach ($tut['images'] as $n => $img)
                            <figure class="overflow-hidden rounded-xl border border-sand bg-white shadow-[0_4px_20px_-12px_rgba(26,20,16,0.15)]">
                                <div class="aspect-[3/5] bg-cream-deep">
                                    <img src="{{ asset($img) }}" alt="{{ $tut['title'] }} step {{ $n + 1 }}" class="h-full w-full object-cover">
                                </div>
                                <figcaption class="flex items-center justify-between border-t border-sand px-3 py-2 text-[10px] uppercase tracking-[0.18em] text-ink-mute">
                                    <span>0{{ $n + 1 }}</span>
                                    <span>{{ $tut['title'] }}</span>
                                </figcaption>
                            </figure>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-14 rounded-xl border border-sand bg-ink p-8 text-cream md:p-10">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
                <div>
                    <div class="text-[10px] font-semibold uppercase tracking-[0.22em] text-ember">Butuh bantuan lebih?</div>
                    <h3 class="mt-2 font-display text-2xl font-medium tracking-tight">Tim kami selalu siap di lantai.</h3>
                </div>
                <button type="button" @click="$dispatch('open-modal', 'panggil-pelayan')" class="inline-flex items-center gap-2 rounded-full bg-ember px-5 py-3 text-xs font-semibold uppercase tracking-[0.16em] text-cream shadow-ember transition hover:bg-cream hover:text-ink">
                    Panggil pelayan &rarr;
                </button>
            </div>
        </div>
    </section>
</x-layouts.customer>
