@php
    $iconKey = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M15 7h3a2 2 0 012 2v6a2 2 0 01-2 2h-3"/><circle cx="9" cy="12" r="3"/><path d="M12 12h9"/></svg>';
@endphp

<x-layouts.auth
    title="Masuk Meja"
    eyebrow="Meja &middot; Bersantap"
    heading='Selamat datang<br>di meja Anda.<br><span class="italic text-terracotta-deep">Kami tuangkan.</span>'
    tagline="Masukkan kode yang tertera pada kartu meja Anda untuk mulai memesan."
>
    <x-slot:formEyebrow>Kode Meja</x-slot:formEyebrow>
    <x-slot:formTitle>Mulai pesanan Anda.</x-slot:formTitle>
    <x-slot:formSubtitle>Anda akan tetap pada meja ini hingga pesanan tuntas.</x-slot:formSubtitle>

    @if ($errors->any())
        <x-alert variant="error" class="mb-6">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-alert>
    @endif

    <form method="POST" action="{{ route('meja.login.submit') }}" class="space-y-6">
        @csrf

        <x-field label="Kode meja" name="kode" hint="contoh: A-12">
            <x-input
                name="kode"
                placeholder="Masukkan kode meja"
                autocomplete="off"
                :autofocus="true"
                :required="true"
                :icon="$iconKey"
            />
        </x-field>

        <x-button variant="primary" size="lg" class="w-full">
            <span>Buka menu</span>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 transition-transform group-hover:translate-x-1">
                <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd"/>
            </svg>
        </x-button>
    </form>

    <div class="mt-8 flex items-center justify-between border-t border-sand pt-6 text-sm">
        <span class="text-ink-mute">Bukan tamu?</span>
        <a href="{{ url('/auth/login') }}" class="font-semibold text-rust transition hover:text-ink">Masuk sebagai staf &rarr;</a>
    </div>
</x-layouts.auth>
