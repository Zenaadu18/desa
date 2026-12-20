@extends('layouts.app')
@section('no-hero')
@endsection

@section('content')
@php
// Gunakan total penduduk hidup dari controller (fallback ke Penduduks::hidup())
$totalPenduduk = $totalPenduduk ?? \App\Models\Penduduks::hidup()->count();
@endphp

<div class="bg-[#f8fafc] min-h-screen pb-24 font-['Plus_Jakarta_Sans',sans-serif]">
    {{-- Header Section --}}
    <div class="bg-gradient-to-br from-blue-900 via-blue-900 to-indigo-900 pt-20 pb-48 px-6 text-center relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:20px_20px]"></div>
        <div class="relative z-10">
            <h1 class="text-4xl md:text-5xl font-[900] text-white uppercase italic tracking-tighter leading-none">Program Bantuan Sosial</h1>
            <p class="text-blue-400 mt-4 text-[10px] font-black uppercase tracking-[0.4em]">Daftar Penerima Bantuan</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 -mt-32 space-y-10 relative z-20">
        {{-- Tabel Data & Grafik --}}
        <div class="bg-white rounded-[3.5rem] p-10 md:p-14 shadow-2xl shadow-orange-500/10 border border-white">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">

                {{-- Bagian Tabel --}}
                <div class="space-y-8">
                    <h4
                        class="text-blue-900 font-black uppercase text-xs tracking-widest border-l-4 border-orange-500 pl-4">
                        Rincian Penerima Manfaat</h4>
                    <div class="overflow-hidden rounded-[2rem] border border-slate-100">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50 text-[10px] font-black text-slate-400 uppercase">
                                <tr>
                                    <th class="px-6 py-4">Jenis Bantuan</th>
                                    <th class="px-6 py-4">Jumlah</th>
                                    <th class="px-6 py-4 text-right">Cakupan</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm font-bold text-blue-900 divide-y divide-slate-50">
                                @foreach($bansos as $label => $jumlah)
                                @php $persen = ($totalPenduduk > 0) ? ($jumlah / $totalPenduduk) * 100 : 0; @endphp
                                <tr>
                                    <td class="px-6 py-5 uppercase text-[11px]">{{ $label }}</td>
                                    <td class="px-6 py-5 font-black text-lg italic">{{ number_format($jumlah) }} <span
                                            class="text-[10px] font-normal not-italic text-slate-400">Jiwa</span></td>
                                    <td class="px-6 py-5 text-right font-black text-orange-500">{{
                                        number_format($persen, 2) }}%</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Bagian Penjelasan & Visual --}}
                <div class="space-y-8">
                    <div
                        class="p-8 bg-gradient-to-br from-slate-50 to-orange-50 rounded-[2.5rem] border border-orange-100">
                        <h5 class="text-blue-900 font-black uppercase text-[10px] mb-4 tracking-widest">Analisis
                            Penyaluran</h5>
                        <p class="text-xs text-slate-600 leading-relaxed text-justify italic">
                            "Berdasarkan data terbaru dari total <strong>{{ number_format($totalPenduduk) }}</strong>
                            penduduk yang terdaftar di database, penyaluran bantuan sosial difokuskan pada keluarga yang
                            memenuhi kriteria hasil Musyawarah Desa. Persentase cakupan bantuan ini memastikan
                            intervensi pemerintah desa tepat sasaran bagi masyarakat yang membutuhkan."
                        </p>
                    </div>

                    {{-- Info Card Kecil --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-6 bg-blue-900 rounded-3xl text-white">
                            <p class="text-[9px] font-bold opacity-60 uppercase mb-1">Total Penduduk</p>
                            <h3 class="text-2xl font-black italic">{{ number_format($totalPenduduk) }}</h3>
                        </div>
                        <div class="p-6 bg-white border border-slate-100 rounded-3xl shadow-sm">
                            <p class="text-[9px] font-bold text-slate-400 uppercase mb-1 text-orange-500">Status Data
                            </p>
                            <h3 class="text-xl font-black text-blue-900 italic">Terverifikasi</h3>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection