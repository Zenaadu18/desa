@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-blue-900 pt-20 pb-32 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <div class="inline-block px-4 py-1 bg-orange-500 rounded-full text-[10px] font-black text-white uppercase tracking-[0.3em] mb-4">Pembangunan Partisipatif</div>
            <h1 class="text-4xl font-black text-white uppercase italic tracking-tighter">LPM</h1>
            <p class="text-blue-200 mt-4 text-sm leading-relaxed opacity-80">Lembaga Pemberdayaan Masyarakat Desa Camplong II berfokus pada perencanaan dan penggerak pembangunan secara gotong royong.</p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-6 -mt-16">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Tugas & Fungsi --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100">
                    <h4 class="text-blue-900 font-black uppercase text-xs mb-6 flex items-center gap-2">
                        <i class="fas fa-tasks text-orange-500"></i> Tugas & Fungsi Utama
                    </h4>
                    <ul class="space-y-4 text-sm text-gray-600 leading-relaxed">
                        <li class="flex gap-3"><i class="fas fa-check-circle text-blue-900 mt-1"></i> Menyusun rencana pembangunan desa yang partisipatif.</li>
                        <li class="flex gap-3"><i class="fas fa-check-circle text-blue-900 mt-1"></i> Menggerakkan swadaya gotong royong masyarakat.</li>
                        <li class="flex gap-3"><i class="fas fa-check-circle text-blue-900 mt-1"></i> Melaksanakan dan mengendalikan pembangunan.</li>
                    </ul>
                </div>
            </div>

            {{-- Struktur Singkat --}}
            <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-slate-100">
                <h4 class="text-blue-900 font-black uppercase text-xs mb-6">Ketua LPM</h4>
                <div class="text-center">
                    <div class="w-24 h-24 mx-auto rounded-2xl bg-slate-100 mb-4 overflow-hidden">
                        <img src="/img/default.png" class="w-full h-full object-cover">
                    </div>
                    <h5 class="font-bold text-blue-900 uppercase">Nama Ketua</h5>
                    <p class="text-[10px] text-orange-500 font-black mt-1">PERIODE 2023 - 2028</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection