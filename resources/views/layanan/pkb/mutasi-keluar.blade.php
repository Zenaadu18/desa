@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        
        {{-- HEADER SECTION --}}
        <div class="mb-10">
           
            
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                        Prosedur <span class="text-orange-500 italic">Mutasi Keluar</span>
                    </h1>
                    <div class="flex items-center gap-3 mt-4">
                        <div class="h-2 w-24 bg-blue-900 rounded-full"></div>
                        <div class="h-2 w-8 bg-orange-500 rounded-full"></div>
                        <span class="ml-4 text-slate-400 text-[10px] font-bold uppercase tracking-[0.4em]">Pemindahan Antar SAMSAT</span>
                    </div>
                </div>
                
            </div>
        </div>

        {{-- GRID UTAMA: ALUR & DOKUMEN (DIUBAH MENJADI 2 KOLOM SEJAJAR / 50:50) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch mb-8">
            
            {{-- CARD KIRI: GAMBAR ALUR --}}
            <div class="flex flex-col h-full">
                <div class="relative group bg-white p-6 md:p-8 rounded-[3rem] shadow-2xl border border-white h-full flex flex-col justify-center overflow-hidden">
                    <div class="bg-slate-50 rounded-[2.5rem] p-6 border border-slate-100 flex items-center justify-center h-full relative overflow-hidden">
                        {{-- Watermark Decorative --}}
                        <i class="fas fa-exchange-alt absolute -right-10 -bottom-10 text-[15rem] text-slate-200/50 -rotate-12"></i>
                        
                        <img src="{{ asset('img/prosedur/mutasi-keluar.png') }}" 
                             alt="Alur Mutasi Keluar" 
                             class="max-w-full h-auto object-contain transform group-hover:scale-[1.03] transition-transform duration-700 relative z-10">
                    </div>
                </div>
            </div>

            {{-- CARD KANAN: DOKUMEN WAJIB --}}
            <div class="flex flex-col h-full">
                <div class="bg-white border border-slate-100 rounded-[3rem] p-8 md:p-10 shadow-2xl flex flex-col h-full relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-slate-50 rounded-full"></div>
                    
                    <div class="flex items-center gap-4 mb-10 relative z-10">
                        <div class="w-12 h-12 bg-blue-900 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-blue-900/20 rotate-3">
                            <i class="fas fa-copy text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-[12px] font-black text-blue-900 uppercase tracking-widest">Dokumen Wajib</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Kelengkapan Administrasi</p>
                        </div>
                    </div>
                    
                    <ul class="space-y-4 flex-grow relative z-10">
                        @php
                            $docs = [
                                ['icon' => 'fa-file-invoice', 'title' => 'STNK & BPKB Asli', 'desc' => 'Wajib dilampirkan keduanya'],
                                ['icon' => 'fa-id-card', 'title' => 'KTP Asli Pemilik Baru', 'desc' => 'Identitas pembeli/penerima'],
                                ['icon' => 'fa-pen-nib', 'title' => 'Kwitansi Jual Beli', 'desc' => 'Bermaterai cukup (10.000)'],
                                ['icon' => 'fa-check-double', 'title' => 'Hasil Cek Fisik', 'desc' => 'Verifikasi nomor rangka & mesin'],
                            ];
                        @endphp
                        
                        @foreach($docs as $doc)
                        <div class="p-4 bg-slate-50 hover:bg-orange-50 rounded-2xl border border-slate-100 transition-all duration-300 group">
                            <div class="flex items-center gap-4">
                                <div class="w-9 h-9 bg-white text-blue-900 rounded-xl flex items-center justify-center shadow-sm group-hover:bg-orange-500 group-hover:text-white transition-all">
                                    <i class="fas {{ $doc['icon'] }} text-[10px]"></i>
                                </div>
                                <div>
                                    <h4 class="font-black text-slate-800 text-xs uppercase tracking-wide group-hover:text-orange-600 transition-colors">{{ $doc['title'] }}</h4>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $doc['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        {{-- GRID BAWAH: INFO & CATATAN (SAME HEIGHT) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
            {{-- INFO PENTING --}}
            <div class="flex flex-col h-full">
                <div class="bg-blue-900 rounded-[2.5rem] p-8 md:p-10 text-white shadow-2xl relative overflow-hidden group h-full flex flex-col justify-center">
                    <i class="fas fa-truck-moving absolute -right-6 -bottom-6 text-9xl text-white/5 group-hover:translate-x-4 transition-transform duration-1000"></i>
                    
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></div>
                        <h3 class="text-[10px] font-black text-orange-400 uppercase tracking-[0.3em]">Estimasi & Verifikasi</h3>
                    </div>
                    
                    <p class="text-sm font-medium leading-relaxed italic text-blue-50/90 relative z-10 text-justify">
                        "Proses Mutasi Keluar memerlukan waktu verifikasi database antar daerah. Pastikan tidak ada tunggakan pajak sebelum mengajukan berkas ke <span class="text-orange-400 font-bold underline">Loket Mutasi</span> SAMSAT asal."
                    </p>
                </div>
            </div>

            {{-- CATATAN FOTOKOPI --}}
            <div class="flex flex-col h-full">
                <div class="bg-orange-100 border-2 border-dashed border-orange-200 p-8 rounded-[2.5rem] flex items-center gap-6 h-full relative overflow-hidden">
                    <div class="w-14 h-14 bg-orange-500 text-white rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg rotate-3 group-hover:rotate-0 transition-transform">
                        <i class="fas fa-print text-xl"></i>
                    </div>
                    <div class="flex-grow">
                        <p class="text-orange-950 text-[11px] font-black uppercase tracking-wider leading-tight mb-1 italic text-center">
                            Wajib Menyiapkan Fotokopi Dokumen Sebanyak <span class="text-3xl block mt-2 not-italic font-black text-orange-600">3X RANGKAP</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection