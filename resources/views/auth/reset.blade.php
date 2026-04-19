@php
    $iconMail = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>';
    $iconLock = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 018 0v4"/></svg>';
@endphp

<x-layouts.auth
    title="Atur Ulang Sandi"
    eyebrow="Pemulihan &middot; Akun Staf"
    heading='Sandi baru,<br><span class="italic text-terracotta-deep">akses kembali.</span>'
    tagline="Pilih kata sandi yang kuat — minimum 8 karakter, campur huruf dan angka."
>
    <x-slot:formEyebrow>Atur Ulang</x-slot:formEyebrow>
    <x-slot:formTitle>Tetapkan sandi baru Anda.</x-slot:formTitle>
    <x-slot:formSubtitle>Setelah ini, Anda akan diarahkan untuk masuk kembali.</x-slot:formSubtitle>

    @if ($errors->any())
        <x-alert variant="error" class="mb-6">
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <form method="POST" action="{{ url('/password/reset') }}" class="space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <x-field label="Alamat email" name="email">
            <x-input type="email" name="email" placeholder="nama@restoran.id" autocomplete="email" :required="true" :icon="$iconMail" />
        </x-field>

        <x-field label="Sandi baru" name="password">
            <x-input type="password" name="password" placeholder="••••••••" autocomplete="new-password" :required="true" :icon="$iconLock" />
        </x-field>

        <x-field label="Konfirmasi sandi" name="password_confirmation">
            <x-input type="password" name="password_confirmation" placeholder="••••••••" autocomplete="new-password" :required="true" :icon="$iconLock" />
        </x-field>

        <x-button variant="primary" size="lg" class="w-full">
            <span>Atur ulang sandi</span>
        </x-button>
    </form>
</x-layouts.auth>
