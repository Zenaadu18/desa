@extends('layouts.app')

@section('no-hero', '1')

@section('content')
@php $totalPenduduk = $totalPenduduk ?? 0; @endphp

<div class="bg-desa-50 min-h-screen pb-16">
    <x-page-header
        eyebrow="Statistik Desa"
        title="Indikator Kesehatan"
        subtitle="Pemantauan capaian kesehatan dan kualitas hidup masyarakat Desa Camplong II."
        :breadcrumbs="[['label' => 'Statistik'], ['label' => 'Kesehatan']]"
    />

    <div class="civic-container -mt-8 relative z-20">
        <div class="civic-card p-6 sm:p-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                <div class="lg:col-span-2 space-y-6">
                    <div>
                        <p class="civic-eyebrow mb-1">Capaian Indikator</p>
                        <h2 class="civic-heading">Tabel Capaian Kesehatan</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($kesehatan as $label => $val)
                            @php
                                $isNumeric = is_numeric($val);
                                $persen = ($isNumeric && $totalPenduduk > 0) ? ((float) $val / $totalPenduduk) * 100 : 0;
                            @endphp
                            <div class="p-5 rounded-2xl bg-desa-50 border border-desa-100 hover:border-desa-700/40 transition-colors">
                                <p class="text-[11px] font-bold text-desa-muted uppercase tracking-wider mb-2">{{ $label }}</p>
                                @if($isNumeric)
                                    <div class="flex items-baseline gap-2">
                                        <span class="font-display text-3xl font-extrabold text-desa-950 tabular-nums">{{ number_format((float) $val) }}</span>
                                        <span class="text-xs font-semibold text-desa-muted">Jiwa</span>
                                    </div>
                                    <div class="mt-4 flex items-center gap-3">
                                        <div class="flex-1 bg-desa-100 h-2 rounded-full overflow-hidden">
                                            <div class="desa-meter-fill bg-desa-700 h-full rounded-full" style="width: {{ min(100, $persen) }}%"></div>
                                        </div>
                                        <span class="text-xs font-bold text-desa-800 tabular-nums">{{ number_format($persen, 2) }}%</span>
                                    </div>
                                @else
                                    <p class="font-display text-sm font-bold text-desa-900">Data Belum Tersedia</p>
                                    <p class="mt-1 text-xs text-desa-muted">Kolom indikator belum tersedia di basis data penduduk.</p>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="p-5 bg-white border border-dashed border-desa-line rounded-2xl">
                        <h3 class="font-display text-sm font-bold text-desa-950 mb-2">Interpretasi Data Kesehatan</h3>
                        <p class="text-xs sm:text-sm text-desa-body leading-relaxed">
                            Pemantauan kesehatan difokuskan pada angka stunting dan kepemilikan BPJS sebagai indikator utama kesejahteraan. Data <strong>{{ number_format($totalPenduduk) }}</strong> penduduk ini digunakan oleh kader posyandu dan tenaga kesehatan desa untuk intervensi dini di Desa Camplong II.
                        </p>
                    </div>
                </div>

                <aside class="bg-desa-900 rounded-2xl p-6 text-white">
                    <i class="fas fa-microscope text-2xl text-desa-200 mb-4" aria-hidden="true"></i>
                    <h3 class="font-display text-base font-bold text-white mb-4">Metode Pengumpulan</h3>
                    <ol class="space-y-3 text-xs text-[#d6eaec]">
                        <li class="flex gap-3"><span class="font-mono font-bold text-desa-400">01.</span><span>Survey Langsung Kader Posyandu</span></li>
                        <li class="flex gap-3"><span class="font-mono font-bold text-desa-400">02.</span><span>Sinkronisasi Data BPJS Kesehatan</span></li>
                        <li class="flex gap-3"><span class="font-mono font-bold text-desa-400">03.</span><span>Laporan Bulanan KPM Stunting</span></li>
                    </ol>
                </aside>
            </div>
        </div>
    </div>
</div>
@endsection
