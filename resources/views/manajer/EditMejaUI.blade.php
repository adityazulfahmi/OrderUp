<x-layouts.staff
    :title="'Ubah Meja ' . $meja->nomormeja"
    pageEyebrow="Manajer &middot; Meja"
    :pageTitle="'Ubah meja ' . $meja->nomormeja"
    pageLead="Kode masuk bersifat permanen dan hanya dapat diatur ulang oleh sistem."
>
    @if ($errors->any())
        <div class="mb-6"><x-alert variant="error"><ul class="list-disc pl-4 space-y-0.5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></x-alert></div>
    @endif

    <form method="POST" action="{{ route('editmeja_update', $meja->id_meja) }}" class="space-y-8">
        @csrf
        @method('PUT')

        <div class="surface p-6 md:p-8">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <x-field label="Nomor meja *" name="nomormeja">
                    <x-input name="nomormeja" :value="$meja->nomormeja" :required="true" />
                </x-field>

                <x-field label="Kode masuk" name="kodemasuk" hint="tidak dapat diubah">
                    <x-input name="kodemasuk" :value="$meja->kodemasuk" readonly />
                </x-field>

                <div class="md:col-span-2">
                    <x-field label="Deskripsi" name="deskripsi">
                        <textarea name="deskripsi" rows="3" required
                            class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink outline-none transition focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20">{{ $meja->deskripsi }}</textarea>
                    </x-field>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ url('/manajermeja') }}" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</a>
            <x-button variant="primary" size="md">Simpan perubahan</x-button>
        </div>
    </form>
</x-layouts.staff>
