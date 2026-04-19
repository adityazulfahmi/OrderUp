<x-layouts.staff
    title="Daftar Meja"
    pageEyebrow="Manajer &middot; Meja"
    pageTitle="Daftar meja restoran"
    pageLead="Setiap meja memiliki kode login unik yang diberikan kepada tamu untuk memulai pesanan."
>
    <x-slot:actions>
        <a href="{{ url('/addmeja') }}" class="inline-flex items-center gap-2 rounded-md bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-cream transition hover:bg-rust">
            + Tambah meja
        </a>
    </x-slot:actions>

    @if (count($daftar_meja) === 0)
        <div class="rounded-xl border border-dashed border-sand bg-white/40 p-10 text-center">
            <p class="font-display text-2xl text-ink">Belum ada meja terdaftar.</p>
            <a href="{{ url('/addmeja') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.18em] text-rust hover:text-ink">Tambah meja pertama &rarr;</a>
        </div>
    @else
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($daftar_meja as $meja)
                <article class="group relative flex flex-col overflow-hidden rounded-xl border border-sand bg-white p-5 shadow-[0_4px_20px_-14px_rgba(26,20,16,0.2)] transition hover:-translate-y-0.5 hover:border-terracotta">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="text-[10px] font-semibold uppercase tracking-[0.22em] text-ink-mute">Nomor meja</div>
                            <div class="mt-1 font-display text-4xl font-semibold tracking-tight">{{ $meja->nomormeja }}</div>
                        </div>
                        <div class="rounded-full border border-sand bg-cream-deep p-2.5 text-rust">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M10 5v14"/></svg>
                        </div>
                    </div>

                    <div class="mt-5 rounded-md bg-cream-deep/60 px-3 py-2 font-mono text-sm tracking-wider text-ink">
                        <span class="block text-[9px] font-sans font-semibold uppercase tracking-[0.22em] text-ink-mute">Kode login</span>
                        <span class="mt-0.5 block font-semibold">{{ $meja->kodemasuk }}</span>
                    </div>

                    @if (!empty($meja->deskripsi))
                        <p class="mt-3 line-clamp-2 text-xs italic text-ink-mute">{{ $meja->deskripsi }}</p>
                    @endif

                    <div class="mt-5 flex items-center justify-end gap-2 border-t border-sand pt-4">
                        <x-button variant="ghost" size="sm" :href="url('editmeja/' . $meja->id_meja)">Edit</x-button>
                        <button type="button" @click="$dispatch('open-modal', 'delete-meja-{{ $meja->id_meja }}')"
                            class="inline-flex items-center rounded-md border border-rust/30 bg-rust/5 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.14em] text-rust transition hover:bg-rust hover:text-cream">
                            Hapus
                        </button>
                    </div>
                </article>

                <x-modal name="delete-meja-{{ $meja->id_meja }}" title="Hapus meja?" :subtitle="'Meja ' . $meja->nomormeja" size="sm">
                    <p class="text-sm text-ink-soft">Menghapus meja juga menghapus kode login. Pastikan tidak ada sesi aktif pada meja ini.</p>
                    <div class="mt-5 flex items-center justify-end gap-3">
                        <button type="button" @click="$dispatch('close-modal')" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</button>
                        <x-button variant="primary" size="md" :href="url('deletemeja/' . $meja->id_meja)">Hapus permanen</x-button>
                    </div>
                </x-modal>
            @endforeach
        </div>
    @endif
</x-layouts.staff>
