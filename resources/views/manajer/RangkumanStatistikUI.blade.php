@php
    $fmtRp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $maxPenjualan = collect($bulans)->max('jumlah') ?: 1;
    $totalPenjualan = collect($bulans)->sum('jumlah');
@endphp

<x-layouts.staff
    title="Rangkuman Statistik"
    pageEyebrow="Manajer &middot; Statistik"
    pageTitle="Rangkuman penjualan"
    pageLead="Total pendapatan bulanan dari seluruh transaksi restoran."
>
    <x-slot:actions>
        <a href="{{ url('/statistikbulanan/now') }}" class="inline-flex items-center gap-2 rounded-md border border-sand bg-white px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-ink-soft hover:border-terracotta hover:text-rust">Detail bulanan</a>
        <a href="{{ url('/statistikmingguan/now') }}" class="inline-flex items-center gap-2 rounded-md bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-[0.16em] text-cream hover:bg-rust">Detail mingguan</a>
    </x-slot:actions>

    <div class="grid gap-6 md:grid-cols-3">
        <div class="rounded-xl border border-sand bg-ink p-6 text-cream md:col-span-2">
            <div class="text-[10px] font-semibold uppercase tracking-[0.22em] text-ember">Total keseluruhan</div>
            <div class="mt-2 font-display text-5xl font-semibold tracking-tight">{{ $fmtRp($totalPenjualan) }}</div>
            <p class="mt-3 text-sm text-cream/70">Akumulasi pendapatan dari semua bulan yang tercatat.</p>
        </div>
        <div class="rounded-xl border border-sand bg-white p-6">
            <div class="text-[10px] font-semibold uppercase tracking-[0.22em] text-ink-mute">Periode</div>
            <div class="mt-2 font-display text-4xl font-semibold tracking-tight">{{ count($bulans) }}</div>
            <p class="mt-3 text-sm text-ink-mute">bulan tercatat</p>
        </div>
    </div>

    <section class="mt-10 rounded-xl border border-sand bg-white">
        <header class="flex items-center justify-between border-b border-sand px-5 py-4">
            <h2 class="font-display text-lg font-medium tracking-tight">Per bulan</h2>
            <span class="text-[10px] uppercase tracking-[0.22em] text-ink-mute">{{ count($bulans) }} entri</span>
        </header>
        <ul class="divide-y divide-sand">
            @foreach ($bulans as $bulan)
                @php $pct = $maxPenjualan > 0 ? ($bulan['jumlah'] / $maxPenjualan) * 100 : 0; @endphp
                <li class="px-5 py-4">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-baseline gap-3">
                            <span class="font-display text-xl font-medium text-ink">{{ $bulan['nama'] }}</span>
                            <span class="text-xs uppercase tracking-[0.18em] text-ink-mute">{{ $bulan['tahun'] }}</span>
                        </div>
                        <span class="font-display text-lg font-semibold text-ink">{{ $fmtRp($bulan['jumlah']) }}</span>
                    </div>
                    <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-cream-deep">
                        <div class="h-full rounded-full bg-gradient-to-r from-terracotta to-ember" style="width: {{ $pct }}%"></div>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
</x-layouts.staff>
