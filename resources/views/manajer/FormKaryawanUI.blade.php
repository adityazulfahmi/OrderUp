<x-layouts.staff
    :title="'Tambah ' . ucfirst($role)"
    pageEyebrow="Manajer &middot; Karyawan"
    :pageTitle="'Tambah ' . ucfirst($role) . ' baru'"
    pageLead="Tambah karyawan baru ke sistem. Sandi sementara akan dibuat otomatis dan dapat diubah oleh karyawan saat masuk pertama."
>
    @if ($errors->any())
        <div class="mb-6"><x-alert variant="error"><ul class="list-disc pl-4 space-y-0.5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert></div>
    @endif

    <form method="POST" action="{{ route('addkaryawan_store') }}" enctype="multipart/form-data" class="space-y-8" x-data="{
        pass: '',
        generate() {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let out = '';
            for (let i = 0; i < 8; i++) out += chars.charAt(Math.floor(Math.random() * chars.length));
            this.pass = out;
        },
        init() { this.generate(); },
    }">
        @csrf

        <input type="hidden" name="role" value="{{ $role }}">
        <input type="hidden" name="password" :value="pass">

        <div class="surface p-6 md:p-8">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <x-field label="Nama lengkap *" name="name">
                    <x-input name="name" placeholder="Nama karyawan" :required="true" :autofocus="true" />
                </x-field>

                <x-field label="Email *" name="email">
                    <x-input type="email" name="email" placeholder="nama@restoran.id" :required="true" />
                </x-field>

                <x-field label="Telepon *" name="telepon">
                    <x-input name="telepon" placeholder="081234567890" :required="true" />
                </x-field>

                <x-field label="Tanggal mulai bekerja *" name="tanggal_mulai">
                    <x-input type="date" name="tanggal_mulai" :required="true" />
                </x-field>

                <div class="md:col-span-2">
                    <x-field label="Alamat *" name="alamat">
                        <x-input name="alamat" placeholder="Alamat lengkap" :required="true" />
                    </x-field>
                </div>

                <div class="md:col-span-2">
                    <x-field label="Foto karyawan *" name="foto" hint="png / jpg">
                        <input type="file" name="foto" accept="image/*" required
                            class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink file:mr-3 file:rounded file:border-0 file:bg-ink file:px-3 file:py-1.5 file:text-xs file:font-semibold file:uppercase file:tracking-[0.14em] file:text-cream hover:file:bg-rust focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">
                    </x-field>
                </div>

                <div class="md:col-span-2 rounded-md border border-dashed border-ember/40 bg-ember/5 p-4 text-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <div class="text-[10px] font-semibold uppercase tracking-[0.2em] text-rust">Sandi sementara</div>
                            <div class="mt-1 font-mono text-lg tracking-widest text-ink" x-text="pass"></div>
                        </div>
                        <button type="button" @click="generate()" class="rounded-md bg-ink px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.16em] text-cream hover:bg-rust">Buat ulang</button>
                    </div>
                    <p class="mt-2 text-xs text-ink-mute">Berikan sandi ini kepada karyawan. Disarankan mengganti setelah masuk pertama kali.</p>
                </div>
            </div>

            <p class="mt-5 text-xs text-ink-mute">* wajib diisi</p>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ url('/manajerkaryawan') }}" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</a>
            <x-button variant="primary" size="md">Simpan karyawan</x-button>
        </div>
    </form>
</x-layouts.staff>
