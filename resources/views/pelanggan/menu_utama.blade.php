@php
    if (!function_exists('average')) {
        function average($arr, $id) {
            $count = 0; $sum = 0;
            foreach ($arr as $r) {
                if ($r->id_menu == $id) { $sum += $r->nilai; $count++; }
            }
            return $count > 0 ? $sum / $count : 0;
        }
    }
    $fmtRp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp

<x-layouts.customer :title="'Menu ' . ucfirst($kategori)">
    <section>
        <div class="flex items-end justify-between gap-4">
            <div>
                <div class="display-rule mb-3">— Kategori</div>
                <h1 class="font-display text-4xl font-medium leading-tight tracking-[-0.02em] md:text-5xl">
                    Menu <span class="italic text-terracotta-deep">{{ ucfirst($kategori) }}.</span>
                </h1>
            </div>
            <a href="{{ url('/home') }}" class="hidden shrink-0 text-xs font-semibold uppercase tracking-[0.18em] text-rust transition hover:text-ink md:block">&larr; Semua kategori</a>
        </div>

        @if (count($list_menu) === 0)
            <div class="mt-10 rounded-xl border border-dashed border-sand bg-white/40 p-10 text-center">
                <p class="font-display text-2xl text-ink">Belum ada menu pada kategori ini.</p>
                <p class="mt-2 text-sm text-ink-mute">Coba kategori lain atau tanyakan pada pelayan.</p>
            </div>
        @endif

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($list_menu as $menu)
                @php $rating = round(average($review, $menu->id_menu), 1); @endphp
                <article class="group relative flex flex-col overflow-hidden rounded-xl border border-sand bg-white shadow-[0_8px_28px_-16px_rgba(26,20,16,0.2)] transition hover:-translate-y-1 hover:shadow-[0_16px_40px_-16px_rgba(212,91,52,0.35)]">
                    <button type="button" @click="$dispatch('open-modal', 'menu-{{ $menu->id_menu }}')" class="relative aspect-[4/3] overflow-hidden bg-cream-deep text-left">
                        <img src="{{ route('photo.menu', $menu->photoname) }}" alt="{{ $menu->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @if ($menu->is_rekomendasi == 1)
                            <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-ink/90 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-cream backdrop-blur">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3 w-3 text-ember"><path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd"/></svg>
                                Rekomendasi
                            </span>
                        @endif
                        @if ($menu->status != 1)
                            <span class="absolute right-3 top-3 rounded-full bg-rust px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-cream">Habis</span>
                        @endif
                    </button>

                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-start justify-between gap-4">
                            <h3 class="font-display text-xl font-medium leading-tight tracking-tight">{{ $menu->name }}</h3>
                            @if ($rating > 0)
                                <div class="flex shrink-0 items-center gap-1 rounded-full bg-cream-deep px-2.5 py-1 text-xs font-semibold text-ink">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3 w-3 text-ember"><path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd"/></svg>
                                    {{ $rating }}
                                </div>
                            @endif
                        </div>
                        <p class="mt-3 line-clamp-2 text-sm text-ink-soft">{{ $menu->deskripsi }}</p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="font-display text-xl font-semibold tracking-tight text-ink">{{ $fmtRp($menu->harga) }}</span>
                            <button type="button" @click="$dispatch('open-modal', 'menu-{{ $menu->id_menu }}')" class="text-xs font-semibold uppercase tracking-[0.18em] text-rust transition hover:text-ink">
                                Detail &rarr;
                            </button>
                        </div>
                    </div>
                </article>

                {{-- Menu detail modal --}}
                <x-modal name="menu-{{ $menu->id_menu }}" size="lg">
                    <div class="-m-6">
                        <div class="relative aspect-[16/9] overflow-hidden bg-cream-deep">
                            <img src="{{ route('photo.menu', $menu->photoname) }}" alt="{{ $menu->name }}" class="h-full w-full object-cover">
                        </div>
                        <div class="p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    @if ($menu->is_rekomendasi == 1)
                                        <div class="chip">⭐ Rekomendasi</div>
                                    @endif
                                    <h3 class="mt-2 font-display text-3xl font-medium tracking-tight">{{ $menu->name }}</h3>
                                </div>
                                <button type="button" @click="$dispatch('close-modal')" class="rounded-full p-2 text-ink-mute hover:bg-ink/5 hover:text-ink" aria-label="Tutup">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                                </button>
                            </div>

                            <p class="mt-4 text-sm leading-relaxed text-ink-soft">{{ $menu->deskripsi }}</p>

                            <div class="mt-6 grid grid-cols-2 gap-4 border-y border-sand py-4 text-sm">
                                <div>
                                    <div class="text-[10px] uppercase tracking-[0.2em] text-ink-mute">Harga</div>
                                    <div class="mt-1 font-display text-2xl font-semibold">{{ $fmtRp($menu->harga) }}</div>
                                </div>
                                <div>
                                    <div class="text-[10px] uppercase tracking-[0.2em] text-ink-mute">Rating</div>
                                    <div class="mt-1 font-display text-2xl font-semibold">{{ $rating > 0 ? $rating . '/5' : '—' }}</div>
                                </div>
                            </div>

                            <div class="mt-5 flex items-center justify-between gap-3">
                                <a href="{{ url('ulasanmenu/' . $menu->id_menu) }}" class="text-xs font-semibold uppercase tracking-[0.18em] text-rust underline decoration-dotted underline-offset-4 hover:text-ink">Lihat semua ulasan</a>

                                @if ($menu->status == 1)
                                    <x-button
                                        variant="primary"
                                        size="md"
                                        @click.stop="$dispatch('close-modal'); setTimeout(() => $dispatch('open-modal', 'order-{{ $menu->id_menu }}'), 250)"
                                        type="button"
                                    >Pesan menu</x-button>
                                @else
                                    <span class="chip border-rust/30 text-rust bg-rust/5">Tidak tersedia</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </x-modal>

                {{-- Order modal --}}
                @if ($menu->status == 1)
                    <x-modal name="order-{{ $menu->id_menu }}" :title="'Pesan ' . $menu->name" size="md">
                        <div x-data="{ porsi: 1, harga: {{ $menu->harga }} }">
                            <form method="POST" action="{{ route('addpemesanan') }}" class="space-y-5">
                                @csrf
                                <input type="hidden" name="id_menu" value="{{ $menu->id_menu }}">
                                <input type="hidden" name="kategori" value="{{ $kategori }}">

                                <x-field label="Jumlah porsi" name="porsi">
                                    <div class="flex items-center gap-3">
                                        <button type="button" @click="porsi = Math.max(1, porsi - 1)" class="flex h-11 w-11 items-center justify-center rounded-md border border-sand bg-white text-xl text-ink-soft transition hover:border-terracotta hover:text-terracotta">−</button>
                                        <input name="porsi" type="number" min="1" x-model="porsi" class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-center text-lg font-medium text-ink outline-none focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">
                                        <button type="button" @click="porsi = porsi + 1" class="flex h-11 w-11 items-center justify-center rounded-md border border-sand bg-white text-xl text-ink-soft transition hover:border-terracotta hover:text-terracotta">+</button>
                                    </div>
                                </x-field>

                                <x-field label="Permintaan khusus" name="deskripsi" hint="opsional">
                                    <textarea name="deskripsi" rows="3" placeholder="Contoh: tidak pedas, tanpa bawang"
                                        class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink outline-none transition placeholder:text-ink-mute/70 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20"></textarea>
                                </x-field>

                                <div class="flex items-center justify-between border-t border-sand pt-4">
                                    <div>
                                        <div class="text-[10px] uppercase tracking-[0.2em] text-ink-mute">Total</div>
                                        <div class="mt-1 font-display text-2xl font-semibold" x-text="'Rp ' + (harga * porsi).toLocaleString('id-ID')"></div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <button type="button" @click="$dispatch('close-modal')" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute transition hover:text-ink">Batal</button>
                                        <x-button variant="ember" size="md">Tambah pesanan</x-button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </x-modal>
                @endif
            @endforeach
        </div>
    </section>
</x-layouts.customer>
