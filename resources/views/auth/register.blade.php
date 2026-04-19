@php
    $iconUser = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0116 0"/></svg>';
    $iconMail = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>';
    $iconLock = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 018 0v4"/></svg>';
@endphp

<x-layouts.auth
    title="Daftar"
    eyebrow="Pendaftaran &middot; Akun Baru"
    heading='Bergabung<br><span class="italic text-terracotta-deep">ke dapur kami.</span>'
    tagline="Buat akun untuk mulai menggunakan OrderUp di restoran Anda."
>
    <x-slot:formEyebrow>Akun Baru</x-slot:formEyebrow>
    <x-slot:formTitle>Detail akun Anda.</x-slot:formTitle>

    @if ($errors->any())
        <x-alert variant="error" class="mb-6">
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <form method="POST" action="{{ url('/auth/register') }}" class="space-y-5">
        @csrf

        <x-field label="Nama lengkap" name="name">
            <x-input name="name" placeholder="Nama Anda" :autofocus="true" :required="true" :icon="$iconUser" />
        </x-field>

        <x-field label="Email" name="email">
            <x-input type="email" name="email" placeholder="nama@restoran.id" autocomplete="email" :required="true" :icon="$iconMail" />
        </x-field>

        <x-field label="Sandi" name="password">
            <x-input type="password" name="password" placeholder="••••••••" autocomplete="new-password" :required="true" :icon="$iconLock" />
        </x-field>

        <x-field label="Konfirmasi sandi" name="password_confirmation">
            <x-input type="password" name="password_confirmation" placeholder="••••••••" autocomplete="new-password" :required="true" :icon="$iconLock" />
        </x-field>

        <x-button variant="primary" size="lg" class="w-full">Daftar</x-button>
    </form>

    <div class="mt-8 flex items-center justify-between border-t border-sand pt-6 text-sm">
        <span class="text-ink-mute">Sudah punya akun?</span>
        <a href="{{ url('/auth/login') }}" class="font-semibold text-rust transition hover:text-ink">Masuk di sini &rarr;</a>
    </div>
</x-layouts.auth>
