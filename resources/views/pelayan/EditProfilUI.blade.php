<x-layouts.staff
    title="Profil Saya"
    pageEyebrow="Akun &middot; Profil"
    pageTitle="Profil Anda"
    pageLead="Data personal Anda di OrderUp. Klik 'Ubah profil' untuk menyunting."
>
    @if ($errors->any())
        <div class="mb-6"><x-alert variant="error"><ul class="list-disc pl-4 space-y-0.5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert></div>
    @endif

    <div x-data="{ editing: false }" class="space-y-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="chip" x-text="editing ? 'Mode edit' : 'Mode baca'"></span>
                <span class="text-xs text-ink-mute" x-show="!editing">Klik tombol di kanan untuk menyunting</span>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" @click="editing = true" x-show="!editing" class="inline-flex items-center gap-2 rounded-md bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-cream transition hover:bg-rust">Ubah profil</button>
                <button type="button" @click="$dispatch('open-modal', 'ubah-sandi')" class="inline-flex items-center gap-2 rounded-md border border-sand bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-ink-soft transition hover:border-terracotta hover:text-rust">Ubah sandi</button>
            </div>
        </div>

        <form method="POST" action="{{ route('editprofiluser') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="surface p-6 md:p-8">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-[1fr_1.8fr]">
                    <div>
                        <div class="aspect-square overflow-hidden rounded-xl border border-sand bg-cream-deep">
                            <img src="{{ route('photo.karyawan', $karyawan->photoname) }}" alt="{{ $karyawan->name }}" class="h-full w-full object-cover">
                        </div>
                        <x-field label="Ganti foto" name="foto" class="mt-5" hint="kosongkan untuk tetap">
                            <input type="file" name="foto" accept="image/*" :disabled="!editing"
                                class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink file:mr-3 file:rounded file:border-0 file:bg-ink file:px-3 file:py-1.5 file:text-xs file:font-semibold file:uppercase file:tracking-[0.14em] file:text-cream hover:file:bg-rust disabled:cursor-not-allowed disabled:opacity-60 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">
                        </x-field>
                        <div class="mt-5 rounded-md bg-cream-deep/60 px-4 py-3">
                            <div class="text-[10px] font-semibold uppercase tracking-[0.22em] text-ink-mute">Mulai bekerja</div>
                            <div class="mt-1 font-display text-lg text-ink">{{ $karyawan->tanggal_mulai }}</div>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <x-field label="Nama *" name="name">
                            <input type="text" name="name" value="{{ $karyawan->name }}" :disabled="!editing" required
                                class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3.5 text-base text-ink outline-none transition disabled:cursor-not-allowed disabled:opacity-70 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">
                        </x-field>
                        <x-field label="Email *" name="email">
                            <input type="email" name="email" value="{{ $karyawan->email }}" :disabled="!editing" required
                                class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3.5 text-base text-ink outline-none transition disabled:cursor-not-allowed disabled:opacity-70 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">
                        </x-field>
                        <x-field label="Telepon *" name="telepon">
                            <input type="text" name="telepon" value="{{ $karyawan->telepon }}" :disabled="!editing" required
                                class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3.5 text-base text-ink outline-none transition disabled:cursor-not-allowed disabled:opacity-70 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">
                        </x-field>
                        <x-field label="Alamat *" name="alamat">
                            <textarea name="alamat" rows="3" :disabled="!editing" required
                                class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink outline-none transition disabled:cursor-not-allowed disabled:opacity-70 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">{{ $karyawan->alamat }}</textarea>
                        </x-field>
                    </div>
                </div>
            </div>

            <div x-show="editing" x-cloak class="mt-6 flex items-center justify-end gap-3">
                <button type="button" @click="editing = false" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</button>
                <x-button variant="primary" size="md">Simpan perubahan</x-button>
            </div>
        </form>
    </div>

    <x-modal name="ubah-sandi" title="Ubah kata sandi" size="sm">
        <form method="POST" action="{{ route('editkodeloginkoki') }}" class="space-y-5">
            @csrf
            @method('PUT')
            <x-field label="Sandi saat ini" name="old_pw">
                <x-input type="password" name="old_pw" :required="true" />
            </x-field>
            <x-field label="Sandi baru" name="new_pw">
                <x-input type="password" name="new_pw" :required="true" />
            </x-field>
            <x-field label="Ulangi sandi baru" name="new_pw_conf">
                <x-input type="password" name="new_pw_conf" :required="true" />
            </x-field>
            <div class="flex items-center justify-end gap-3 border-t border-sand pt-4">
                <button type="button" @click="$dispatch('close-modal')" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</button>
                <x-button variant="primary" size="md">Ubah sandi</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.staff>
