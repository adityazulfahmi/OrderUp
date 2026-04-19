@php
    $kategoris = [
        'utama' => 'Utama',
        'rekomendasi' => 'Rekomendasi',
        'promosi' => 'Promosi',
        'pembuka' => 'Pembuka',
        'sampingan' => 'Sampingan',
        'minuman' => 'Minuman',
    ];
@endphp

<x-layouts.staff
    :title="'Status Menu ' . ucfirst($kategori)"
    pageEyebrow="Koki &middot; Dapur"
    :pageTitle="'Status menu ' . ucfirst($kategori)"
    pageLead="Atur ketersediaan menu. Menu yang tidak tersedia tidak akan muncul di daftar pesan tamu."
>
    <div class="flex flex-wrap items-center gap-2 rounded-xl border border-sand bg-white/60 p-2">
        @foreach ($kategoris as $slug => $label)
            @php $active = $kategori === $slug; @endphp
            <a href="{{ url('/statusmenu/' . $slug) }}"
               class="rounded-md px-4 py-2 text-xs font-semibold uppercase tracking-[0.14em] transition {{ $active ? 'bg-ink text-cream' : 'text-ink-soft hover:bg-cream-deep' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if (count($list_menu) <= 0)
        <div class="mt-8 rounded-xl border border-dashed border-sand bg-white/40 p-10 text-center">
            <p class="font-display text-2xl text-ink">Belum ada menu pada kategori ini.</p>
        </div>
    @else
        <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($list_menu as $menu)
                <article class="group relative flex flex-col overflow-hidden rounded-xl border border-sand bg-white shadow-[0_4px_20px_-14px_rgba(26,20,16,0.2)] transition hover:-translate-y-0.5 hover:shadow-[0_14px_36px_-14px_rgba(212,91,52,0.3)]">
                    <div class="relative aspect-[4/3] overflow-hidden bg-cream-deep">
                        <img src="{{ route('photo.menu', $menu->photoname) }}" alt="{{ $menu->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute right-3 top-3 inline-flex items-center gap-1 rounded-full border px-2.5 py-1 text-[10px] font-semibold uppercase tracking-[0.16em] backdrop-blur {{ $menu->status == 1 ? 'border-moss/50 bg-moss/80 text-cream' : 'border-rust/50 bg-rust/90 text-cream' }}">
                            {{ $menu->status == 1 ? '● Tersedia' : '● Habis' }}
                        </span>
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <h3 class="font-display text-lg font-medium tracking-tight">{{ $menu->name }}</h3>
                        <p class="mt-2 line-clamp-2 text-xs text-ink-mute">{{ $menu->deskripsi }}</p>
                        <div class="mt-4 flex gap-2 border-t border-sand pt-3">
                            <a href="{{ url('makeavailable/' . $menu->id_menu) }}"
                                class="flex-1 rounded-md px-3 py-2 text-center text-[11px] font-semibold uppercase tracking-[0.14em] transition {{ $menu->status == 1 ? 'bg-moss text-cream' : 'border border-sand bg-white text-ink-soft hover:border-moss hover:text-moss' }}">Tersedia</a>
                            <a href="{{ url('makeunavailable/' . $menu->id_menu) }}"
                                class="flex-1 rounded-md px-3 py-2 text-center text-[11px] font-semibold uppercase tracking-[0.14em] transition {{ $menu->status == 0 ? 'bg-rust text-cream' : 'border border-sand bg-white text-ink-soft hover:border-rust hover:text-rust' }}">Habis</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</x-layouts.staff>
