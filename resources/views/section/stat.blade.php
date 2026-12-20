@php
    $total = $statsData['total'] ?? 0;
    $laki = $statsData['laki_laki'] ?? 0;
    $perempuan = $statsData['perempuan'] ?? 0;
    $persenPendidikan = $statsData['persen_pendidikan'] ?? 0;
    $persenPekerjaan = $statsData['persen_pekerjaan'] ?? 0;
@endphp

<article id="statistik" data-reveal="left" style="--reveal-delay: 80ms" class="civic-card p-6 flex flex-col">
    <div class="flex items-center justify-between gap-3 border-b border-desa-100 pb-4 mb-5">
        <h3 class="font-display text-base font-bold text-desa-950">Statistik Penduduk</h3>
        <span class="text-xs font-semibold text-desa-muted">Basis data desa</span>
    </div>

    <div class="grid grid-cols-2 grid-rows-[auto_1fr_1fr] gap-3.5 flex-1">
        <div class="col-span-2 rounded-xl bg-desa-800 text-white p-5 flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold text-desa-100">Total Penduduk Terdata</p>
                <p class="text-[11px] text-desa-200 mt-0.5">Jiwa tercatat di sistem</p>
            </div>
            <p class="font-display text-3xl sm:text-4xl font-extrabold tabular-nums" data-count="{{ $total }}">
                {{ number_format($total, 0, ',', '.') }}
            </p>
        </div>

        <div class="rounded-xl bg-desa-50 border border-desa-100 p-4 flex flex-col justify-center">
            <div class="flex items-center justify-between text-desa-muted">
                <span class="text-xs font-semibold">Laki-laki</span>
                <i class="fas fa-mars text-desa-700" aria-hidden="true"></i>
            </div>
            <p class="mt-1 font-display text-2xl font-extrabold text-desa-950 tabular-nums" data-count="{{ $laki }}">
                {{ number_format($laki, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-desa-muted tabular-nums">
                {{ $total > 0 ? str_replace('.', ',', round(($laki / $total) * 100, 1)) : 0 }}% dari populasi
            </p>
        </div>

        <div class="rounded-xl bg-desa-50 border border-desa-100 p-4 flex flex-col justify-center">
            <div class="flex items-center justify-between text-desa-muted">
                <span class="text-xs font-semibold">Perempuan</span>
                <i class="fas fa-venus text-desa-warm" aria-hidden="true"></i>
            </div>
            <p class="mt-1 font-display text-2xl font-extrabold text-desa-950 tabular-nums" data-count="{{ $perempuan }}">
                {{ number_format($perempuan, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-desa-muted tabular-nums">
                {{ $total > 0 ? str_replace('.', ',', round(($perempuan / $total) * 100, 1)) : 0 }}% dari populasi
            </p>
        </div>

        <div class="rounded-xl bg-desa-50 border border-desa-100 p-4 flex flex-col justify-center">
            <p class="text-xs font-semibold text-desa-muted">Berpendidikan</p>
            <p class="mt-1 font-display text-2xl font-extrabold text-desa-950 tabular-nums">{{ $persenPendidikan }}%</p>
            <div class="mt-2.5 h-2 rounded-full bg-desa-100 overflow-hidden">
                <div class="desa-meter-fill h-full rounded-full bg-desa-sage" style="width: {{ min(100, $persenPendidikan) }}%"></div>
            </div>
        </div>

        <div class="rounded-xl bg-desa-50 border border-desa-100 p-4 flex flex-col justify-center">
            <p class="text-xs font-semibold text-desa-muted">Aktif Bekerja</p>
            <p class="mt-1 font-display text-2xl font-extrabold text-desa-950 tabular-nums">{{ $persenPekerjaan }}%</p>
            <div class="mt-2.5 h-2 rounded-full bg-desa-100 overflow-hidden">
                <div class="desa-meter-fill h-full rounded-full bg-desa-warm" style="width: {{ min(100, $persenPekerjaan) }}%"></div>
            </div>
        </div>
    </div>

    <div class="mt-5 pt-3.5 border-t border-desa-100 flex justify-end">
        <a href="{{ route('statistik.kependudukan') }}" class="text-xs font-semibold text-desa-700 hover:underline">
            Lihat Statistik Lengkap &rarr;
        </a>
    </div>
</article>
