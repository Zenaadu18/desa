@extends('statistik.layout')

@section('statistik_title', 'Potensi & Struktur Ekonomi')
@section('statistik_subtitle', 'Analisis struktur mata pencaharian penduduk serta pemetaan kesejahteraan keluarga di Desa Camplong II.')
@section('statistik_crumb', 'Ekonomi')

@section('statistik_content')
@php
    $totalJiwa = (int) ($total_jiwa ?? 0);
    $kkMiskin = (int) ($total_miskin ?? 0);
    $totalKK = max(1344, $kkMiskin);
    $kkReguler = max(0, $totalKK - $kkMiskin);
    $persenMiskin = $totalKK > 0 ? ($kkMiskin / $totalKK) * 100 : 0;
    $profesiUtama = $pekerjaan->first();
    $persenUtama = ($totalJiwa > 0 && $profesiUtama) ? ($profesiUtama->total / $totalJiwa) * 100 : 0;
@endphp

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    {{-- Struktur Profesi --}}
    <div class="lg:col-span-8 civic-card p-6 sm:p-8" data-reveal="up">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-desa-line">
            <div>
                <p class="civic-eyebrow mb-1">Klasifikasi Mata Pencaharian</p>
                <h2 class="civic-heading">Struktur Profesi Masyarakat</h2>
            </div>
            <div class="px-4 py-2.5 rounded-xl bg-desa-50 border border-desa-100 shrink-0">
                <p class="text-[11px] font-bold text-desa-muted uppercase tracking-wider">Populasi Aktif</p>
                <p class="font-display text-xl font-extrabold text-desa-950 tabular-nums">
                    {{ number_format($totalJiwa) }} <span class="text-xs font-medium text-desa-muted">Jiwa</span>
                </p>
            </div>
        </div>

        <div class="mt-6 space-y-5">
            @foreach($pekerjaan as $p)
                @php $persen = $totalJiwa > 0 ? ($p->total / $totalJiwa) * 100 : 0; @endphp
                <div>
                    <div class="flex items-baseline justify-between gap-3 mb-2">
                        <span class="text-xs sm:text-sm font-bold text-desa-950">{{ $p->pekerjaan }}</span>
                        <div class="text-right shrink-0">
                            <span class="font-display text-sm sm:text-base font-extrabold text-desa-950 tabular-nums">{{ number_format($p->total) }}</span>
                            <span class="text-xs font-bold text-desa-800 ml-1.5 tabular-nums">{{ number_format($persen, 1) }}%</span>
                        </div>
                    </div>
                    <div class="w-full bg-desa-100 h-2.5 rounded-full overflow-hidden">
                        <div class="desa-meter-fill bg-desa-700 h-full rounded-full" style="width: {{ min(100, $persen) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($profesiUtama)
            <div class="mt-8 p-5 rounded-xl bg-desa-50 border border-dashed border-desa-line text-xs sm:text-sm text-desa-body leading-relaxed">
                Sektor <strong class="text-desa-950">{{ $profesiUtama->pekerjaan }} ({{ number_format($persenUtama, 2) }}%)</strong> menjadi tulang punggung ekonomi Desa Camplong II. Penguatan hilirisasi hasil produksi lokal menjadi prioritas peningkatan pendapatan warga.
            </div>
        @endif
    </div>

    {{-- Sidebar Kesejahteraan --}}
    <aside class="lg:col-span-4 space-y-5">
        <div class="bg-desa-900 rounded-2xl p-6 text-white shadow-sm" data-reveal="up" style="--reveal-delay: 80ms">
            <p class="text-[11px] font-bold uppercase tracking-wider text-desa-200 mb-3">Tingkat Kesejahteraan</p>
            <div class="flex items-baseline gap-2 mb-3">
                <span class="font-display text-4xl font-extrabold tabular-nums">{{ number_format($persenMiskin, 1) }}%</span>
                <span class="text-xs font-semibold text-desa-200 uppercase">Prasejahtera</span>
            </div>
            <div class="w-full bg-white/15 h-2 rounded-full overflow-hidden mb-4">
                <div class="bg-desa-warm h-full rounded-full" style="width: {{ min(100, $persenMiskin) }}%"></div>
            </div>
            <p class="text-xs text-[#d6eaec] leading-relaxed">
                Terdapat <strong class="text-white">{{ number_format($kkMiskin) }}</strong> keluarga dari total <strong class="text-white">{{ number_format($totalKK) }}</strong> KK yang masuk kategori prasejahtera sebagai prioritas program pemberdayaan.
            </p>
        </div>

        <div class="civic-card p-6 space-y-4" data-reveal="up" style="--reveal-delay: 140ms">
            <h3 class="font-display text-sm font-bold text-desa-950 pb-3 border-b border-desa-line">Ringkasan Keluarga</h3>
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-desa-muted">Estimasi Total KK</span>
                <span class="font-display text-lg font-extrabold text-desa-950 tabular-nums">{{ number_format($totalKK) }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-desa-muted">Keluarga Reguler</span>
                <span class="font-display text-lg font-extrabold text-desa-sage tabular-nums">{{ number_format($kkReguler) }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-desa-muted">Keluarga Prasejahtera</span>
                <span class="font-display text-lg font-extrabold text-desa-warm tabular-nums">{{ number_format($kkMiskin) }}</span>
            </div>
        </div>
    </aside>
</div>
@endsection
