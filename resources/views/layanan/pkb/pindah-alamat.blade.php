@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4 md:px-8 text-black">
    <div class="max-w-7xl mx-auto">
        
        {{-- HEADER SECTION --}}
        <div class="mb-10">
          
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                        Pindah <span class="text-orange-500 italic">Alamat (1 Wilayah)</span>
                    </h1>
                    <div class="flex items-center gap-3 mt-4">
                        <div class="h-2 w-24 bg-blue-900 rounded-full"></div>
                        <div class="h-2 w-8 bg-orange-500 rounded-full"></div>
                        <span class="ml-4 text-slate-400 text-[10px] font-bold uppercase tracking-[0.4em]">Update Domisili Kendaraan</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- GRID UTAMA: ALUR & SYARAT (SIMETRIS 50:50) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch mb-8">
            
            {{-- CARD KIRI: GAMBAR ALUR --}}
            <div class="flex flex-col h-full">
                <div class="relative group bg-white p-6 md:p-8 rounded-[3rem] shadow-2xl border border-white h-full flex flex-col justify-center overflow-hidden">
                    <div class="absolute top-8 left-8 z-10">
                        <span class="bg-blue-900 text-white text-[9px] font-black px-4 py-2 rounded-xl shadow-lg uppercase tracking-widest flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-orange-400"></i> Intra-SAMSAT
                        </span>
                    </div>

                    <div class="bg-slate-50 rounded-[2.5rem] p-6 border border-slate-100 flex items-center justify-center h-full relative overflow-hidden">
                        {{-- Decorative Watermark --}}
                        <i class="fas fa-home absolute -right-10 -bottom-10 text-[15rem] text-slate-200/40 rotate-12"></i>
                        
                        <img src="{{ asset('img/prosedur/pindah-alamat.png') }}" 
                             alt="Alur Pindah Alamat" 
                             class="max-w-full h-auto object-contain transform group-hover:scale-[1.03] transition-transform duration-700 relative z-10">
                    </div>
                </div>
            </div>

            {{-- CARD KANAN: PERSYARATAN DOKUMEN --}}
            <div class="flex flex-col h-full">
                <div class="bg-white border border-slate-100 rounded-[3rem] p-8 md:p-10 shadow-2xl flex flex-col h-full relative overflow-hidden">
                    <div class="flex items-center gap-4 mb-10 relative z-10">
                        <div class="w-12 h-12 bg-blue-900 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-blue-900/20 rotate-3">
                            <i class="fas fa-folder-open text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-[12px] font-black text-blue-900 uppercase tracking-widest">Persyaratan Dokumen</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Wajib Dibawa (Asli)</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4 flex-grow relative z-10">
                        @php
                            $requirements = [
                                ['icon' => 'fa-home', 'title' => 'Kartu Keluarga (KK)', 'desc' => 'Sesuai dengan alamat domisili baru'],
                                ['icon' => 'fa-id-card', 'title' => 'KTP Asli', 'desc' => 'Identitas pemilik yang sah'],
                                ['icon' => 'fa-file-invoice', 'title' => 'STNK & BPKB Asli', 'desc' => 'Data kendaraan lama untuk pembaruan'],
                                ['icon' => 'fa-tools', 'title' => 'Cek Fisik Kendaraan', 'desc' => 'Verifikasi fisik di SAMSAT domisili'],
                            ];
                        @endphp
                        
                        @foreach($requirements as $req)
                        <div class="p-5 bg-slate-50 hover:bg-orange-50 rounded-2xl border border-slate-100 transition-all duration-300 group">
                            <div class="flex items-center gap-5">
                                <div class="w-10 h-10 bg-white text-blue-900 rounded-xl flex items-center justify-center shadow-sm group-hover:bg-orange-500 group-hover:text-white transition-all">
                                    <i class="fas {{ $req['icon'] }} text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-black text-slate-800 text-xs uppercase tracking-wide group-hover:text-orange-600 transition-colors">{{ $req['title'] }}</h4>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $req['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- GRID BAWAH: INFO & CATATAN --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
            {{-- INFO PENTING --}}
            <div class="flex flex-col h-full">
                <div class="bg-blue-900 rounded-[2.5rem] p-8 md:p-10 text-white shadow-xl relative overflow-hidden group h-full flex flex-col justify-center">
                    <i class="fas fa-info-circle absolute -right-6 -bottom-6 text-9xl text-white/5"></i>
                    
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></div>
                        <h3 class="text-[10px] font-black text-orange-400 uppercase tracking-[0.3em]">Ketentuan Cek Fisik</h3>
                    </div>
                    
                    <p class="text-sm font-medium leading-relaxed italic text-blue-50/90 relative z-10 text-justify">
                        "Meskipun masih dalam satu wilayah SAMSAT, kendaraan <span class="text-orange-400 font-bold underline">wajib dihadirkan</span> untuk cek fisik ulang guna memastikan kesesuaian data identitas kendaraan dengan alamat baru."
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
                            Semua Berkas Asli Wajib Disertakan <br>
                            <span class="text-2xl block mt-2 not-italic font-black text-orange-600 tracking-tighter">FOTOKOPI SEBANYAK 1X</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection