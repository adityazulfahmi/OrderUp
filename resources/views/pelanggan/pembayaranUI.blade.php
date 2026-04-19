@php
    $fmtRp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $total = 0;
@endphp

<x-layouts.customer title="Pembayaran">
    <section>
        <div class="display-rule mb-3">— Meja Anda</div>
        <h1 class="font-display text-4xl font-medium leading-tight tracking-[-0.02em] md:text-5xl">Tagihan <span class="italic text-terracotta-deep">hari ini.</span></h1>

        @if (count($list_pesanan) <= 0)
            <div class="mt-10 rounded-xl border border-dashed border-sand bg-white/40 p-10 text-center">
                <p class="font-display text-2xl text-ink">Belum ada tagihan.</p>
                <p class="mt-2 text-sm text-ink-mute">Silakan memesan terlebih dahulu sebelum membayar.</p>
                <div class="mt-6 flex items-center justify-center gap-3">
                    <a href="{{ url('/home') }}" class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.18em] text-rust hover:text-ink">Pilih menu &rarr;</a>
                    <span class="text-ink-mute">&middot;</span>
                    <a href="{{ route('customer.logout') }}" class="inline-flex items-center gap-2 text-sm font-semibold uppercase tracking-[0.18em] text-ink-mute hover:text-ink">Keluar meja</a>
                </div>
            </div>
        @else
            <div class="mt-10 overflow-hidden rounded-xl border border-sand bg-white">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-sand bg-cream-deep/60 text-[10px] uppercase tracking-[0.2em] text-ink-mute">
                            <th class="px-5 py-3 text-left font-semibold">Menu</th>
                            <th class="px-5 py-3 text-right font-semibold">Harga satuan</th>
                            <th class="px-5 py-3 text-right font-semibold">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sand">
                        @foreach ($list_pesanan as $pesanan)
                            @php
                                $menu = \App\Models\Menu::find($pesanan->id_menu);
                                $subtotal = $menu->harga * $pesanan->jumlah;
                                $total += $subtotal;
                            @endphp
                            <tr>
                                <td class="px-5 py-4">
                                    <div class="font-display text-base font-medium">{{ $menu->name ?? '—' }}</div>
                                    <div class="mt-0.5 text-xs uppercase tracking-[0.18em] text-ink-mute">{{ $pesanan->jumlah }} porsi</div>
                                </td>
                                <td class="px-5 py-4 text-right text-ink-soft">{{ $fmtRp($menu->harga) }}</td>
                                <td class="px-5 py-4 text-right font-display text-base font-semibold">{{ $fmtRp($subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-ink text-cream">
                            <th class="px-5 py-5 text-left text-[10px] font-semibold uppercase tracking-[0.22em]">Total</th>
                            <th class="px-5 py-5"></th>
                            <th class="px-5 py-5 text-right font-display text-2xl font-semibold">{{ $fmtRp($total) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <section class="mt-10">
                <div class="display-rule mb-3">— Metode pembayaran</div>
                <h2 class="font-display text-2xl font-medium tracking-tight md:text-3xl">Pilih cara bayar.</h2>

                <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                    <button type="button" @click="$dispatch('open-modal', 'bayar-tunai')"
                        class="group flex items-start gap-4 rounded-xl border border-sand bg-white p-5 text-left transition hover:-translate-y-0.5 hover:border-terracotta hover:shadow-[0_12px_30px_-14px_rgba(212,91,52,0.35)]">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-cream-deep text-rust">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6"><rect x="3" y="7" width="18" height="12" rx="2"/><circle cx="12" cy="13" r="2"/><path d="M6 10h.01M18 16h.01"/></svg>
                        </span>
                        <div class="flex-1">
                            <h3 class="font-display text-lg font-medium">Tunai</h3>
                            <p class="mt-1 text-xs text-ink-mute">Bayar dengan uang kertas / koin.</p>
                        </div>
                        <span class="text-ink-mute transition group-hover:translate-x-1 group-hover:text-ink">→</span>
                    </button>

                    <a href="{{ url('debit') }}"
                        class="group flex items-start gap-4 rounded-xl border border-sand bg-white p-5 text-left transition hover:-translate-y-0.5 hover:border-terracotta hover:shadow-[0_12px_30px_-14px_rgba(212,91,52,0.35)]">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-cream-deep text-rust">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18"/><path d="M7 15h4"/></svg>
                        </span>
                        <div class="flex-1">
                            <h3 class="font-display text-lg font-medium">Debit</h3>
                            <p class="mt-1 text-xs text-ink-mute">Kartu debit bank Anda.</p>
                        </div>
                        <span class="text-ink-mute transition group-hover:translate-x-1 group-hover:text-ink">→</span>
                    </a>

                    <a href="{{ url('kredit') }}"
                        class="group flex items-start gap-4 rounded-xl border border-sand bg-white p-5 text-left transition hover:-translate-y-0.5 hover:border-terracotta hover:shadow-[0_12px_30px_-14px_rgba(212,91,52,0.35)]">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-cream-deep text-rust">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18"/></svg>
                        </span>
                        <div class="flex-1">
                            <h3 class="font-display text-lg font-medium">Kredit</h3>
                            <p class="mt-1 text-xs text-ink-mute">Visa, Mastercard, dll.</p>
                        </div>
                        <span class="text-ink-mute transition group-hover:translate-x-1 group-hover:text-ink">→</span>
                    </a>
                </div>
            </section>

            <x-modal name="bayar-tunai" title="Bayar tunai" subtitle="Masukkan nominal uang yang Anda serahkan." size="sm">
                <form method="POST" action="{{ route('bayar') }}" class="space-y-5">
                    @csrf
                    <x-field label="Nominal (Rp)" name="nominal" hint="pecahan atau uang pas">
                        <x-input name="nominal" type="number" placeholder="100000" :required="true" />
                    </x-field>
                    <div class="flex items-center justify-end gap-3">
                        <button type="button" @click="$dispatch('close-modal')" class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-mute hover:text-ink">Batal</button>
                        <x-button variant="ember" size="md">Bayar sekarang</x-button>
                    </div>
                </form>
            </x-modal>
        @endif
    </section>
</x-layouts.customer>
