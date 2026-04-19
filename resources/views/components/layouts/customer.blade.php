@props(['title' => 'OrderUp', 'tableCode' => null])

<!DOCTYPE html>
<html lang="id" class="antialiased">
<x-head :title="$title" />
<body class="min-h-screen bg-cream font-sans text-ink">

<div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10">
    <div class="absolute -top-40 -left-20 h-[28rem] w-[28rem] rounded-full bg-terracotta/15 blur-3xl"></div>
    <div class="absolute -bottom-40 -right-24 h-[26rem] w-[26rem] rounded-full bg-ember/12 blur-[120px]"></div>
</div>
<div class="grain pointer-events-none fixed inset-0 -z-10" aria-hidden="true"></div>

<div x-data="{ nav: false }">

    {{-- Top bar --}}
    <header class="sticky top-0 z-30 border-b border-sand/70 bg-cream/90 backdrop-blur">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-5 py-4">
            <div class="flex items-center gap-3">
                <button type="button" @click="nav = !nav" class="rounded-full border border-sand bg-white p-2 text-ink-soft transition hover:border-ink hover:text-ink lg:hidden" aria-label="Menu">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
                </button>
                <a href="{{ url('/home') }}" class="flex items-center gap-2">
                    <x-brand-mark size="sm" />
                    <span class="font-display text-lg font-semibold tracking-tight">OrderUp</span>
                </a>
            </div>

            <nav class="hidden items-center gap-6 text-sm font-medium text-ink-soft lg:flex">
                <a href="{{ url('/listpesanan') }}" class="transition hover:text-ink">Daftar Pesanan</a>
                <a href="{{ url('/pembayaran') }}" class="transition hover:text-ink">Pembayaran</a>
                <a href="{{ url('/tutorial') }}" class="transition hover:text-ink">Cara Penggunaan</a>
            </nav>

            <button
                type="button"
                @click="$dispatch('open-modal', 'panggil-pelayan')"
                class="group inline-flex items-center gap-2 rounded-full bg-ink px-4 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-cream shadow-[0_4px_14px_-4px_rgba(26,20,16,0.4)] transition hover:bg-rust"
            >
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M15 17h5l-1.4-1.4A7 7 0 0 0 17 11V9a5 5 0 0 0-10 0v2a7 7 0 0 0-1.6 4.6L4 17h5"/><path d="M9 17a3 3 0 0 0 6 0"/></svg>
                <span class="hidden sm:inline">Panggil pelayan</span>
                <span class="sm:hidden">Panggil</span>
            </button>
        </div>

        {{-- Mobile nav drawer --}}
        <div x-show="nav" x-cloak x-transition class="border-t border-sand bg-cream lg:hidden">
            <nav class="mx-auto flex max-w-5xl flex-col divide-y divide-sand/60 px-5">
                <a href="{{ url('/listpesanan') }}" class="flex items-center justify-between py-3 text-sm font-medium">Daftar Pesanan <span>&rarr;</span></a>
                <a href="{{ url('/pembayaran') }}" class="flex items-center justify-between py-3 text-sm font-medium">Pembayaran <span>&rarr;</span></a>
                <a href="{{ url('/tutorial') }}" class="flex items-center justify-between py-3 text-sm font-medium">Cara Penggunaan <span>&rarr;</span></a>
            </nav>
        </div>
    </header>

    @if (isset($hero))
        <section class="relative">
            {{ $hero }}
        </section>
    @endif

    <main class="mx-auto max-w-5xl px-5 py-10 md:py-14">
        @if (session('message'))
            <div class="mb-8 animate-[fade_0.6s_both]">
                <x-alert variant="{{ session('alert-class') === 'alert-danger' ? 'error' : (session('alert-class') === 'alert-success' ? 'success' : 'info') }}">
                    {{ session('message') }}
                </x-alert>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="mx-auto max-w-5xl px-5 pb-12 pt-8">
        <div class="flex flex-col items-center justify-between gap-4 border-t border-sand pt-6 text-xs uppercase tracking-[0.2em] text-ink-mute md:flex-row">
            <a href="{{ url('/home') }}" class="inline-flex items-center gap-2 text-ink transition hover:text-rust">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4"><path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd"/></svg>
                Kembali ke menu
            </a>
            <span>© {{ date('Y') }} OrderUp &middot; Jakarta</span>
        </div>
    </footer>

</div>

{{-- Call waiter modal --}}
<x-modal name="panggil-pelayan" title="Butuh bantuan?" subtitle="Kami akan segera ke meja Anda.">
    <form method="POST" action="{{ route('addpemanggilan') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="id_meja" value="1">
        <x-field label="Apa yang Anda butuhkan?" name="deskripsi" hint="opsional">
            <textarea name="deskripsi" rows="4" placeholder="Mohon tambahkan tisu, sendok cadangan, dll."
                class="block w-full rounded-md border border-sand bg-cream-deep/40 px-4 py-3 text-sm text-ink outline-none transition placeholder:text-ink-mute/70 focus:border-terracotta focus:bg-white focus:ring-2 focus:ring-terracotta/20"></textarea>
        </x-field>
        <div class="flex items-center justify-end gap-3">
            <button type="button" @click="$dispatch('close-modal')" class="text-sm font-semibold uppercase tracking-[0.14em] text-ink-mute transition hover:text-ink">Batal</button>
            <x-button variant="ember" size="md">Panggil</x-button>
        </div>
    </form>
</x-modal>

</body>
</html>
