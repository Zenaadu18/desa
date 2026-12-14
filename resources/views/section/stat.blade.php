@php
    $total = $statsData['total'] ?? 0;
    $laki = $statsData['laki_laki'] ?? 0;
    $perempuan = $statsData['perempuan'] ?? 0;
    $persenPendidikan = $statsData['persen_pendidikan'] ?? 0;
    $persenPekerjaan = $statsData['persen_pekerjaan'] ?? 0;
@endphp

<section id="statistik" class="py-10 lg:py-12 cv-auto">
    <div class="civic-container">
        <x-section-header
            eyebrow="Demografi Desa"
            title="Ringkasan Statistik Penduduk"
            subtitle="Data agregat kependudukan yang tercatat pada basis data Desa Camplong II."
            :actionHref="route('statistik.kependudukan')"
            actionLabel="Statistik Lengkap"
        />

        <div class="civic-card p-6 sm:p-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-6">
                <div class="rounded-xl bg-civic-navy text-white p-5">
                    <p class="text-xs text-slate-300">Total Penduduk</p>
                    <p class="mt-2 text-3xl font-bold tabular-nums">{{ number_format($total, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-400">Jiwa terdata</p>
                </div>

                <div class="rounded-xl bg-slate-50 border border-slate-200 p-5">
                    <div class="flex items-center justify-between text-slate-500">
                        <span class="text-xs font-medium">Laki-laki</span>
                        <i class="fas fa-mars text-blue-700" aria-hidden="true"></i>
                    </div>
                    <p class="mt-2 text-2xl font-bold text-slate-900 tabular-nums">{{ number_format($laki, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500 tabular-nums">
                        {{ $total > 0 ? round(($laki / $total) * 100, 1) : 0 }}% dari populasi
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 border border-slate-200 p-5">
                    <div class="flex items-center justify-between text-slate-500">
                        <span class="text-xs font-medium">Perempuan</span>
                        <i class="fas fa-venus text-amber-600" aria-hidden="true"></i>
                    </div>
                    <p class="mt-2 text-2xl font-bold text-slate-900 tabular-nums">{{ number_format($perempuan, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-500 tabular-nums">
                        {{ $total > 0 ? round(($perempuan / $total) * 100, 1) : 0 }}% dari populasi
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 border border-slate-200 p-5">
                    <p class="text-xs font-medium text-slate-500">Berpendidikan</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900 tabular-nums">{{ $persenPendidikan }}%</p>
                    <div class="mt-3 w-full h-1.5 bg-slate-200 rounded-full overflow-hidden">
                        <div class="bg-blue-700 h-full rounded-full" style="width: {{ min(100, $persenPendidikan) }}%"></div>
                    </div>
                </div>

                <div class="rounded-xl bg-slate-50 border border-slate-200 p-5">
                    <p class="text-xs font-medium text-slate-500">Aktif Bekerja</p>
                    <p class="mt-2 text-2xl font-bold text-slate-900 tabular-nums">{{ $persenPekerjaan }}%</p>
                    <div class="mt-3 w-full h-1.5 bg-slate-200 rounded-full overflow-hidden">
                        <div class="bg-emerald-600 h-full rounded-full" style="width: {{ min(100, $persenPekerjaan) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
