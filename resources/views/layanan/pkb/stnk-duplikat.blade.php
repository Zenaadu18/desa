@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4 md:px-8">
    <div class="max-w-7xl mx-auto">
        
        {{-- HEADER SECTION --}}
        <div class="mb-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                        STNK <span class="text-orange-500 italic">Duplikat / Kehilangan</span>
                    </h1>
                    <div class="flex items-center gap-3 mt-4">
                        <div class="h-2 w-24 bg-blue-900 rounded-full"></div>
                        <div class="h-2 w-8 bg-orange-500 rounded-full"></div>
                        <span class="ml-4 text-slate-400 text-[10px] font-bold uppercase tracking-[0.4em]">Prosedur Penerbitan Ulang</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- GRID UTAMA: ALUR & SYARAT KHUSUS (SAME HEIGHT) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch mb-8">
            
            {{-- SISI KIRI: GAMBAR ALUR --}}
            <div class="lg:col-span-7 flex flex-col h-full">
                <div class="relative group bg-white p-6 md:p-10 rounded-[2.5rem] shadow-xl border border-white h-full flex flex-col justify-center overflow-hidden">
                    {{-- Status Badge --}}
                    <div class="absolute top-8 left-8 z-10">
                        <span class="bg-red-600 text-white text-[9px] font-black px-4 py-2 rounded-xl shadow-lg uppercase tracking-widest flex items-center gap-2">
                            <i class="fas fa-exclamation-circle text-orange-300"></i> Status Kehilangan
                        </span>
                    </div>

                    <div class="bg-slate-50 rounded-3xl p-6 border border-slate-100 flex items-center justify-center h-full">
                        <img src="{{ asset('img/prosedur/stnk-duplikat.png') }}" 
                             alt="Alur STNK Duplikat" 
                             class="max-w-full h-auto object-contain transform group-hover:scale-105 transition-transform duration-700">
                    </div>
                </div>
            </div>

            {{-- SISI KANAN: SYARAT KHUSUS --}}
            <div class="lg:col-span-5 flex flex-col h-full">
                <div class="bg-white border border-slate-100 rounded-[2.5rem] p-8 md:p-10 shadow-xl flex flex-col h-full relative overflow-hidden">
                    {{-- Decorative Icon Background --}}
                    <i class="fas fa-search absolute -right-4 -top-4 text-9xl text-slate-50"></i>
                    
                    <div class="flex items-center gap-4 mb-10 relative z-10">
                        <div class="w-12 h-12 bg-red-600 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-red-200 rotate-3">
                            <i class="fas fa-file-contract text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-[12px] font-black text-blue-900 uppercase tracking-widest">Syarat Khusus</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Wajib Dilampirkan (Asli)</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4 flex-grow relative z-10">
                        @php
                            $specialItems = [
                                ['icon' => 'fa-bullhorn', 'title' => 'Laporan Polisi & BAP', 'desc' => 'Surat tanda lapor kehilangan'],
                                ['icon' => 'fa-newspaper', 'title' => 'Iklan Media Massa', 'desc' => 'Bukti pengumuman di koran'],
                                ['icon' => 'fa-university', 'title' => 'Rekomendasi Polda', 'desc' => 'Khusus dari Min Lantas'],
                                ['icon' => 'fa-tools', 'title' => 'Cek Fisik Kendaraan', 'desc' => 'Verifikasi nomor rangka/mesin'],
                            ];
                        @endphp
                        
                        @foreach($specialItems as $item)
                        <div class="p-5 bg-slate-50 rounded-2xl border border-slate-100 group hover:border-blue-900 transition-all duration-300">
                            <div class="flex items-center gap-5">
                                <div class="w-10 h-10 bg-white text-blue-900 rounded-xl flex items-center justify-center shadow-sm group-hover:bg-blue-900 group-hover:text-white transition-all">
                                    <i class="fas {{ $item['icon'] }} text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-black text-slate-800 text-xs uppercase tracking-wide">{{ $item['title'] }}</h4>
                                    <p class="text-[10px] font-bold text-slate-400 group-hover:text-blue-400 transition-colors uppercase tracking-tighter">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- GRID BAWAH: INFO PENTING (SAME HEIGHT) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
            {{-- INFO TAMBAHAN --}}
            <div class="lg:col-span-8 flex flex-col h-full">
                <div class="bg-blue-900 rounded-[2.5rem] p-8 md:p-10 text-white shadow-2xl relative overflow-hidden group h-full flex flex-col justify-center">
                    <i class="fas fa-info-circle absolute -right-6 -bottom-6 text-9xl text-white/5"></i>
                    
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></div>
                        <h3 class="text-[10px] font-black text-orange-400 uppercase tracking-[0.3em]">Ketentuan Pengesahan</h3>
                    </div>
                    
                    <p class="text-sm font-medium leading-relaxed italic text-blue-50/90 relative z-10 text-justify">
                        "Penerbitan STNK Duplikat memerlukan verifikasi data fisik kendaraan secara langsung di Samsat Digital NTT. Pastikan identitas pemilik masih berlaku dan sesuai dengan data di <span class="text-orange-400 font-bold underline">BPKB Asli</span>."
                    </p>
                </div>
            </div>

            {{-- WARNING BOX --}}
            <div class="lg:col-span-4 flex flex-col h-full">
                <div class="bg-orange-100/60 border-2 border-dashed border-orange-200 p-8 rounded-[2.5rem] flex items-center gap-6 h-full">
                    <div class="w-14 h-14 bg-orange-500 text-white rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg rotate-3">
                        <i class="fas fa-print text-xl"></i>
                    </div>
                    <div>
                        <p class="text-orange-950 text-[11px] font-black uppercase tracking-wider mb-1">Penting!</p>
                        <p class="text-orange-900 text-[10px] font-bold leading-tight opacity-80 uppercase tracking-tighter">
                            Wajib membawa BPKB asli dan seluruh berkas laporan untuk proses validasi akhir.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection