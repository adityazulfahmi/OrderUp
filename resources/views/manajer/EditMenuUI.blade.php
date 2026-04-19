<x-layouts.staff
    :title="'Ubah Menu: ' . $menu->name"
    pageEyebrow="Manajer &middot; Menu"
    :pageTitle="'Ubah menu' . ($menu->is_promosi ? ' promosi' : '')"
    :pageLead="'Sedang mengubah: ' . $menu->name"
>
    @if ($errors->any())
        <div class="mb-6"><x-alert variant="error"><ul class="list-disc pl-4 space-y-0.5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert></div>
    @endif

    <form method="POST" action="{{ route('editmenu_update', $menu->id_menu) }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <div class="surface p-6 md:p-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-[1fr_1.5fr]">
                <div>
                    <div class="display-rule mb-3">— Foto saat ini</div>
                    <div class="aspect-[4/3] overflow-hidden rounded-xl border border-sand bg-cream-deep">
                        <img src="{{ route('photo.menu', $menu->photoname) }}" alt="{{ $menu->name }}" class="h-full w-full object-cover">
                    </div>
                    <x-field label="Ganti foto" name="foto" class="mt-5" hint="kosongkan untuk tetap">
                        <input type="file" name="foto" accept="image/*"
                            class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink file:mr-3 file:rounded file:border-0 file:bg-ink file:px-3 file:py-1.5 file:text-xs file:font-semibold file:uppercase file:tracking-[0.14em] file:text-cream hover:file:bg-rust focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">
                    </x-field>
                </div>

                <div class="space-y-5">
                    <x-field label="Nama menu *" name="name">
                        <x-input name="name" :value="$menu->name" :required="true" />
                    </x-field>

                    <div class="grid grid-cols-2 gap-5">
                        <x-field label="Harga (Rp) *" name="harga">
                            <x-input type="number" name="harga" :value="(string) $menu->harga" :required="true" />
                        </x-field>

                        <x-field label="Kategori *" name="kategori">
                            <select name="kategori" required class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink outline-none transition focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">
                                @foreach (['Menu Pembuka', 'Menu Utama', 'Menu Sampingan', 'Menu Penutup', 'Menu Minuman'] as $opt)
                                    <option value="{{ $opt }}" @if (stripos(ucfirst($menu->kategori ?? ''), str_replace('Menu ', '', $opt)) !== false) selected @endif>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </x-field>
                    </div>

                    <x-field label="Deskripsi *" name="deskripsi">
                        <textarea name="deskripsi" rows="4" required
                            class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink outline-none transition placeholder:text-ink-mute/70 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">{{ $menu->deskripsi }}</textarea>
                    </x-field>

                    @if ($menu->is_promosi)
                        <x-field label="Tanggal berakhir promosi" name="end_date_promosi">
                            <x-input type="date" name="end_date_promosi" :value="$menu->end_date_promosi ?? ''" />
                        </x-field>
                    @endif

                    <input type="hidden" name="is_rekomendasi" value="{{ $menu->is_rekomendasi }}">
                    <input type="hidden" name="is_promosi" value="{{ $menu->is_promosi }}">
                    @if (!$menu->is_promosi)<input type="hidden" name="end_date_promosi" value="{{ $menu->end_date_promosi ?? '' }}">@endif
                    <input type="hidden" name="end_date_rekomendasi" value="{{ $menu->end_date_rekomendasi ?? '' }}">
                    <input type="hidden" name="diskon" value="{{ $menu->diskon ?? 0 }}">
                    <input type="hidden" name="durasi_penyelesaian" value="{{ $menu->durasi_penyelesaian ?? 0 }}">
                    <input type="hidden" name="status" value="{{ $menu->status }}">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ url('/manajermenu') }}" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</a>
            <x-button variant="primary" size="md">Simpan perubahan</x-button>
        </div>
    </form>
</x-layouts.staff>
