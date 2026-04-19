<x-layouts.staff
    :title="$promosi ? 'Tambah Menu Promosi' : 'Tambah Menu'"
    pageEyebrow="Manajer &middot; Menu"
    :pageTitle="$promosi ? 'Tambah menu promosi' : 'Tambah menu baru'"
    pageLead="Lengkapi data menu — nama, kategori, harga, deskripsi, dan foto. Semua field bertanda * wajib diisi."
>
    @if ($errors->any())
        <div class="mb-6"><x-alert variant="error"><ul class="list-disc pl-4 space-y-0.5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert></div>
    @endif

    <form method="POST" action="{{ route('addmenu_store') }}" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <div class="surface p-6 md:p-8">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <x-field label="Nama menu *" name="name">
                    <x-input name="name" placeholder="Contoh: Nasi Goreng Spesial" :required="true" :autofocus="true" />
                </x-field>

                <x-field label="Harga (Rp) *" name="harga">
                    <x-input type="number" name="harga" placeholder="Contoh: 25000" :required="true" />
                </x-field>

                <div class="md:col-span-2">
                    <x-field label="Deskripsi *" name="deskripsi">
                        <textarea name="deskripsi" rows="4" required placeholder="Ceritakan tentang menu ini — bahan, rasa, porsi..."
                            class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink outline-none transition placeholder:text-ink-mute/70 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20"></textarea>
                    </x-field>
                </div>

                <x-field label="Kategori menu *" name="kategori">
                    <select name="kategori" required class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink outline-none transition focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">
                        @foreach (['Menu Pembuka', 'Menu Utama', 'Menu Sampingan', 'Menu Penutup', 'Menu Minuman'] as $opt)
                            <option value="{{ $opt }}">{{ $opt }}</option>
                        @endforeach
                    </select>
                </x-field>

                <x-field label="Foto menu *" name="foto" hint="png / jpg / gif">
                    <input type="file" name="foto" accept="image/*" required
                        class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink file:mr-3 file:rounded file:border-0 file:bg-ink file:px-3 file:py-1.5 file:text-xs file:font-semibold file:uppercase file:tracking-[0.14em] file:text-cream hover:file:bg-rust focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">
                </x-field>

                @if ($promosi)
                    <div class="md:col-span-2">
                        <x-field label="Tanggal berakhir promosi" name="end_date_promosi">
                            <x-input type="date" name="end_date_promosi" />
                        </x-field>
                    </div>
                    <input type="hidden" name="is_promosi" value="1">
                    <input type="hidden" name="is_rekomendasi" value="0">
                @else
                    <input type="hidden" name="is_promosi" value="0">
                    <input type="hidden" name="is_rekomendasi" value="0">
                @endif

                <input type="hidden" name="end_date_rekomendasi" value="">
                @if (!$promosi)<input type="hidden" name="end_date_promosi" value="">@endif
                <input type="hidden" name="diskon" value="0">
                <input type="hidden" name="durasi_penyelesaian" value="0">
                <input type="hidden" name="status" value="1">
            </div>

            <p class="mt-5 text-xs text-ink-mute">* wajib diisi</p>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ url('/manajermenu') }}" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</a>
            <x-button variant="primary" size="md">Simpan menu</x-button>
        </div>
    </form>
</x-layouts.staff>
