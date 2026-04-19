@php
    $categories = [
        ['slug' => 'rekomendasi', 'label' => 'Rekomendasi', 'note' => 'Pilihan chef', 'icon' => 'assets/img/rekomendasi.png'],
        ['slug' => 'pembuka',     'label' => 'Pembuka',     'note' => 'Untuk pengantar', 'icon' => 'assets/img/pembuka.png'],
        ['slug' => 'utama',       'label' => 'Hidangan Utama', 'note' => 'Bintang meja', 'icon' => 'assets/img/utama.png'],
        ['slug' => 'sampingan',   'label' => 'Sampingan',   'note' => 'Teman setia', 'icon' => 'assets/img/sampingan.png'],
        ['slug' => 'penutup',     'label' => 'Penutup',     'note' => 'Manis di akhir', 'icon' => 'assets/img/penutup.png'],
        ['slug' => 'minuman',     'label' => 'Minuman',     'note' => 'Dingin atau hangat', 'icon' => 'assets/img/minuman.png'],
    ];
@endphp

<x-layouts.customer title="Menu">
    <x-slot:hero>
        <div class="relative mx-auto max-w-5xl px-5 pt-10 md:pt-14">
            <div class="display-rule mb-6">— Sedang populer</div>
            <div class="flex items-baseline justify-between gap-4">
                <h1 class="font-display text-4xl font-medium leading-[1] tracking-[-0.02em] md:text-5xl">
                    Promosi <span class="italic text-terracotta-deep">hari ini.</span>
                </h1>
                <span class="text-xs uppercase tracking-[0.22em] text-ink-mute">geser &rarr;</span>
            </div>

            @if (isset($menu_promosi) && count($menu_promosi) > 0)
                <div class="-mx-5 mt-6 overflow-x-auto px-5 pb-3 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                    <ul class="flex snap-x snap-mandatory gap-4">
                        @foreach ($menu_promosi as $m)
                            <li class="group relative aspect-[4/5] w-64 shrink-0 snap-start overflow-hidden rounded-xl border border-sand bg-white shadow-[0_8px_30px_-12px_rgba(139,45,19,0.25)]">
                                <a href="{{ url('menu/promosi') }}" class="block h-full w-full">
                                    <img src="{{ route('photo.menu', $m->photoname) }}" alt="{{ $m->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink/85 via-ink/30 to-transparent p-4 text-cream">
                                        <span class="chip bg-ember/20 text-cream border-ember/40">Promo</span>
                                        <h3 class="mt-2 font-display text-xl font-medium leading-tight">{{ $m->name }}</h3>
                                    </div>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </x-slot:hero>

    <section class="pt-2">
        <div class="flex items-baseline justify-between gap-4">
            <div>
                <div class="display-rule mb-3">— Kategori</div>
                <h2 class="font-display text-3xl font-medium tracking-tight md:text-4xl">Pilih suasana hati Anda.</h2>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-3 md:gap-5">
            @foreach ($categories as $i => $cat)
                <a href="{{ url('menu/' . $cat['slug']) }}"
                   style="animation-delay: {{ $i * 60 }}ms"
                   class="group relative flex flex-col justify-between overflow-hidden rounded-xl border border-sand bg-white p-5 shadow-[0_4px_20px_-10px_rgba(26,20,16,0.1)] transition duration-300 hover:-translate-y-1 hover:border-terracotta hover:shadow-[0_16px_40px_-16px_rgba(212,91,52,0.35)] animate-[rise_0.8s_both]">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[10px] font-semibold uppercase tracking-[0.22em] text-ink-mute">{{ $cat['note'] }}</div>
                            <h3 class="mt-2 font-display text-2xl font-medium leading-tight tracking-tight">{{ $cat['label'] }}</h3>
                        </div>
                        <div class="shrink-0 rounded-full border border-sand bg-cream-deep p-3 transition group-hover:bg-terracotta group-hover:border-terracotta">
                            <img src="{{ asset($cat['icon']) }}" alt="" class="h-10 w-10 object-contain transition group-hover:brightness-0 group-hover:invert">
                        </div>
                    </div>
                    <div class="mt-6 flex items-center justify-between text-xs font-semibold uppercase tracking-[0.18em] text-ink-mute">
                        <span>Lihat menu</span>
                        <span class="transition-transform group-hover:translate-x-1 text-ink">→</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-14 rounded-xl border border-sand bg-white/60 p-6 md:p-10">
        <div class="grid gap-6 md:grid-cols-[1.2fr_1fr] md:items-center">
            <div>
                <div class="display-rule mb-3">— Bertamu</div>
                <h2 class="font-display text-3xl font-medium tracking-tight md:text-4xl">Tenang saja — <span class="italic text-terracotta-deep">semua di ujung jari.</span></h2>
                <p class="mt-4 max-w-lg text-ink-soft leading-relaxed">
                    Pesanan, pembatalan, pembayaran, dan ulasan — semuanya bisa Anda lakukan tanpa perlu memanggil pelayan. Namun jika Anda butuh bantuan, tombol panggil selalu tersedia di pojok atas.
                </p>
            </div>
            <div class="flex flex-col gap-3 text-sm">
                <a href="{{ url('/listpesanan') }}" class="flex items-center justify-between rounded-md border border-sand bg-cream-deep/60 px-4 py-3 font-medium transition hover:border-terracotta hover:bg-white">
                    <span>Daftar Pesanan</span><span>→</span>
                </a>
                <a href="{{ url('/pembayaran') }}" class="flex items-center justify-between rounded-md border border-sand bg-cream-deep/60 px-4 py-3 font-medium transition hover:border-terracotta hover:bg-white">
                    <span>Pembayaran</span><span>→</span>
                </a>
                <a href="{{ url('/tutorial') }}" class="flex items-center justify-between rounded-md border border-sand bg-cream-deep/60 px-4 py-3 font-medium transition hover:border-terracotta hover:bg-white">
                    <span>Cara Penggunaan</span><span>→</span>
                </a>
            </div>
        </div>
    </section>
</x-layouts.customer>
