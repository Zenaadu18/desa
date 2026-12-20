@extends('profil.layout')

@section('profil_title', 'Wilayah & Geografis')
@section('profil_subtitle', 'Bentang alam, batas administrasi, topografi, dan pembagian dusun Desa Camplong II.')

@section('profil_content')
<div class="space-y-8">
    {{-- Ringkasan Metrik Wilayah --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" data-reveal="up">
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-desa-800 text-white flex items-center justify-center shrink-0">
                <i class="fas fa-vector-square text-sm" aria-hidden="true"></i>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-500">Luas Wilayah</p>
                <p class="text-lg font-bold text-slate-900 tabular-nums">11.625 <span class="text-xs font-medium text-slate-500">Km²</span></p>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center shrink-0">
                <i class="fas fa-users text-sm" aria-hidden="true"></i>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-500">Populasi (Maret 2024)</p>
                <p class="text-lg font-bold text-slate-900 tabular-nums">3.627 <span class="text-xs font-medium text-slate-500">Jiwa</span></p>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center shrink-0">
                <i class="fas fa-home text-sm" aria-hidden="true"></i>
            </div>
            <div>
                <p class="text-[11px] font-medium text-slate-500">Kepala Keluarga</p>
                <p class="text-lg font-bold text-slate-900 tabular-nums">921 <span class="text-xs font-medium text-slate-500">KK</span></p>
            </div>
        </div>
    </div>

    {{-- Batas Wilayah + Peta Administrasi --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-6 space-y-5" data-reveal="right">
            <div>
                <h2 class="text-base font-bold text-slate-900 mb-3 flex items-center gap-2">
                    <i class="fas fa-compass text-amber-600" aria-hidden="true"></i>
                    <span>Batas Administrasi Wilayah</span>
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @php
                        $batas = [
                            ['Utara', 'Desa Ekateta (Kec. Fatuleu)'],
                            ['Selatan', 'Kel. Camplong I dan Desa Kuimasi'],
                            ['Timur', 'Desa Sillu dan Desa Oesusu'],
                            ['Barat', 'Desa Tolnaku dan Kec. Kupang Timur'],
                        ];
                    @endphp
                    @foreach($batas as $b)
                        <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                            <span class="inline-block rounded bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-blue-700 mb-1">
                                {{ $b[0] }}
                            </span>
                            <p class="text-xs font-medium text-slate-700">{{ $b[1] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Topografi & Iklim --}}
            <div class="rounded-xl bg-desa-900 text-white p-5 space-y-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-desa-200">Topografi &amp; Iklim</h3>
                <div class="space-y-3 text-xs">
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-slate-200">Tanah Datar sampai Berombak</span>
                            <span class="font-mono font-bold text-white tabular-nums">30%</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-white/15 overflow-hidden">
                            <div class="bg-amber-400 h-full rounded-full" style="width: 30%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-slate-200">Berombak sampai Berbukit</span>
                            <span class="font-mono font-bold text-white tabular-nums">45%</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-white/15 overflow-hidden">
                            <div class="bg-blue-400 h-full rounded-full" style="width: 45%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-slate-200">Berbukit sampai Bergunung</span>
                            <span class="font-mono font-bold text-white tabular-nums">25%</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-white/15 overflow-hidden">
                            <div class="bg-emerald-400 h-full rounded-full" style="width: 25%"></div>
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-white/10 grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <p class="text-slate-400 text-[11px]">Suhu Harian</p>
                        <p class="font-semibold text-white tabular-nums">26°C s.d. 31°C</p>
                    </div>
                    <div>
                        <p class="text-slate-400 text-[11px]">Musim Hujan</p>
                        <p class="font-semibold text-white">Juli s.d. Oktober</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-6" data-reveal="left" style="--reveal-delay: 80ms">
            <div class="rounded-xl border border-slate-200 overflow-hidden bg-slate-100">
                <img src="{{ asset('img/wilayah.webp') }}" width="800" height="600"
                    alt="Peta Administrasi Desa Camplong II"
                    class="w-full aspect-[4/3] object-cover">
                <div class="px-4 py-3 bg-white border-t border-slate-200 flex items-center justify-between gap-2">
                    <span class="text-xs font-medium text-slate-600">Peta Administrasi Desa Camplong II</span>
                    <button type="button" x-data
                        @click="$dispatch('open-preview-modal', { title: 'Peta Wilayah Desa Camplong II', url: {{ Js::from(asset('img/wilayah.webp')) }} })"
                        class="text-xs font-semibold text-desa-700 hover:underline">
                        Perbesar Peta
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Struktur Kewilayahan Dusun --}}
    <div class="pt-6 border-t border-slate-200" data-reveal="up">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <h2 class="text-base font-bold text-slate-900">Pembagian Wilayah Dusun</h2>
            <span class="text-[11px] text-slate-500">Sumber: Profil Desa Camplong II (Maret 2024)</span>
        </div>

        @php
            $dusuns = [
                ['I', '6 RT', '3 RW'], ['II', '3 RT', '1 RW'], ['III', '2 RT', '2 RW'],
                ['IV', '2 RT', '1 RW'], ['V', '5 RT', '2 RW'], ['VI', '4 RT', '2 RW'],
            ];
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            @foreach($dusuns as $dusun)
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5 text-center hover:border-blue-600/40 hover:bg-white transition-colors">
                    <p class="text-sm font-bold text-slate-900">Dusun {{ $dusun[0] }}</p>
                    <p class="mt-1 text-xs font-medium text-slate-500 tabular-nums">{{ $dusun[1] }} &middot; {{ $dusun[2] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
