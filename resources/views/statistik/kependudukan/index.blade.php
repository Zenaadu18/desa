@extends('statistik.layout')

@section('statistik_title', 'Sensus & Demografi Penduduk')
@section('statistik_subtitle', 'Komposisi jenis kelamin, agama, tingkat pendidikan, dan latar belakang etnis penduduk aktif Desa Camplong II.')
@section('statistik_crumb', 'Kependudukan')

@section('statistik_content')
@php
    $totalPenduduk = (int) ($totalPenduduk ?? 0);
    $lakiLaki = (int) ($gender->firstWhere('jenis_kelamin', 'L')->total ?? 0);
    $perempuan = (int) ($gender->firstWhere('jenis_kelamin', 'P')->total ?? 0);
    $etnisUtama = $etnis->first();
    $agamaUtama = $agama->first();
    $persenAgamaUtama = $totalPenduduk > 0 && $agamaUtama ? ($agamaUtama->total / $totalPenduduk) * 100 : 0;
@endphp

<div class="space-y-6">
    {{-- Quick Stats Row --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="civic-card p-5" data-reveal="up">
            <p class="text-[11px] font-bold text-desa-muted uppercase tracking-wider">Total Penduduk Aktif</p>
            <p class="mt-2 font-display text-2xl sm:text-3xl font-extrabold text-desa-950 tabular-nums">{{ number_format($totalPenduduk) }}</p>
            <p class="mt-1 text-xs text-desa-muted">Jiwa terdata</p>
        </div>
        <div class="civic-card p-5" data-reveal="up" style="--reveal-delay: 50ms">
            <p class="text-[11px] font-bold text-desa-muted uppercase tracking-wider">Laki-laki</p>
            <p class="mt-2 font-display text-2xl sm:text-3xl font-extrabold text-desa-800 tabular-nums">{{ number_format($lakiLaki) }}</p>
            <p class="mt-1 text-xs text-desa-muted tabular-nums">
                {{ $totalPenduduk > 0 ? number_format(($lakiLaki / $totalPenduduk) * 100, 1) : '0.0' }}% dari total
            </p>
        </div>
        <div class="civic-card p-5" data-reveal="up" style="--reveal-delay: 100ms">
            <p class="text-[11px] font-bold text-desa-muted uppercase tracking-wider">Perempuan</p>
            <p class="mt-2 font-display text-2xl sm:text-3xl font-extrabold text-desa-warm tabular-nums">{{ number_format($perempuan) }}</p>
            <p class="mt-1 text-xs text-desa-muted tabular-nums">
                {{ $totalPenduduk > 0 ? number_format(($perempuan / $totalPenduduk) * 100, 1) : '0.0' }}% dari total
            </p>
        </div>
        <div class="civic-card p-5" data-reveal="up" style="--reveal-delay: 150ms">
            <p class="text-[11px] font-bold text-desa-muted uppercase tracking-wider">
                Etnis {{ $etnisUtama->etnis ?? 'Mayoritas' }}
            </p>
            <p class="mt-2 font-display text-2xl sm:text-3xl font-extrabold text-desa-sage tabular-nums">
                {{ number_format((int) ($etnisUtama->total ?? 0)) }}
            </p>
            <p class="mt-1 text-xs text-desa-muted tabular-nums">
                {{ $totalPenduduk > 0 && $etnisUtama ? number_format(($etnisUtama->total / $totalPenduduk) * 100, 1) : '0.0' }}% populasi
            </p>
        </div>
    </div>

    {{-- Main Content: Gender & Agama --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Gender Card --}}
        <div class="civic-card p-6 sm:p-7 flex flex-col justify-between" data-reveal="up">
            <div>
                <div class="flex items-center justify-between gap-4 mb-6">
                    <div>
                        <p class="civic-eyebrow mb-1">Komposisi Gender</p>
                        <h2 class="civic-heading">Distribusi Jenis Kelamin</h2>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-desa-100 text-desa-800 flex items-center justify-center shrink-0">
                        <i class="fas fa-venus-mars" aria-hidden="true"></i>
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-center">
                    <div class="max-w-[200px] mx-auto w-full">
                        <canvas id="chartGender" aria-label="Grafik distribusi jenis kelamin"></canvas>
                    </div>
                    <div class="space-y-3">
                        @foreach($gender as $g)
                            @php
                                $persen = $totalPenduduk > 0 ? ($g->total / $totalPenduduk) * 100 : 0;
                                $isMale = $g->jenis_kelamin === 'L';
                            @endphp
                            <div class="p-4 rounded-xl bg-desa-50 border border-desa-100">
                                <div class="flex items-center justify-between text-xs font-semibold text-desa-muted mb-1">
                                    <span>{{ $isMale ? 'Laki-laki' : 'Perempuan' }}</span>
                                    <span class="font-bold {{ $isMale ? 'text-desa-800' : 'text-desa-warm' }} tabular-nums">
                                        {{ number_format($persen, 1) }}%
                                    </span>
                                </div>
                                <p class="font-display text-xl font-extrabold text-desa-950 tabular-nums">
                                    {{ number_format($g->total) }} <span class="text-xs font-medium text-desa-muted">Jiwa</span>
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-6 p-4 rounded-xl bg-desa-50 border border-dashed border-desa-line text-xs text-desa-body leading-relaxed">
                Proporsi penduduk berdasarkan jenis kelamin di Desa Camplong II menunjukkan rasio yang seimbang dan mendukung ketersediaan tenaga produktif desa.
            </div>
        </div>

        {{-- Agama Card --}}
        <div class="civic-card p-6 sm:p-7 flex flex-col justify-between" data-reveal="up" style="--reveal-delay: 80ms">
            <div>
                <div class="flex items-center justify-between gap-4 mb-6">
                    <div>
                        <p class="civic-eyebrow mb-1">Data Keagamaan</p>
                        <h2 class="civic-heading">Komposisi Agama</h2>
                    </div>
                    <span class="w-10 h-10 rounded-xl bg-desa-100 text-desa-800 flex items-center justify-center shrink-0">
                        <i class="fas fa-praying-hands" aria-hidden="true"></i>
                    </span>
                </div>

                <div class="overflow-hidden rounded-xl border border-desa-line">
                    <table class="w-full text-left">
                        <thead class="bg-desa-900 text-white text-[11px] uppercase font-bold tracking-wider">
                            <tr>
                                <th class="px-5 py-3.5">Agama</th>
                                <th class="px-5 py-3.5">Jumlah</th>
                                <th class="px-5 py-3.5 text-right">Persentase</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-desa-ink divide-y divide-desa-100 bg-white">
                            @foreach($agama as $a)
                                @php $pAgama = $totalPenduduk > 0 ? ($a->total / $totalPenduduk) * 100 : 0; @endphp
                                <tr class="hover:bg-desa-50/70 transition-colors">
                                    <td class="px-5 py-3.5 font-semibold text-desa-950">{{ $a->agama }}</td>
                                    <td class="px-5 py-3.5 font-bold tabular-nums">{{ number_format($a->total) }} <span class="text-xs font-normal text-desa-muted">Jiwa</span></td>
                                    <td class="px-5 py-3.5 text-right font-bold text-desa-800 tabular-nums">{{ number_format($pAgama, 2) }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if($agamaUtama)
                <p class="mt-5 text-xs text-desa-muted leading-relaxed">
                    Mayoritas penduduk menganut agama <strong class="text-desa-950">{{ $agamaUtama->agama }}</strong> ({{ number_format($persenAgamaUtama, 2) }}%), mencerminkan kehidupan sosial dan keagamaan yang harmonis di desa.
                </p>
            @endif
        </div>
    </div>

    {{-- Etnis Section --}}
    <div class="civic-card p-6 sm:p-8" data-reveal="up">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
            <div>
                <p class="civic-eyebrow mb-1">Keragaman Sosial</p>
                <h2 class="civic-heading">Latar Belakang Etnis</h2>
            </div>
            <p class="text-xs text-desa-muted">Total {{ $etnis->count() }} kelompok etnis terdata</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            @foreach($etnis as $e)
                @php $pEtnis = $totalPenduduk > 0 ? ($e->total / $totalPenduduk) * 100 : 0; @endphp
                <div class="p-4 rounded-xl bg-desa-50 border border-desa-100 hover:border-desa-700/40 transition-colors">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-bold text-desa-muted uppercase tracking-wide truncate">{{ $e->etnis }}</span>
                        <span class="px-2 py-0.5 rounded-md bg-desa-800 text-white text-[10px] font-bold tabular-nums">
                            {{ number_format($pEtnis, 1) }}%
                        </span>
                    </div>
                    <p class="font-display text-2xl font-extrabold text-desa-950 tabular-nums">{{ number_format($e->total) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('chartGender');
        if (!ctx || typeof Chart === 'undefined') return;
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Laki-laki', 'Perempuan'],
                datasets: [{
                    data: [{{ $lakiLaki }}, {{ $perempuan }}],
                    backgroundColor: ['#0c4d56', '#c96f2d'],
                    borderWidth: 4,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                cutout: '76%',
                plugins: { legend: { display: false } }
            }
        });
    });
</script>
@endsection
