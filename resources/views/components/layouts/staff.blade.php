@props(['title' => 'Dashboard', 'pageTitle' => null, 'pageEyebrow' => null, 'pageLead' => null])

@php
    $role = optional(auth()->user())->role ?? 'Staf';
    $name = optional(auth()->user())->name ?? 'Tamu';
    $roleColor = [
        'Manajer' => 'bg-terracotta/15 text-rust border-terracotta/30',
        'Koki'    => 'bg-moss/15 text-moss border-moss/30',
        'Pelayan' => 'bg-clay/15 text-rust border-clay/40',
    ][$role] ?? 'bg-ink/10 text-ink-soft border-ink/10';
@endphp

<!DOCTYPE html>
<html lang="id" class="antialiased">
<x-head :title="$title" />
<body class="min-h-screen bg-cream font-sans text-ink" x-data="{ nav: false }">

<div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10">
    <div class="absolute -top-40 -left-24 h-[28rem] w-[28rem] rounded-full bg-terracotta/10 blur-3xl"></div>
    <div class="absolute -bottom-40 -right-24 h-[26rem] w-[26rem] rounded-full bg-ember/10 blur-[120px]"></div>
</div>
<div class="grain pointer-events-none fixed inset-0 -z-10" aria-hidden="true"></div>

{{-- Top bar (mobile + compact info) --}}
<header class="sticky top-0 z-30 border-b border-sand/80 bg-cream/90 backdrop-blur">
    <div class="mx-auto flex max-w-[1400px] items-center justify-between gap-4 px-5 py-3">
        <div class="flex items-center gap-3">
            <button type="button" @click="nav = !nav" class="rounded-md border border-sand bg-white p-2 text-ink-soft transition hover:border-ink hover:text-ink lg:hidden" aria-label="Menu">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            </button>
            <div class="flex items-center gap-2.5">
                <x-brand-mark size="sm" />
                <div class="flex flex-col leading-none">
                    <span class="font-display text-base font-semibold tracking-tight">OrderUp</span>
                    <span class="mt-0.5 text-[9px] uppercase tracking-[0.22em] text-ink-mute">Restaurant OS</span>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="hidden text-right md:block">
                <div class="text-xs uppercase tracking-[0.18em] text-ink-mute">Selamat datang</div>
                <div class="font-display text-sm font-medium">{{ $name }}</div>
            </div>
            <span class="inline-flex items-center rounded-full border px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.18em] {{ $roleColor }}">{{ $role }}</span>
            <a href="{{ route('customer.logout') }}" class="rounded-md border border-sand bg-white px-3 py-2 text-xs font-semibold text-ink-soft transition hover:border-rust hover:text-rust">Keluar</a>
        </div>
    </div>
</header>

<div class="mx-auto flex max-w-[1400px] gap-0 px-0 lg:gap-8 lg:px-6 lg:py-6">

    {{-- Sidebar --}}
    <aside
        x-show="nav || window.innerWidth >= 1024"
        x-cloak
        class="fixed inset-y-0 left-0 z-40 w-72 border-r border-sand bg-cream/95 backdrop-blur transition lg:sticky lg:top-20 lg:z-0 lg:h-[calc(100vh-5rem)] lg:w-64 lg:shrink-0 lg:rounded-xl lg:border lg:bg-white/60"
        @keydown.escape.window="nav = false"
    >
        <div class="flex h-full flex-col">
            <div class="flex items-center justify-between border-b border-sand px-5 py-4 lg:hidden">
                <span class="font-display text-lg font-semibold">Navigasi</span>
                <button type="button" @click="nav = false" class="rounded-full p-1.5 hover:bg-ink/5" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5"><path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"/></svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-4 py-5">
                @if ($role === 'Manajer')
                    <x-staff-nav-group label="Akun" :links="[
                        ['href' => url('/editprofil'), 'icon' => 'user', 'label' => 'Profil Saya'],
                    ]" />
                    <x-staff-nav-group label="Menu" :links="[
                        ['href' => url('/manajermenu/utama'), 'icon' => 'list', 'label' => 'Daftar Menu'],
                        ['href' => url('/addmenu'), 'icon' => 'plus', 'label' => 'Tambah Menu'],
                        ['href' => url('/addmenupromosi'), 'icon' => 'spark', 'label' => 'Menu Promosi'],
                    ]" />
                    <x-staff-nav-group label="Karyawan" :links="[
                        ['href' => url('/manajerkaryawan'), 'icon' => 'users', 'label' => 'Daftar Karyawan'],
                        ['href' => url('/addpelayan'), 'icon' => 'plus', 'label' => 'Tambah Pelayan'],
                        ['href' => url('/addkoki'), 'icon' => 'plus', 'label' => 'Tambah Koki'],
                    ]" />
                    <x-staff-nav-group label="Meja" :links="[
                        ['href' => url('/manajermeja'), 'icon' => 'table', 'label' => 'Daftar Meja'],
                        ['href' => url('/addmeja'), 'icon' => 'plus', 'label' => 'Tambah Meja'],
                    ]" />
                    <x-staff-nav-group label="Statistik" :links="[
                        ['href' => url('/rangkumanstatistik'), 'icon' => 'chart', 'label' => 'Rangkuman'],
                        ['href' => url('/statistikbulanan/now'), 'icon' => 'calendar', 'label' => 'Bulanan'],
                        ['href' => url('/statistikmingguan/now'), 'icon' => 'calendar', 'label' => 'Mingguan'],
                    ]" />
                    <x-staff-nav-group label="Ulasan" :links="[
                        ['href' => url('/ulasanlayanan'), 'icon' => 'star', 'label' => 'Ulasan Layanan'],
                    ]" />
                @elseif ($role === 'Koki')
                    <x-staff-nav-group label="Akun" :links="[
                        ['href' => url('/editprofil'), 'icon' => 'user', 'label' => 'Profil Saya'],
                    ]" />
                    <x-staff-nav-group label="Dapur" :links="[
                        ['href' => url('/daftarpesanan'), 'icon' => 'list', 'label' => 'Daftar Pesanan'],
                        ['href' => url('/statusmenu/utama'), 'icon' => 'pan', 'label' => 'Status Menu'],
                    ]" />
                @elseif ($role === 'Pelayan')
                    <x-staff-nav-group label="Akun" :links="[
                        ['href' => url('/editprofil'), 'icon' => 'user', 'label' => 'Profil Saya'],
                    ]" />
                    <x-staff-nav-group label="Lantai" :links="[
                        ['href' => url('/listpemanggilan'), 'icon' => 'bell', 'label' => 'Panggilan Meja'],
                        ['href' => url('/daftarpesanan'), 'icon' => 'list', 'label' => 'Daftar Pesanan'],
                    ]" />
                @endif
            </nav>

            <div class="border-t border-sand px-5 py-4">
                <a href="{{ route('customer.logout') }}" class="flex items-center gap-3 rounded-md bg-ink/5 px-3 py-2.5 text-sm font-semibold text-ink-soft transition hover:bg-ink hover:text-cream">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                    <span>Keluar sesi</span>
                </a>
            </div>
        </div>
    </aside>

    {{-- Backdrop for mobile sidebar --}}
    <div x-show="nav" x-cloak @click="nav = false" class="fixed inset-0 z-30 bg-ink/40 backdrop-blur-sm lg:hidden" x-transition.opacity></div>

    <main class="flex-1 px-5 py-6 lg:px-0 lg:py-0">
        @if (session('message'))
            <div class="mb-6">
                <x-alert variant="{{ session('alert-class') === 'alert-danger' ? 'error' : (session('alert-class') === 'alert-success' ? 'success' : 'info') }}">
                    {{ session('message') }}
                </x-alert>
            </div>
        @endif

        @if ($pageTitle || $pageEyebrow || $pageLead)
            <header class="mb-8 flex flex-col items-start justify-between gap-4 border-b border-sand pb-6 md:flex-row md:items-end">
                <div>
                    @if ($pageEyebrow)
                        <div class="display-rule mb-3">— {!! $pageEyebrow !!}</div>
                    @endif
                    @if ($pageTitle)
                        <h1 class="font-display text-3xl font-medium leading-tight tracking-tight md:text-4xl">{{ $pageTitle }}</h1>
                    @endif
                    @if ($pageLead)
                        <p class="mt-2 max-w-2xl text-sm text-ink-soft">{{ $pageLead }}</p>
                    @endif
                </div>
                @if (isset($actions))
                    <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
                @endif
            </header>
        @endif

        {{ $slot }}
    </main>
</div>

</body>
</html>
