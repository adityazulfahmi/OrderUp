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
    $kategoris = [
        'utama' => 'Menu Utama',
        'rekomendasi' => 'Rekomendasi',
        'promosi' => 'Promosi',
        'pembuka' => 'Pembuka',
        'sampingan' => 'Sampingan',
        'penutup' => 'Penutup',
        'minuman' => 'Minuman',
    ];
@endphp

<x-layouts.staff
    :title="'Menu ' . ucfirst($kategori)"
    pageEyebrow="Manajer &middot; Menu"
    :pageTitle="'Daftar menu ' . ucfirst($kategori)"
    pageLead="Kelola katalog menu restoran Anda. Tambah menu baru, atur rekomendasi, atau hapus menu yang tidak lagi tersedia."
>
    <x-slot:actions>
        <a href="{{ url('/addmenu') }}" class="inline-flex items-center gap-2 rounded-md bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-cream transition hover:bg-rust">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3 w-3"><path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5z"/></svg>
            Tambah menu
        </a>
        <a href="{{ url('/addmenupromosi') }}" class="inline-flex items-center gap-2 rounded-md border border-sand bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-ink-soft transition hover:border-terracotta hover:text-rust">
            + Promosi
        </a>
    </x-slot:actions>

    <div class="flex flex-wrap items-center gap-2 rounded-xl border border-sand bg-white/60 p-2">
        @foreach ($kategoris as $slug => $label)
            @php $active = $kategori === $slug; @endphp
            <a href="{{ url('/manajermenu/' . $slug) }}"
               class="rounded-md px-3 py-2 text-xs font-semibold uppercase tracking-[0.14em] transition {{ $active ? 'bg-ink text-cream shadow-sm' : 'text-ink-soft hover:bg-cream-deep' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if ($errors->any())
        <div class="mt-6">
            <x-alert variant="error">
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </x-alert>
        </div>
    @endif

    @if (count($list_menu) <= 0)
        <div class="mt-10 rounded-xl border border-dashed border-sand bg-white/40 p-10 text-center">
            <p class="font-display text-2xl text-ink">Belum ada menu pada kategori ini.</p>
            <a href="{{ url('/addmenu') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.18em] text-rust hover:text-ink">Tambah menu pertama &rarr;</a>
        </div>
    @else
        <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($list_menu as $menu)
                @php $rating = round(average($review, $menu->id_menu), 1); @endphp
                <article class="group flex flex-col overflow-hidden rounded-xl border border-sand bg-white shadow-[0_6px_24px_-14px_rgba(26,20,16,0.2)] transition hover:-translate-y-1 hover:shadow-[0_14px_36px_-14px_rgba(212,91,52,0.3)]">
                    <button type="button" @click="$dispatch('open-modal', 'manajer-menu-{{ $menu->id_menu }}')" class="relative aspect-[4/3] overflow-hidden bg-cream-deep text-left">
                        <img src="{{ route('photo.menu', $menu->photoname) }}" alt="{{ $menu->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @if ($menu->is_rekomendasi == 1)
                            <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-full bg-ink/90 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-cream">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3 w-3 text-ember"><path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd"/></svg>
                                Rekomendasi
                            </span>
                        @endif
                        @if ($menu->status != 1)
                            <span class="absolute right-3 top-3 rounded-full bg-rust px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-cream">Habis</span>
                        @endif
                    </button>
                    <div class="flex flex-1 flex-col p-4">
                        <h3 class="font-display text-lg font-medium tracking-tight">{{ $menu->name }}</h3>
                        <div class="mt-1 flex items-center justify-between text-sm">
                            <span class="font-semibold text-ink">{{ $fmtRp($menu->harga) }}</span>
                            @if ($rating > 0)
                                <span class="inline-flex items-center gap-1 text-xs text-ink-mute">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3 w-3 text-ember"><path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd"/></svg>
                                    {{ $rating }}
                                </span>
                            @endif
                        </div>
                    </div>
                </article>

                <x-modal name="manajer-menu-{{ $menu->id_menu }}" size="lg">
                    <div class="-m-6">
                        <div class="aspect-[16/9] overflow-hidden bg-cream-deep">
                            <img src="{{ route('photo.menu', $menu->photoname) }}" alt="{{ $menu->name }}" class="h-full w-full object-cover">
                        </div>
                        <div class="p-6">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    @if ($menu->is_rekomendasi == 1)<div class="chip">Rekomendasi</div>@endif
                                    @if ($menu->is_promosi == 1)<div class="chip ml-1 bg-ember/15 text-rust border-ember/40">Promosi</div>@endif
                                    <h3 class="mt-2 font-display text-3xl font-medium tracking-tight">{{ $menu->name }}</h3>
                                </div>
                                <button type="button" @click="$dispatch('close-modal')" class="rounded-full p-2 text-ink-mute hover:bg-ink/5 hover:text-ink" aria-label="Tutup">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                                </button>
                            </div>
                            <p class="mt-4 text-sm leading-relaxed text-ink-soft">{{ $menu->deskripsi }}</p>

                            <div class="mt-5 grid grid-cols-3 gap-4 border-y border-sand py-4 text-sm">
                                <div><div class="text-[10px] uppercase tracking-[0.2em] text-ink-mute">Harga</div><div class="mt-1 font-display text-lg font-semibold">{{ $fmtRp($menu->harga) }}</div></div>
                                <div><div class="text-[10px] uppercase tracking-[0.2em] text-ink-mute">Status</div><div class="mt-1 font-display text-lg font-semibold">{{ $menu->status == 1 ? 'Tersedia' : 'Habis' }}</div></div>
                                <div><div class="text-[10px] uppercase tracking-[0.2em] text-ink-mute">Rating</div><div class="mt-1 font-display text-lg font-semibold">{{ $rating > 0 ? $rating . '/5' : '—' }}</div></div>
                            </div>

                            @if ($menu->is_promosi == 1 && !empty($menu->end_date_promosi))
                                <p class="mt-3 text-xs text-ink-mute">Promosi berakhir: <strong>{{ $menu->end_date_promosi }}</strong></p>
                            @endif

                            <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                                <a href="{{ url('ulasanmenudetail/' . $menu->id_menu) }}" class="text-xs font-semibold uppercase tracking-[0.18em] text-rust underline decoration-dotted underline-offset-4 hover:text-ink">Lihat ulasan</a>
                                <div class="flex items-center gap-2">
                                    <a href="{{ $menu->is_rekomendasi == 0 ? url('rekomendasi/' . $menu->id_menu) : url('deleterekomendasi/' . $menu->id_menu) }}"
                                        class="inline-flex items-center gap-2 rounded-md border border-sand bg-white px-3 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-ink-soft transition hover:border-terracotta hover:text-rust">
                                        {{ $menu->is_rekomendasi == 0 ? '+ Rekomendasi' : '− Rekomendasi' }}
                                    </a>
                                    <x-button variant="ghost" size="sm" :href="url('editmenu/' . $menu->id_menu)">Edit</x-button>
                                    <button type="button" @click="$dispatch('close-modal'); setTimeout(() => $dispatch('open-modal', 'delete-menu-{{ $menu->id_menu }}'), 250)"
                                        class="inline-flex items-center gap-2 rounded-md border border-rust/30 bg-rust/5 px-3 py-2 text-xs font-semibold uppercase tracking-[0.14em] text-rust transition hover:bg-rust hover:text-cream">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </x-modal>

                <x-modal name="delete-menu-{{ $menu->id_menu }}" title="Hapus menu?" :subtitle="$menu->name" size="sm">
                    <p class="text-sm text-ink-soft">Tindakan ini tidak dapat dibatalkan. Menu dan seluruh ulasannya akan dihapus.</p>
                    <div class="mt-5 flex items-center justify-end gap-3">
                        <button type="button" @click="$dispatch('close-modal')" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</button>
                        <x-button variant="primary" size="md" :href="url('deletemenu/' . $menu->id_menu)">Hapus permanen</x-button>
                    </div>
                </x-modal>
            @endforeach
        </div>
    @endif
</x-layouts.staff>
