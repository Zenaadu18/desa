@extends('apbdesa.layout')

@section('sub-content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="civic-card p-6 sm:p-10 text-center" data-reveal="up">
        <h2 class="font-display text-xl sm:text-2xl font-extrabold text-desa-950 mb-1.5">Realisasi Anggaran Keseluruhan</h2>
        <p class="text-desa-muted text-sm mb-8">Persentase penyerapan anggaran tahun {{ $tahun }}</p>

        <div class="relative w-44 h-44 mx-auto mb-8">
            <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36">
                <path class="text-desa-100" stroke-dasharray="100, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.2"/>
                <path class="text-desa-700" stroke-dasharray="{{ $persen_total }}, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round"/>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="font-display text-3xl font-extrabold text-desa-950 tabular-nums">{{ $persen_total }}%</span>
                <span class="text-[11px] font-bold text-desa-muted uppercase tracking-wider">Terpakai</span>
            </div>
        </div>

        <div class="space-y-4 text-left max-w-2xl mx-auto">
            @forelse($belanja as $b)
                @php $p = $b->anggaran > 0 ? round(($b->realisasi / $b->anggaran) * 100) : 0; @endphp
                <div>
                    <div class="flex justify-between gap-2 text-xs font-semibold text-desa-body mb-1.5">
                        <span>{{ $b->kategori }}</span>
                        <span class="text-desa-700 font-bold tabular-nums">{{ $p }}%</span>
                    </div>
                    <div class="w-full bg-desa-100 h-2.5 rounded-full overflow-hidden">
                        <div class="desa-meter-fill bg-desa-700 h-full rounded-full" style="width: {{ min(100, $p) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-desa-muted text-center">Belum ada data realisasi untuk tahun {{ $tahun }}.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
