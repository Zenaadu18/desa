@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        
        {{-- BREADCRUMB & HEADER --}}
        <div class="mb-12">
 
            <div class="relative">
                <h1 class="text-4xl md:text-6xl font-black text-slate-900 uppercase tracking-tighter leading-tight">
                    Alur Bayar <span class="text-orange-500 italic">Pajak 1 Tahun</span>
                </h1>
                <div class="flex items-center gap-2 mt-2">
                    <div class="h-2 w-24 bg-blue-900 rounded-full"></div>
                    <div class="h-2 w-8 bg-orange-500 rounded-full"></div>
                    <span class="ml-4 text-slate-400 text-[10px] font-bold uppercase tracking-[0.4em]">Samsat Digital - BAPENDA NTT</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-stretch">
            
            {{-- SISI KIRI: GAMBAR ALUR (Dibuat Lebih Menonjol) --}}
            <div class="lg:col-span-7 flex flex-col">
                <div class="relative group h-full">
                    {{-- Decorative Background Glow --}}
                    <div class="absolute -inset-1 bg-gradient-to-tr from-blue-900 to-orange-500 rounded-[3rem] blur opacity-10 group-hover:opacity-25 transition duration-1000"></div>
                    
                    <div class="relative h-full bg-white p-4 md:p-8 rounded-[2.5rem] shadow-2xl border border-white flex flex-col justify-center">
                        <div class="overflow-hidden rounded-2xl bg-slate-50 border border-slate-100 p-6">
                            <img src="{{ asset('img/prosedur/1-tahun.png') }}" 
                                 alt="Alur Pajak 1 Tahun" 
                                 class="w-full h-auto transform group-hover:scale-105 transition-transform duration-700 ease-in-out">
                        </div>
                        
                        {{-- Tombol Perbesar --}}
                        <div class="mt-8 flex justify-center">
                            <button class="bg-blue-900 text-white px-8 py-3 rounded-2xl shadow-lg hover:bg-orange-500 transition-colors flex items-center gap-3 group/btn">
                                <i class="fas fa-search-plus text-orange-400 group-hover/btn:text-white transition-colors"></i>
                                <span class="text-[10px] font-black uppercase tracking-widest text-white">Lihat Gambar Resolusi Tinggi</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SISI KANAN: PERSYARATAN & PROSEDUR --}}
            <div class="lg:col-span-5 flex flex-col gap-6">
                
                {{-- Card Persyaratan --}}
                <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 md:p-10 shadow-xl shadow-slate-200/50 flex-grow relative overflow-hidden">
                    {{-- Watermark Icon --}}
                    <i class="fas fa-file-contract absolute -right-6 -top-6 text-8xl text-slate-50"></i>

                    <div class="inline-flex items-center gap-3 px-4 py-2 bg-blue-50 text-blue-900 rounded-xl mb-8">
                        <i class="fas fa-clipboard-check"></i>
                        <h3 class="text-[11px] font-black uppercase tracking-widest">Persyaratan Dokumen</h3>
                    </div>
                    
                    <ul class="space-y-5">
                        @php
                            $syarat = [
                                'STNK Asli (Bukan Fotocopy)', 
                                'Identitas Diri (KTP, SIM, Passport, KK Asli)', 
                                'Domisili (Khusus Atas Nama PT)', 
                                'Surat Kuasa (Bermaterai jika dikuasakan)'
                            ];
                        @endphp
                        @foreach($syarat as $s)
                        <li class="flex items-start gap-4 group">
                            <div class="mt-1 flex-shrink-0 w-6 h-6 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center group-hover:bg-orange-500 group-hover:text-white transition-all">
                                <i class="fas fa-check text-[10px]"></i>
                            </div>
                            <span class="font-bold text-slate-700 text-sm leading-tight tracking-tight">{{ $s }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Card Prosedur --}}
                <div class="bg-blue-900 rounded-[2.5rem] p-8 md:p-10 text-white shadow-2xl shadow-blue-900/30 relative overflow-hidden group">
                    {{-- Decorative Circle --}}
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                    
                    <h3 class="text-[10px] font-black text-orange-400 uppercase tracking-[0.3em] mb-4 flex items-center gap-2">
                        <div class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></div>
                        Langkah Pelayanan
                    </h3>
                    <p class="text-sm font-medium leading-relaxed text-justify text-blue-50/90 relative z-10 italic">
                        "Wajib Pajak membawa <span class="text-orange-400 font-black">STNK dan Identitas Asli</span>. Kunjungi Loket Pengesahan Tahunan untuk validasi, lalu selesaikan pembayaran di Loket Kasir."
                    </p>
                </div>
                
            </div>
        </div>

    </div>
</div>
@endsection