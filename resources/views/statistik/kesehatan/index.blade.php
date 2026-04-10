@extends('layouts.app')
@section('no-hero')
@endsection
@section('content')
@php $totalPenduduk = \App\Models\Penduduks::count(); @endphp

<div class="bg-[#f8fafc] min-h-screen pb-24">
    <div class="bg-blue-900 pt-20 pb-40 px-6 text-center text-white">
        <h1 class="text-4xl font-[900] uppercase italic tracking-tighter text-transparent bg-clip-text bg-gradient-to-r from-white to-blue-300">Indikator Kesehatan</h1>
        <p class="text-blue-400 mt-2 text-[10px] font-bold uppercase tracking-[0.3em]">Pemantauan Kualitas Hidup Masyarakat</p>
    </div>

    <div class="max-w-7xl mx-auto px-6 -mt-24">
        <div class="bg-white rounded-[3.5rem] p-12 shadow-2xl shadow-blue-900/5 border border-slate-50">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                {{-- Data List --}}
                <div class="lg:col-span-2 space-y-10">
                    <h4 class="text-blue-900 font-black uppercase text-xs tracking-widest italic">Tabel Capaian Kesehatan</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($kesehatan as $label => $val)
                        @php $persen = ($totalPenduduk > 0) ? ($val / $totalPenduduk) * 100 : 0; @endphp
                        <div class="p-8 rounded-[2.5rem] bg-slate-50 border border-slate-100 hover:bg-blue-50 transition-all group">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4 group-hover:text-blue-500">{{ $label }}</p>
                            <div class="flex items-end gap-3">
                                <h2 class="text-4xl font-[900] text-blue-900 italic leading-none">{{ number_format($val) }}</h2>
                                <span class="text-xs font-bold text-slate-400">Jiwa</span>
                            </div>
                            <div class="mt-6 flex items-center gap-4">
                                <div class="flex-grow bg-slate-200 h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-blue-900 h-full" style="width: {{ $persen }}%"></div>
                                </div>
                                <span class="text-xs font-black text-orange-500 italic">{{ number_format($persen, 2) }}%</span>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Deskripsi Bawah --}}
                    <div class="p-10 bg-white border-2 border-dashed border-slate-100 rounded-[3rem]">
                        <h5 class="text-sm font-black text-blue-900 uppercase mb-4 tracking-tighter italic">Interpretasi Data Kesehatan</h5>
                        <p class="text-xs text-slate-500 leading-relaxed text-justify">
                            Pemantauan kesehatan difokuskan pada angka stunting dan kepemilikan BPJS sebagai indikator utama kesejahteraan. Data <strong>{{ number_format($totalPenduduk) }}</strong> penduduk ini digunakan oleh kader posyandu dan tenaga kesehatan desa untuk melakukan intervensi dini, terutama pada kelompok rentan balita dan lansia di Desa Camplong II.
                        </p>
                    </div>
                </div>

                {{-- Sidebar Info --}}
                <div class="bg-slate-900 rounded-[3rem] p-10 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/20 rounded-full blur-3xl"></div>
                    <div class="relative z-10">
                        <i class="fas fa-microscope text-3xl text-blue-400 mb-6"></i>
                        <h4 class="text-xl font-black uppercase italic mb-6">Metode Pengumpulan</h4>
                        <ul class="space-y-6 text-[11px] font-medium text-slate-400">
                            <li class="flex gap-3"><span class="text-blue-400">01.</span> Survey Langsung Kader Posyandu</li>
                            <li class="flex gap-3"><span class="text-blue-400">02.</span> Sinkronisasi Data BPJS Kesehatan</li>
                            <li class="flex gap-3"><span class="text-blue-400">03.</span> Laporan Bulanan KPM Stunting</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection