@php
    $iconMail = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>';
@endphp

<x-layouts.auth
    title="Pemulihan Sandi"
    eyebrow="Pemulihan &middot; Akun Staf"
    heading='Kelupaan sandi?<br><span class="italic text-terracotta-deep">Kami kirim tautan.</span>'
    tagline="Masukkan alamat email terdaftar. Kami akan mengirim tautan untuk mengatur ulang kata sandi Anda."
>
    <x-slot:formEyebrow>Reset</x-slot:formEyebrow>
    <x-slot:formTitle>Pulihkan akses.</x-slot:formTitle>
    <x-slot:formSubtitle>Tautan berlaku selama 60 menit setelah dikirim.</x-slot:formSubtitle>

    @if (session('status'))
        <x-alert variant="success" class="mb-6">{{ session('status') }}</x-alert>
    @endif

    @if ($errors->any())
        <x-alert variant="error" class="mb-6">
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <form method="POST" action="{{ url('/password/email') }}" class="space-y-6">
        @csrf

        <x-field label="Alamat email" name="email">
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

        <x-button variant="primary" size="lg" class="w-full">
            <span>Kirim tautan pemulihan</span>
        </x-button>
    </form>

    <div class="mt-8 flex items-center justify-between border-t border-sand pt-6 text-sm">
        <a href="{{ url('/auth/login') }}" class="font-semibold text-rust transition hover:text-ink">&larr; Kembali masuk</a>
        <span class="text-ink-mute">Butuh bantuan? Hubungi manajer.</span>
    </div>
</x-layouts.auth>
