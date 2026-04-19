<x-layouts.staff
    title="Panggilan Meja"
    pageEyebrow="Pelayan &middot; Lantai"
    pageTitle="Panggilan dari meja"
    pageLead="Tamu yang membutuhkan bantuan akan muncul di daftar ini. Tekan X setelah bantuan diberikan."
>
    @if (count($panggilan) === 0)
        <div class="rounded-xl border border-dashed border-sand bg-white/40 p-10 text-center">
            <p class="font-display text-2xl text-ink">Tidak ada panggilan saat ini.</p>
            <p class="mt-2 text-sm text-ink-mute">Lantai tenang — nikmati momennya.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($panggilan as $p)
                @php $meja = \App\Models\Meja::find($p->id_meja); @endphp
                <article class="flex items-center gap-4 rounded-xl border border-sand bg-white p-5 shadow-[0_4px_20px_-14px_rgba(26,20,16,0.15)]">
                    <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-xl bg-ember text-cream">
                        <div class="text-[9px] font-semibold uppercase tracking-[0.22em]">Meja</div>
                        <div class="font-display text-xl font-semibold">{{ $meja->nomormeja ?? '—' }}</div>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <span class="chip bg-ember/15 border-ember/40 text-rust">Panggilan</span>
                            <span class="text-[10px] uppercase tracking-[0.22em] text-ink-mute">memerlukan bantuan</span>
                        </div>
                        <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                            @if (!empty($p->pesan))
                                "{{ $p->pesan }}"
                            @else
                                <em>Tanpa pesan tambahan.</em>
                            @endif
                        </p>
                    </div>
                    <form method="POST" action="{{ route('removepemanggilan') }}" class="shrink-0">
                        @csrf
                        <input type="hidden" name="id_pemanggilan" value="{{ $p->id_pemanggilan }}">
                        <x-button variant="primary" size="md">Tandai selesai</x-button>
                    </form>
                </article>
            @endforeach
        </div>
    @endif
</x-layouts.staff>
