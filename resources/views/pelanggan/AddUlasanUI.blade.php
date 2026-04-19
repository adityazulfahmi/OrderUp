<x-layouts.customer title="Ulasan">
    <section x-data="{
        total: {{ count($id_name) }},
        shown: 1,
        show(i) { this.shown = i; },
    }">
        <div class="display-rule mb-3">— Terima kasih</div>
        <h1 class="font-display text-4xl font-medium leading-tight tracking-[-0.02em] md:text-5xl">
            Bantu kami <span class="italic text-terracotta-deep">melayani lebih baik.</span>
        </h1>
        <p class="mt-4 max-w-xl text-ink-soft leading-relaxed">
            Penilaian Anda membantu dapur dan layanan kami terus berkembang. Ulasan ini bersifat opsional.
        </p>

        <form method="POST" action="{{ route('simpanulasan') }}" class="mt-10 space-y-8">
            @csrf
            <input type="hidden" name="total" value="{{ count($id_name) }}">

            {{-- Service review --}}
            <div class="rounded-xl border border-sand bg-white p-6 md:p-8">
                <h2 class="font-display text-2xl font-medium tracking-tight">Ulasan layanan</h2>
                <p class="mt-1 text-sm text-ink-mute">Bagaimana pengalaman Anda bersama tim kami?</p>

                <div class="mt-5">
                    <x-field label="Nilai layanan" name="nilailayanan">
                        <x-star-rating name="nilailayanan" />
                    </x-field>
                </div>

                <div class="mt-5">
                    <x-field label="Tanggapan" name="deskripsiRestoran" hint="opsional">
                        <textarea name="deskripsiRestoran" rows="3" placeholder="Pelayan ramah, ruangan nyaman, ..."
                            class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink outline-none transition placeholder:text-ink-mute/70 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20"></textarea>
                    </x-field>
                </div>
            </div>

            {{-- Menu reviews --}}
            @foreach (array_values($id_name) as $i => $menuName)
                @php $n = $i + 1; $id = array_keys($id_name)[$i]; @endphp
                <div x-show="shown >= {{ $n }}" x-cloak class="rounded-xl border border-sand bg-white p-6 md:p-8">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display text-2xl font-medium tracking-tight">Ulasan menu #{{ $n }}</h2>
                        <span class="chip">{{ $menuName }}</span>
                    </div>

                    <input type="hidden" name="selectbox{{ $n }}" value="{{ $menuName }}">
                    <input type="hidden" name="id{{ $n }}" value="{{ $id }}">

                    <div class="mt-5">
                        <x-field label="Nilai menu" name="nilaimenu{{ $n }}">
                            <x-star-rating name="nilaimenu{{ $n }}" />
                        </x-field>
                    </div>

                    <div class="mt-5">
                        <x-field label="Tanggapan" name="deskripsi{{ $n }}" hint="opsional">
                            <textarea name="deskripsi{{ $n }}" rows="3" placeholder="Rasa, porsi, tampilan..."
                                class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink outline-none transition placeholder:text-ink-mute/70 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20"></textarea>
                        </x-field>
                    </div>
                </div>
            @endforeach

            <div class="flex flex-wrap items-center justify-between gap-4">
                <button type="button" @click="if(shown < total) shown++;" x-show="shown < total" class="text-xs font-semibold uppercase tracking-[0.18em] text-rust underline decoration-dotted underline-offset-4 transition hover:text-ink">
                    + Tambah ulasan menu
                </button>

                <div class="flex items-center gap-3">
                    <button type="button" @click="$dispatch('open-modal', 'konfirmasi-lewatkan')" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Lewatkan</button>
                    <x-button variant="primary" size="md">Simpan ulasan</x-button>
                </div>
            </div>
        </form>

        <x-modal name="konfirmasi-lewatkan" title="Lewatkan ulasan?" size="sm">
            <p class="text-sm leading-relaxed text-ink-soft">Anda yakin tidak ingin meninggalkan ulasan? Masukan Anda sangat berarti untuk tim kami.</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-5 flex items-center justify-end gap-3">
                @csrf
                <input type="hidden" name="cara" value="tunai">
                <button type="button" @click="$dispatch('close-modal')" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</button>
                <x-button variant="primary" size="md">Ya, lewatkan</x-button>
            </form>
        </x-modal>
    </section>
</x-layouts.customer>
