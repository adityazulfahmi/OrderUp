@php
    $statusMeta = [
        'Queued'     => ['label' => 'Menunggu', 'next' => 'process', 'cls' => 'bg-ember/15 text-rust border-ember/40'],
        'On Process' => ['label' => 'Dimasak', 'next' => 'done', 'cls' => 'bg-clay/20 text-rust border-clay/40'],
        'Done'       => ['label' => 'Selesai', 'next' => null, 'cls' => 'bg-moss/15 text-moss border-moss/40'],
    ];
@endphp

<x-layouts.staff
    title="Daftar Pesanan"
    pageEyebrow="Koki &middot; Dapur"
    pageTitle="Antrian pesanan"
    pageLead="Setiap kartu satu pesanan. Klik tombol status untuk memindahkan pesanan ke tahap berikutnya."
>
    @if (count($pemesanan) === 0)
        <div class="rounded-xl border border-dashed border-sand bg-white/40 p-10 text-center">
            <p class="font-display text-2xl text-ink">Tidak ada pesanan.</p>
            <p class="mt-2 text-sm text-ink-mute">Halaman ini akan terisi ketika tamu mulai memesan.</p>
        </div>
    @else
        <div class="space-y-5">
            @foreach ($pemesanan as $p)
                @php
                    $meja = \App\Models\Meja::find($p->id_meja);
                    $menu = \App\Models\Menu::find($p->id_menu);
                    $meta = $statusMeta[$p->status] ?? ['label' => $p->status, 'next' => null, 'cls' => 'bg-ink/5 text-ink-soft border-ink/10'];
                @endphp
                <article class="rounded-xl border border-sand bg-white p-5 shadow-[0_4px_20px_-14px_rgba(26,20,16,0.15)] md:p-6">
                    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                        <div class="flex items-start gap-4">
                            <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-xl bg-ink text-cream">
                                <div class="text-[9px] font-semibold uppercase tracking-[0.22em] text-ember">Meja</div>
                                <div class="font-display text-xl font-semibold">{{ $meja->nomormeja ?? '—' }}</div>
                            </div>
                            <div>
                                <h3 class="font-display text-xl font-medium tracking-tight">{{ $menu->name ?? '—' }}</h3>
                                <p class="mt-1 text-xs uppercase tracking-[0.18em] text-ink-mute">{{ $p->jumlah }} porsi</p>
                                @if (!empty($p->keterangan))
                                    <p class="mt-2 max-w-md text-sm italic text-ink-soft">"{{ $p->keterangan }}"</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col items-start gap-3 md:items-end">
                            <span class="inline-flex items-center rounded-full border px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] {{ $meta['cls'] }}">{{ $meta['label'] }}</span>
                            <div class="flex overflow-hidden rounded-md border border-sand">
                                <a href="{{ url('/changestatus/waiting/' . $p->id_pemesanan) }}"
                                    class="px-4 py-2 text-xs font-semibold uppercase tracking-[0.14em] transition {{ $p->status === 'Queued' ? 'bg-ink text-cream' : 'bg-white text-ink-soft hover:bg-cream-deep' }}">Menunggu</a>
                                <a href="{{ url('/changestatus/process/' . $p->id_pemesanan) }}"
                                    class="border-x border-sand px-4 py-2 text-xs font-semibold uppercase tracking-[0.14em] transition {{ $p->status === 'On Process' ? 'bg-terracotta text-cream' : 'bg-white text-ink-soft hover:bg-cream-deep' }}">Dimasak</a>
                                <a href="{{ url('/changestatus/done/' . $p->id_pemesanan) }}"
                                    class="px-4 py-2 text-xs font-semibold uppercase tracking-[0.14em] transition {{ $p->status === 'Done' ? 'bg-moss text-cream' : 'bg-white text-ink-soft hover:bg-cream-deep' }}">Selesai</a>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</x-layouts.staff>
