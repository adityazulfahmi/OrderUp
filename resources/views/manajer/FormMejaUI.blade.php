<x-layouts.staff
    title="Tambah Meja"
    pageEyebrow="Manajer &middot; Meja"
    pageTitle="Tambah meja baru"
    pageLead="Kode masuk akan dibuat otomatis dan wajib diberikan kepada tamu yang duduk di meja ini."
>
    @if ($errors->any())
        <div class="mb-6"><x-alert variant="error"><ul class="list-disc pl-4 space-y-0.5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert></div>
    @endif

    <form method="POST" action="{{ route('addmeja_store') }}" class="space-y-8" x-data="{
        kode: '',
        generate() {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let out = '';
            for (let i = 0; i < 5; i++) out += chars.charAt(Math.floor(Math.random() * chars.length));
            this.kode = out;
        },
        init() { this.generate(); },
    }">
        @csrf

        <div class="surface p-6 md:p-8">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <x-field label="Nomor meja *" name="nomormeja" hint="contoh: MA-09">
                    <x-input name="nomormeja" placeholder="Masukkan nomor meja" :required="true" :autofocus="true" />
                </x-field>

                <x-field label="Kode masuk" name="kodemasuk" hint="dibuat otomatis">
                    <div class="relative">
                        <input type="text" x-model="kode" readonly class="block w-full rounded-md border border-sand bg-cream-deep/60 px-4 py-3 font-mono text-lg tracking-widest text-ink outline-none">
                        <input type="hidden" name="kodemasuk" :value="kode">
                        <button type="button" @click="generate()" class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md bg-ink px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.16em] text-cream transition hover:bg-rust">Ulang</button>
                    </div>
                </x-field>

                <div class="md:col-span-2">
                    <x-field label="Deskripsi *" name="deskripsi" hint="ciri khas meja (opsional)">
                        <textarea name="deskripsi" rows="3" required placeholder="Misal: meja di dekat jendela, meja panjang keluarga..."
                            class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink outline-none transition placeholder:text-ink-mute/70 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20"></textarea>
                    </x-field>
                </div>
            </div>

            <p class="mt-5 text-xs text-ink-mute">* wajib diisi</p>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ url('/manajermeja') }}" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</a>
            <x-button variant="primary" size="md">Simpan meja</x-button>
        </div>
    </form>
</x-layouts.staff>
