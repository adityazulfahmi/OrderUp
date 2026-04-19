<x-layouts.staff
    :title="'Ubah ' . $karyawan->name"
    pageEyebrow="Manajer &middot; Karyawan"
    :pageTitle="'Ubah ' . $karyawan->role . ': ' . $karyawan->name"
>
    @if ($errors->any())
        <div class="mb-6"><x-alert variant="error"><ul class="list-disc pl-4 space-y-0.5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert></div>
    @endif

    <form method="POST" action="{{ route('editkaryawan_update', $karyawan->id_karyawan) }}" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        <input type="hidden" name="role" value="{{ $karyawan->role }}">

        <div class="surface p-6 md:p-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-[1fr_1.5fr]">
                <div>
                    <div class="display-rule mb-3">— Foto saat ini</div>
                    <div class="aspect-square overflow-hidden rounded-xl border border-sand bg-cream-deep">
                        <img src="{{ route('photo.karyawan', $karyawan->photoname) }}" alt="{{ $karyawan->name }}" class="h-full w-full object-cover">
                    </div>
                    <x-field label="Ganti foto" name="foto" class="mt-5" hint="kosongkan untuk tetap">
                        <input type="file" name="foto" accept="image/*"
                            class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink file:mr-3 file:rounded file:border-0 file:bg-ink file:px-3 file:py-1.5 file:text-xs file:font-semibold file:uppercase file:tracking-[0.14em] file:text-cream hover:file:bg-rust focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">
                    </x-field>
                </div>

                <div class="space-y-5">
                    <x-field label="Nama *" name="name">
                        <x-input name="name" :value="$karyawan->name" :required="true" />
                    </x-field>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-field label="Email *" name="email">
                            <x-input type="email" name="email" :value="$karyawan->email" :required="true" />
                        </x-field>
                        <x-field label="Telepon *" name="telepon">
                            <x-input name="telepon" :value="$karyawan->telepon" :required="true" />
                        </x-field>
                    </div>

                    <x-field label="Alamat *" name="alamat">
                        <x-input name="alamat" :value="$karyawan->alamat" :required="true" />
                    </x-field>

                    <x-field label="Tanggal mulai *" name="tanggal_mulai">
                        <x-input type="date" name="tanggal_mulai" :value="$karyawan->tanggal_mulai" :required="true" />
                    </x-field>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ url('/manajerkaryawan') }}" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</a>
            <x-button variant="primary" size="md">Simpan perubahan</x-button>
        </div>
    </form>
</x-layouts.staff>
