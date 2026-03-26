@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        
        {{-- HEADER SECTION --}}
        <div class="mb-10">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                        Pendaftaran <span class="text-orange-500 italic">Kendaraan Baru</span>
                    </h1>
                    <div class="flex items-center gap-3 mt-4">
                        <div class="h-2 w-24 bg-blue-900 rounded-full"></div>
                        <div class="h-2 w-8 bg-orange-500 rounded-full"></div>
                        <span class="ml-4 text-slate-400 text-[10px] font-bold uppercase tracking-[0.4em]">Registrasi Pertama Kali</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- GRID UTAMA: ALUR & PERSYARATAN (SAME HEIGHT) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch mb-8">
            
            {{-- SISI KIRI: GAMBAR ALUR --}}
            <div class="lg:col-span-7 flex flex-col h-full">
                <div class="relative group bg-white p-6 md:p-8 rounded-[2.5rem] shadow-xl border border-white h-full flex flex-col justify-center overflow-hidden">
                    {{-- Badge Status --}}
                    <div class="absolute top-8 right-8 z-10">
                        <span class="bg-blue-900 text-white text-[9px] font-black px-5 py-2.5 rounded-xl shadow-lg uppercase tracking-widest flex items-center gap-2">
                            <i class="fas fa-star text-orange-400"></i> Unit Baru
                        </span>
                    </div>

                    <div class="bg-slate-50 rounded-3xl p-6 border border-slate-100 flex items-center justify-center h-full">
                        <img src="{{ asset('img/prosedur/kendaraan-baru.png') }}" 
                             alt="Alur Kendaraan Baru" 
                             class="max-w-full h-auto object-contain transform group-hover:scale-105 transition-transform duration-700">
                    </div>
                </div>
            </div>

            {{-- SISI KANAN: PERSYARATAN TEKNIS --}}
            <div class="lg:col-span-5 flex flex-col h-full">
                <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 md:p-10 shadow-xl flex flex-col h-full relative overflow-hidden">
                    {{-- Decorative Background --}}
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-slate-50 rounded-full"></div>
                    
                    <div class="flex items-center gap-4 mb-10 relative z-10">
                        <div class="w-12 h-12 bg-orange-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/20 rotate-3">
                            <i class="fas fa-file-invoice text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-[12px] font-black text-blue-900 uppercase tracking-widest">Persyaratan Teknis</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Dokumen Kelengkapan Unit</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4 flex-grow relative z-10">
                        @php
                            $techItems = [
                                ['icon' => 'fa-file-contract', 'title' => 'Faktur & NIK Kendaraan', 'desc' => 'Dokumen asli dari dealer'],
                                ['icon' => 'fa-certificate', 'title' => 'SRUT & STCK', 'desc' => 'Sertifikat Uji Tipe Kendaraan'],
                                ['icon' => 'fa-microchip', 'title' => 'CBU (Form A)', 'desc' => 'Khusus kendaraan impor/built-up'],
                            ];
                        @endphp
                        
                        @foreach($techItems as $item)
                        <div class="group p-5 bg-slate-50 hover:bg-blue-900 rounded-2xl border border-slate-100 transition-all duration-300">
                            <div class="flex items-center gap-5">
                                <div class="w-10 h-10 bg-white text-blue-900 rounded-xl flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                                    <i class="fas {{ $item['icon'] }} text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-black text-slate-800 text-xs uppercase tracking-wide group-hover:text-white transition-colors">{{ $item['title'] }}</h4>
                                    <p class="text-[10px] font-bold text-slate-400 group-hover:text-blue-200 transition-colors uppercase tracking-tighter">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- GRID BAWAH: INFORMASI & CATATAN (SAME HEIGHT) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            {{-- INFO POLDA --}}
            <div class="lg:col-span-7 flex flex-col h-full">
                <div class="bg-blue-900 rounded-[2.5rem] p-8 md:p-10 text-white shadow-2xl shadow-blue-900/20 relative overflow-hidden group h-full flex flex-col justify-center">
                    <i class="fas fa-shield-alt absolute -right-6 -bottom-6 text-9xl text-white/5 group-hover:scale-110 transition-transform duration-1000"></i>
                    
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></div>
                        <h3 class="text-[10px] font-black text-orange-400 uppercase tracking-[0.3em]">Prosedur Kepolisian</h3>
                    </div>
                    
                    <p class="text-sm font-medium leading-relaxed italic text-blue-50/90 relative z-10">
                        "Proses cek fisik BPKB dilakukan secara mendalam di <span class="text-orange-400 font-bold underline">Unit Minops Lantas POLDA</span>. Pastikan data identitas pada NIK Kendaraan sinkron dengan data KTP pemilik."
                    </p>
                </div>
            </div>

            {{-- CATATAN TAMBAHAN --}}
            <div class="lg:col-span-5 flex flex-col h-full">
                <div class="bg-orange-50 border-2 border-dashed border-orange-200 p-8 rounded-[2.5rem] flex items-center gap-6 h-full relative overflow-hidden">
                    <div class="w-14 h-14 bg-white text-orange-500 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-md rotate-3 group-hover:rotate-0 transition-transform">
                        <i class="fas fa-id-card-alt text-xl"></i>
                    </div>
                    <div class="flex-grow">
                        <p class="text-orange-950 text-[11px] font-black uppercase tracking-wider leading-tight mb-1">Penting!</p>
                        <p class="text-orange-900 text-[10px] font-bold leading-relaxed opacity-80 uppercase tracking-tighter">
                            Wajib melampirkan KTP asli pemilik sesuai faktur untuk validasi database sistem Samsat Digital.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection