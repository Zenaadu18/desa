@extends('statistik.layout')

@section('statistik_title', 'Program Bantuan Sosial')
@section('statistik_subtitle', 'Rincian penerima manfaat PKH, BPNT, BLT Dana Desa, serta keluarga kurang mampu di Desa Camplong II.')
@section('statistik_crumb', 'Bantuan Sosial')

@section('statistik_content')
@php
    $totalPenduduk = (int) ($totalPenduduk ?? \App\Models\Penduduks::hidup()->count());
@endphp

<div class="civic-card p-6 sm:p-8" data-reveal="up">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        {{-- Tabel Rincian --}}
        <div class="lg:col-span-7 space-y-5">
            <div>
                <p class="civic-eyebrow mb-1">Data Penerima Manfaat</p>
                <h2 class="civic-heading">Rincian Program Bantuan Sosial</h2>
            </div>

            <div class="overflow-hidden rounded-xl border border-desa-line">
                <table class="w-full text-left">
                    <thead class="bg-desa-900 text-white text-[11px] font-bold uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5">Jenis Bantuan</th>
                            <th class="px-5 py-3.5">Jumlah</th>
                            <th class="px-5 py-3.5 text-right">Cakupan</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-desa-ink divide-y divide-desa-100 bg-white">
                        @foreach($bansos as $label => $jumlah)
                            @php $persen = ($totalPenduduk > 0) ? ($jumlah / $totalPenduduk) * 100 : 0; @endphp
                            <tr class="hover:bg-desa-50/70 transition-colors">
                                <td class="px-5 py-4 font-semibold text-desa-950">{{ $label }}</td>
                                <td class="px-5 py-4 font-bold tabular-nums">
                                    {{ number_format($jumlah) }} <span class="text-xs font-normal text-desa-muted">Jiwa</span>
                                </td>
                                <td class="px-5 py-4 text-right font-bold text-desa-warm tabular-nums">{{ number_format($persen, 2) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Analisis & Ringkasan --}}
        <div class="lg:col-span-5 space-y-5">
            <div class="p-6 rounded-2xl bg-desa-50 border border-desa-100">
                <h3 class="font-display text-sm font-bold text-desa-950 mb-2">Analisis Penyaluran</h3>
                <p class="text-xs sm:text-sm text-desa-body leading-relaxed">
                    Berdasarkan data terbaru dari total <strong class="text-desa-950">{{ number_format($totalPenduduk) }}</strong> penduduk aktif yang terdaftar di basis data desa, penyaluran bantuan sosial difokuskan pada keluarga penerima manfaat hasil Musyawarah Desa agar intervensi pemerintah tepat sasaran.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="p-5 bg-desa-900 rounded-2xl text-white">
                    <p class="text-[11px] font-semibold text-desa-200 uppercase mb-1">Penduduk Aktif</p>
                    <p class="font-display text-2xl font-extrabold tabular-nums">{{ number_format($totalPenduduk) }}</p>
                </div>
                <div class="p-5 bg-white border border-desa-line rounded-2xl">
                    <p class="text-[11px] font-bold text-desa-sage uppercase mb-1">Status Data</p>
                    <p class="font-display text-xl font-extrabold text-desa-950">Terverifikasi</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
