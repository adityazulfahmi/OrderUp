@props(['title' => 'Masuk', 'heading' => null, 'eyebrow' => 'Order Up', 'tagline' => null])

<!DOCTYPE html>
<html lang="id" class="antialiased">
<x-head :title="$title" />
<body class="min-h-screen font-sans text-ink">

<main class="relative min-h-screen overflow-hidden">

    {{-- Decorative ambient layers --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
        <div class="absolute -top-40 -left-40 h-[32rem] w-[32rem] rounded-full bg-terracotta/20 blur-3xl"></div>
        <div class="absolute top-1/3 -right-32 h-[28rem] w-[28rem] rounded-full bg-ember/15 blur-[120px]"></div>
        <div class="absolute bottom-0 left-1/3 h-80 w-80 rounded-full bg-moss/10 blur-3xl"></div>
    </div>

    <div class="grain absolute inset-0 -z-10" aria-hidden="true"></div>

    {{-- Top bar --}}
    <header class="relative flex items-center justify-between px-6 py-6 md:px-12 md:py-8">
        <a href="/" class="group flex items-center gap-3">
            <x-brand-mark size="sm" />
            <span class="font-display text-lg font-semibold tracking-tight">OrderUp</span>
        </a>
        <div class="hidden text-right font-sans text-xs uppercase tracking-[0.28em] text-ink-mute md:block">
            Restoran &middot; Est. 2015
        </div>
    </header>

    <div class="relative mx-auto grid max-w-7xl grid-cols-1 gap-12 px-6 pb-16 md:px-12 lg:grid-cols-12 lg:gap-16 lg:pb-24">

        {{-- Editorial column --}}
        <section class="relative lg:col-span-7 lg:pt-12">
            <div class="display-rule mb-8 animate-[rise_0.7s_both]">— {!! $eyebrow !!}</div>

            <h1 class="font-display text-5xl font-medium leading-[0.95] tracking-[-0.03em] text-ink md:text-7xl lg:text-[5.5rem]">
                {!! $heading ?? 'Bersantap<br><span class="italic text-terracotta-deep">dengan tenang.</span>' !!}
            </h1>

            @if ($tagline)
                <p class="mt-8 max-w-lg text-lg leading-relaxed text-ink-soft">{{ $tagline }}</p>
            @else
                <p class="mt-8 max-w-lg text-lg leading-relaxed text-ink-soft">
                    Pesan langsung dari meja. Dapur siap, pelayan tanggap, pembayaran ringkas — semua dalam satu aplikasi yang dirancang untuk restoran Anda.
                </p>
            @endif

            <div class="mt-12 grid max-w-xl grid-cols-3 gap-6 border-t border-sand pt-8 text-sm text-ink-mute">
                <div>
                    <div class="font-display text-3xl text-ink">01</div>
                    <div class="mt-1 uppercase tracking-[0.18em]">Pindai meja</div>
                </div>
                <div>
                    <div class="font-display text-3xl text-ink">02</div>
                    <div class="mt-1 uppercase tracking-[0.18em]">Pesan menu</div>
                </div>
                <div>
                    <div class="font-display text-3xl text-ink">03</div>
                    <div class="mt-1 uppercase tracking-[0.18em]">Nikmati</div>
                </div>
            </div>

            {{-- Decorative svg illustration: steam + plate abstraction --}}
            <svg viewBox="0 0 500 200" class="mt-12 hidden w-full max-w-xl opacity-90 md:block" aria-hidden="true">
                <defs>
                    <linearGradient id="steam" x1="0" x2="0" y1="1" y2="0">
                        <stop offset="0" stop-color="#D45B34" stop-opacity="0"/>
                        <stop offset="1" stop-color="#D45B34" stop-opacity="0.45"/>
                    </linearGradient>
                </defs>
                <g fill="none" stroke="url(#steam)" stroke-width="1.3" stroke-linecap="round">
                    <path d="M 100 140 C 108 120 92 100 100 80 C 108 60 92 40 100 20" />
                    <path d="M 140 140 C 148 120 132 100 140 80 C 148 60 132 40 140 20" opacity="0.7"/>
                    <path d="M 180 140 C 188 120 172 100 180 80 C 188 60 172 40 180 20" opacity="0.45"/>
                </g>
                <ellipse cx="140" cy="160" rx="90" ry="10" fill="#1A1410" opacity="0.08"/>
                <ellipse cx="140" cy="155" rx="80" ry="22" fill="#FBF6EE" stroke="#1A1410" stroke-width="1.5"/>
                <ellipse cx="140" cy="152" rx="62" ry="16" fill="#F4EBD9" stroke="#8B2D13" stroke-width="0.8"/>
                <g stroke="#1A1410" stroke-width="1" stroke-linecap="round" fill="none" transform="translate(280, 110)">
                    <line x1="0" y1="0" x2="0" y2="60"/>
                    <path d="M -4 0 Q 0 -6 4 0"/>
                </g>
                <g stroke="#1A1410" stroke-width="1" stroke-linecap="round" fill="none" transform="translate(310, 110)">
                    <line x1="0" y1="0" x2="0" y2="60"/>
                    <path d="M 0 0 L -4 -8 M 0 0 L 4 -8 M 0 0 L 0 -10"/>
                </g>
            </svg>
        </section>

        {{-- Form column --}}
        <section class="relative lg:col-span-5 lg:pt-16">
            <div class="relative animate-[rise_0.85s_both]">
                <div class="surface relative overflow-hidden p-8 md:p-10">
                    {{-- Corner ornament --}}
                    <div class="absolute -top-px right-8 h-6 w-px bg-terracotta"></div>
                    <div class="absolute right-6 top-5 h-px w-6 bg-terracotta"></div>

                    @if (isset($formEyebrow))
                        <div class="chip">{{ $formEyebrow }}</div>
                    @endif

                    @if (isset($formTitle))
                        <h2 class="mt-5 font-display text-3xl font-medium leading-tight tracking-tight text-ink">
                            {{ $formTitle }}
                        </h2>
                    @endif

                    @if (isset($formSubtitle))
                        <p class="mt-2 text-sm text-ink-mute">{{ $formSubtitle }}</p>
                    @endif

                    <div class="mt-8">
                        {{ $slot }}
                    </div>
                </div>

                {{-- Footnote --}}
                @if (isset($footnote))
                    <p class="mt-6 text-center text-xs tracking-wider text-ink-mute">{{ $footnote }}</p>
                @endif
            </div>
        </section>
    </div>

    <footer class="relative mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 border-t border-sand/60 px-6 py-6 text-xs uppercase tracking-[0.2em] text-ink-mute md:flex-row md:px-12">
        <span>© {{ date('Y') }} OrderUp</span>
        <span>Made with warmth &middot; Jakarta</span>
    </footer>
</main>

</body>
</html>
