@php
    $fmtRp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $statusMeta = [
        'Queued'   => ['label' => 'Menunggu', 'cls' => 'bg-ember/10 text-rust border-ember/40'],
        'Cooking'  => ['label' => 'Dimasak', 'cls' => 'bg-clay/15 text-rust border-clay/40'],
        'Done'     => ['label' => 'Selesai', 'cls' => 'bg-moss/10 text-moss border-moss/40'],
        'Delivered'=> ['label' => 'Diantar', 'cls' => 'bg-moss/10 text-moss border-moss/40'],
        'Canceled' => ['label' => 'Dibatalkan', 'cls' => 'bg-ink/5 text-ink-mute border-ink/10'],
    ];
@endphp

<x-layouts.customer title="Daftar Pesanan">
    <section>
        <div class="display-rule mb-3">— Sedang berjalan</div>
        <h1 class="font-display text-4xl font-medium leading-tight tracking-[-0.02em] md:text-5xl">Daftar <span class="italic text-terracotta-deep">pesanan Anda.</span></h1>

        @if (count($list_pesanan) <= 0)
            <div class="mt-10 rounded-xl border border-dashed border-sand bg-white/40 p-10 text-center">
                <p class="font-display text-2xl text-ink">Belum ada pesanan.</p>
                <p class="mt-2 text-sm text-ink-mute">Mulai dengan memilih menu dari halaman utama.</p>
                <a href="{{ url('/home') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.18em] text-rust hover:text-ink">Pilih menu &rarr;</a>
            </div>
        @else
            <div class="mt-10 divide-y divide-sand overflow-hidden rounded-xl border border-sand bg-white">
                @foreach ($list_pesanan as $pesanan)
                    @php
                        $menu = \App\Models\Menu::find($pesanan->id_menu);
                        $meta = $statusMeta[$pesanan->status] ?? ['label' => $pesanan->status, 'cls' => 'bg-ink/5 text-ink-soft border-ink/10'];
                    @endphp
                    <div class="flex flex-col gap-3 p-5 md:flex-row md:items-center md:justify-between">
                        <div class="flex items-center gap-4">
                            @if ($menu)
                                <div class="hidden h-16 w-16 shrink-0 overflow-hidden rounded-md border border-sand bg-cream-deep sm:block">
                                    <img src="{{ route('photo.menu', $menu->photoname) }}" alt="{{ $menu->name }}" class="h-full w-full object-cover">
                                </div>
                            @endif
                            <div>
                                <h3 class="font-display text-lg font-medium tracking-tight">{{ $menu->name ?? '—' }}</h3>
                                <p class="mt-0.5 text-xs uppercase tracking-[0.18em] text-ink-mute">{{ $pesanan->jumlah }} porsi</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] {{ $meta['cls'] }}">{{ $meta['label'] }}</span>

                            @if ($pesanan->status == 'Queued')
                                <button type="button" @click="$dispatch('open-modal', 'cancel-{{ $pesanan->id_pemesanan }}')"
                                    class="inline-flex items-center gap-1.5 rounded-md border border-sand bg-white px-3 py-2 text-xs font-semibold text-ink-soft transition hover:border-rust hover:text-rust">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3 w-3"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                                    Batal
                                </button>
                            @else
                                <button type="button" @click="$dispatch('open-modal', 'locked-{{ $pesanan->id_pemesanan }}')"
                                    class="inline-flex items-center gap-1.5 rounded-md border border-transparent bg-ink/5 px-3 py-2 text-xs font-semibold text-ink-mute">
                                    Tidak bisa dibatalkan
                                </button>
                            @endif
                        </div>
                    </div>

                    <x-modal name="cancel-{{ $pesanan->id_pemesanan }}" title="Batalkan pesanan?" :subtitle="'Menu: ' . ($menu->name ?? '—')" size="sm">
                        <form method="POST" action="{{ route('hapuspesanan') }}" class="space-y-5">
                            @csrf
                            <input type="hidden" name="id_pemesanan" value="{{ $pesanan->id_pemesanan }}">
                            <x-field label="Jumlah porsi yang dibatalkan" name="countcancel">
                                <x-input name="countcancel" :value="(string) $pesanan->jumlah" :required="true" />
                            </x-field>
                            <div class="flex items-center justify-end gap-3">
                                <button type="button" @click="$dispatch('close-modal')" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Kembali</button>
                                <x-button variant="primary" size="md">Batalkan</x-button>
                            </div>
                        </form>
                    </x-modal>

                    <x-modal name="locked-{{ $pesanan->id_pemesanan }}" title="Mohon maaf" size="sm">
                        <p class="text-sm leading-relaxed text-ink-soft">
                            Pesanan <strong>{{ $menu->name ?? '—' }}</strong> tidak dapat dibatalkan karena sudah dalam proses pembuatan.
                        </p>
                        <div class="mt-5 flex justify-end">
                            <x-button variant="ghost" size="md" @click="$dispatch('close-modal')" type="button">Mengerti</x-button>
                        </div>
                    </x-modal>
                @endforeach
            </div>
        @endif
    </section>
</x-layouts.customer>
