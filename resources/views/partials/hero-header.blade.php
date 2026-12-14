<section class="relative bg-civic-navy text-white overflow-hidden border-b border-slate-800">
    {{-- Hero background image (LCP candidate: eager + fetchpriority=high) --}}
    <img src="{{ asset('img/cover/gunung.webp') }}"
        width="1920" height="1080"
        fetchpriority="high" loading="eager" decoding="async"
        alt="Lanskap wilayah Desa Camplong II, Kabupaten Kupang"
        class="absolute inset-0 w-full h-full object-cover opacity-25">
    <div class="civic-grid-bg absolute inset-0 pointer-events-none" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-civic-navy/70 via-civic-navy/80 to-civic-navy" aria-hidden="true"></div>

    <div class="civic-container relative z-10 py-14 sm:py-20 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            {{-- Kiri: Identitas & Aksi Utama --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="flex items-center gap-3.5">
                    <img src="{{ asset('img/logo/logo.png') }}" width="56" height="64"
                        class="h-14 w-auto object-contain shrink-0" alt="Lambang Kabupaten Kupang">
                    <div>
                        <p class="text-xs font-semibold text-amber-400">Pemerintah Kabupaten Kupang</p>
                        <p class="text-xs text-slate-300">Kecamatan Fatuleu, Nusa Tenggara Timur</p>
                    </div>
                </div>

                <div>
                    <h1 class="text-3xl sm:text-5xl lg:text-[3.25rem] font-bold tracking-tight text-white leading-[1.1]">
                        Portal Digital <span class="text-amber-400">Desa Camplong II</span>
                    </h1>
                    <p class="mt-4 text-sm sm:text-base text-slate-200 max-w-xl leading-relaxed">
                        Akses pengurusan surat keterangan secara daring, pantau transparansi anggaran APBDesa, dan ikuti informasi resmi pemerintah desa dari satu tempat.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ auth()->check() ? route('pengajuan.index') : route('layanan.daftar') }}"
                        class="civic-btn-accent px-6 py-3.5 text-sm">
                        <i class="fas fa-file-signature text-xs" aria-hidden="true"></i>
                        <span>Ajukan Surat Online</span>
                    </a>
                    <a href="{{ route('layanan.lapor') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-3.5 text-sm font-semibold text-white hover:bg-white/15 transition-colors">
                        <i class="fas fa-bullhorn text-xs" aria-hidden="true"></i>
                        <span>Sampaikan Pengaduan</span>
                    </a>
                </div>
            </div>

            {{-- Kanan: Panel Waktu & Data Ringkas Nyata --}}
            <div class="lg:col-span-5">
                <div class="rounded-2xl border border-white/15 bg-slate-900/75 p-6 sm:p-7 space-y-6">
                    <div class="flex items-start justify-between gap-4 pb-5 border-b border-white/10">
                        <div>
                            <p class="text-xs font-medium text-slate-300">Waktu Layanan (WITA)</p>
                            <p id="realtime-date" class="text-sm font-semibold text-white mt-0.5">Memuat tanggal...</p>
                        </div>
                        <div id="realtime-clock" class="font-mono text-3xl sm:text-4xl font-bold text-amber-400 tabular-nums leading-none">
                            --:--
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="rounded-xl bg-white/5 border border-white/10 p-4">
                            <p class="text-xs text-slate-300">Penduduk Terdata</p>
                            <p class="mt-1 text-xl sm:text-2xl font-bold text-white tabular-nums">
                                {{ number_format($totalPenduduk ?? 0, 0, ',', '.') }}
                            </p>
                        </div>
                        <a href="{{ route('layanan.alur') }}" class="rounded-xl bg-white/5 border border-white/10 p-4 hover:bg-white/10 transition-colors block">
                            <p class="text-xs text-slate-300">Prosedur Surat</p>
                            <p class="mt-1 text-sm font-semibold text-amber-400 flex items-center gap-1.5">
                                <span>Lihat Alur</span>
                                <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
                            </p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    (() => {
        const dateEl = document.getElementById('realtime-date');
        const clockEl = document.getElementById('realtime-clock');
        if (!dateEl || !clockEl) return;

        function updateClock() {
            const now = new Date();
            dateEl.textContent = now.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
            });
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            clockEl.textContent = `${hours}:${minutes}`;
        }

        updateClock();
        setInterval(updateClock, 15000);
    })();
</script>
@endpush
