@php
    $iconMail = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>';
    $iconLock = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 018 0v4"/></svg>';
@endphp

<x-layouts.auth
    title="Masuk Staf"
    eyebrow="Staf &middot; Akses Dapur &amp; Lantai"
    heading='Pagi dini<br><span class="italic text-terracotta-deep">hingga tutup meja.</span>'
    tagline="Dashboard untuk manajer, koki, dan pelayan. Semua mesin restoran dalam satu pintu."
>
    <x-slot:formEyebrow>Staf Only</x-slot:formEyebrow>
    <x-slot:formTitle>Masuk dengan akun staf Anda.</x-slot:formTitle>
    <x-slot:formSubtitle>Kredensial diberikan oleh manajer restoran.</x-slot:formSubtitle>

    @if ($errors->any())
        <x-alert variant="error" class="mb-6">
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <form method="POST" action="{{ url('/auth/login') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="isKaryawan" value="true">

        <x-field label="Email" name="email">
            <x-input
                type="email"
                name="email"
                placeholder="nama@restoran.id"
                autocomplete="email"
                :autofocus="true"
                :required="true"
                :icon="$iconMail"
            />
        </x-field>

        <x-field label="Kata sandi" name="password">
            <x-input
                type="password"
                name="password"
                placeholder="••••••••"
                autocomplete="current-password"
                :required="true"
                :icon="$iconLock"
            />
        </x-field>

        <div class="flex items-center justify-between pt-1">
            <label class="inline-flex cursor-pointer select-none items-center gap-2 text-xs text-ink-soft">
                <input type="checkbox" name="remember" value="1" class="peer sr-only">
                <span class="relative h-4 w-8 rounded-full bg-sand transition peer-checked:bg-terracotta">
                    <span class="absolute left-0.5 top-0.5 h-3 w-3 rounded-full bg-white transition peer-checked:translate-x-4"></span>
                </span>
                <span class="font-medium uppercase tracking-[0.14em]">Ingat saya</span>
            </label>
            <a href="{{ url('/password/email') }}" class="text-xs font-semibold uppercase tracking-[0.14em] text-rust transition hover:text-ink">Lupa sandi?</a>
        </div>

        <x-button variant="primary" size="lg" class="w-full">
            <span>Masuk dashboard</span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 transition-transform group-hover:translate-x-1">
                <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/>
            </svg>
        </x-button>
    </form>

    <div class="mt-8 flex items-center justify-between border-t border-sand pt-6 text-sm">
        <span class="text-ink-mute">Tamu restoran?</span>
        <a href="{{ url('/') }}" class="font-semibold text-rust transition hover:text-ink">Masuk lewat kode meja &rarr;</a>
    </div>
</x-layouts.auth>
