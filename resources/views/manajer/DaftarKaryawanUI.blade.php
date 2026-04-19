<x-layouts.staff
    :title="'Daftar ' . ucfirst($role)"
    pageEyebrow="Manajer &middot; Karyawan"
    :pageTitle="'Daftar ' . ucfirst($role)"
    pageLead="Data karyawan restoran. Klik kartu untuk melihat detail atau melakukan tindakan."
>
    <x-slot:actions>
        <a href="{{ url('/addpelayan') }}" class="inline-flex items-center gap-2 rounded-md border border-sand bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-ink-soft transition hover:border-terracotta hover:text-rust">+ Pelayan</a>
        <a href="{{ url('/addkoki') }}" class="inline-flex items-center gap-2 rounded-md bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-cream transition hover:bg-rust">+ Koki</a>
    </x-slot:actions>

    <div class="flex flex-wrap items-center gap-2 rounded-xl border border-sand bg-white/60 p-2">
        @foreach (['pelayan' => 'Pelayan', 'koki' => 'Koki'] as $slug => $label)
            @php $active = $role === $slug; @endphp
            <a href="{{ url('/manajerkaryawan/' . $slug) }}"
               class="rounded-md px-4 py-2 text-xs font-semibold uppercase tracking-[0.14em] transition {{ $active ? 'bg-ink text-cream' : 'text-ink-soft hover:bg-cream-deep' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if (count($daftar_karyawan) === 0)
        <div class="mt-8 rounded-xl border border-dashed border-sand bg-white/40 p-10 text-center">
            <p class="font-display text-2xl text-ink">Belum ada {{ $role }} terdaftar.</p>
            <a href="{{ url('/add' . $role) }}" class="mt-4 inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.18em] text-rust hover:text-ink">Tambah {{ $role }} pertama &rarr;</a>
        </div>
    @else
        <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($daftar_karyawan as $karyawan)
                <button type="button" @click="$dispatch('open-modal', 'karyawan-{{ $karyawan->id_karyawan }}')"
                    class="group flex flex-col overflow-hidden rounded-xl border border-sand bg-white text-left shadow-[0_4px_20px_-14px_rgba(26,20,16,0.2)] transition hover:-translate-y-1 hover:shadow-[0_14px_36px_-14px_rgba(212,91,52,0.3)]">
                    <div class="relative aspect-square overflow-hidden bg-cream-deep">
                        <img src="{{ route('photo.karyawan', $karyawan->photoname) }}" alt="{{ $karyawan->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    </div>
                    <div class="flex items-center justify-between p-4">
                        <h3 class="font-display text-base font-medium tracking-tight">{{ $karyawan->name }}</h3>
                        <span class="text-xs text-ink-mute transition group-hover:translate-x-1 group-hover:text-ink">→</span>
                    </div>
                </button>

                <x-modal name="karyawan-{{ $karyawan->id_karyawan }}" size="lg">
                    <div class="-m-6">
                        <div class="grid gap-0 md:grid-cols-[1fr_1.2fr]">
                            <div class="aspect-square overflow-hidden bg-cream-deep">
                                <img src="{{ route('photo.karyawan', $karyawan->photoname) }}" alt="{{ $karyawan->name }}" class="h-full w-full object-cover">
                            </div>
                            <div class="flex flex-col p-6">
                                <div class="display-rule mb-3">— {{ ucfirst($karyawan->role) }}</div>
                                <h3 class="font-display text-3xl font-medium tracking-tight">{{ $karyawan->name }}</h3>

                                <dl class="mt-5 space-y-3 text-sm">
                                    @if (!empty($karyawan->email))<div class="flex items-start gap-3"><dt class="w-24 shrink-0 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-mute">Email</dt><dd class="flex-1 text-ink">{{ $karyawan->email }}</dd></div>@endif
                                    @if (!empty($karyawan->telepon))<div class="flex items-start gap-3"><dt class="w-24 shrink-0 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-mute">Telepon</dt><dd class="flex-1 text-ink">{{ $karyawan->telepon }}</dd></div>@endif
                                    @if (!empty($karyawan->alamat))<div class="flex items-start gap-3"><dt class="w-24 shrink-0 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-mute">Alamat</dt><dd class="flex-1 text-ink">{{ $karyawan->alamat }}</dd></div>@endif
                                    @if (!empty($karyawan->tanggal_mulai) && $karyawan->tanggal_mulai !== '0000-00-00')<div class="flex items-start gap-3"><dt class="w-24 shrink-0 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-mute">Sejak</dt><dd class="flex-1 text-ink">{{ $karyawan->tanggal_mulai }}</dd></div>@endif
                                </dl>

                                <div class="mt-auto flex items-center justify-end gap-2 border-t border-sand pt-5">
                                    <x-button variant="ghost" size="sm" :href="url('editkaryawan/' . $karyawan->id_karyawan)">Edit</x-button>
                                    <button type="button" @click="$dispatch('close-modal'); setTimeout(() => $dispatch('open-modal', 'delete-karyawan-{{ $karyawan->id_karyawan }}'), 250)"
                                        class="inline-flex items-center rounded-md border border-rust/30 bg-rust/5 px-3 py-1.5 text-xs font-semibold uppercase tracking-[0.14em] text-rust transition hover:bg-rust hover:text-cream">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </x-modal>

                <x-modal name="delete-karyawan-{{ $karyawan->id_karyawan }}" title="Hapus karyawan?" :subtitle="$karyawan->name" size="sm">
                    <p class="text-sm text-ink-soft">Yakin ingin menghapus <strong>{{ $karyawan->name }}</strong> sebagai {{ $karyawan->role }}? Akun dan akses dashboard akan dicabut.</p>
                    <div class="mt-5 flex items-center justify-end gap-3">
                        <button type="button" @click="$dispatch('close-modal')" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</button>
                        <x-button variant="primary" size="md" :href="url('deletekaryawan/' . $karyawan->id_karyawan)">Hapus permanen</x-button>
                    </div>
                </x-modal>
            @endforeach
        </div>
    @endif
</x-layouts.staff>
