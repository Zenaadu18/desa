@extends('layouts.app') 
@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen py-16 px-4">
    <div class="max-w-6xl mx-auto">
        
        {{-- HEADER & SEARCH SECTION --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-12">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <span class="bg-blue-600 w-10 h-1 rounded-full"></span>
                    <span class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-600">JDIH Desa Camplong 2</span>
                </div>
                <h1 class="text-5xl font-black text-slate-900 uppercase tracking-tighter leading-none italic">
                    Daftar <span class="text-blue-600">Peraturan</span>
                </h1>
                <p class="text-slate-500 mt-4 font-bold text-lg">Basis regulasi Pemerintah Desa Camplong 2.</p>
            </div>
            
            {{-- SEARCH BAR MODERN --}}
            <div class="relative group">
                <input type="text" placeholder="Cari nomor atau judul peraturan..." 
                    class="w-full lg:w-[450px] bg-white border-none rounded-[2rem] px-8 py-5 text-slate-900 font-bold shadow-2xl shadow-slate-200/50 focus:ring-4 focus:ring-blue-600/10 transition-all placeholder:text-slate-300">
                <button class="absolute right-3 top-3 bg-slate-900 text-white w-12 h-12 rounded-2xl flex items-center justify-center hover:bg-blue-600 transition-all shadow-lg">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </div>

        {{-- TABLE CONTAINER --}}
        <div class="bg-white rounded-[3rem] shadow-2xl shadow-slate-200/60 border border-white overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 border-b border-slate-800">
                            <th class="px-10 py-8 text-[10px] font-black text-blue-200 uppercase tracking-[0.2em]">Regulasi & Deskripsi</th>
                            <th class="px-10 py-8 text-[10px] font-black text-blue-200 uppercase tracking-[0.2em] text-center">Klasifikasi</th>
                            <th class="px-10 py-8 text-[10px] font-black text-blue-200 uppercase tracking-[0.2em] text-center">Tahun</th>
                            <th class="px-10 py-8 text-[10px] font-black text-blue-200 uppercase tracking-[0.2em] text-center">Dokumen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($peraturan as $p)
                        <tr class="hover:bg-slate-50/80 transition-all group">
                            <td class="px-10 py-8">
                                <div class="flex flex-col gap-1">
                                    <span class="text-blue-600 font-black text-[11px] uppercase tracking-widest group-hover:translate-x-1 transition-transform inline-flex items-center gap-2">
                                        <i class="fas fa-gavel text-[9px]"></i> {{ $p['nomor'] }}
                                    </span>
                                    <span class="text-slate-800 font-black text-base leading-tight max-w-xl">{{ $p['tentang'] }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-8 text-center">
                                @php
                                    // Warna badge otomatis berdasarkan kata kunci (opsional)
                                    $kat = strtolower($p['kategori']);
                                    $color = str_contains($kat, 'pajak') ? 'bg-orange-50 text-orange-600 border-orange-100' : 
                                            (str_contains($kat, 'aset') ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-slate-50 text-slate-600 border-slate-100');
                                @endphp
                                <span class="{{ $color }} px-5 py-2 rounded-2xl text-[9px] font-black uppercase border tracking-widest">
                                    {{ $p['kategori'] }}
                                </span>
                            </td>
                            <td class="px-10 py-8 text-center">
                                <span class="text-slate-900 font-black text-sm italic">{{ $p['tahun'] }}</span>
                            </td>
                            <td class="px-10 py-8 text-center">
                                <a href="#" class="inline-flex items-center justify-center w-12 h-12 bg-white border-2 border-slate-100 text-slate-400 hover:border-blue-600 hover:text-blue-600 hover:shadow-xl hover:shadow-blue-600/20 rounded-2xl transition-all active:scale-90">
                                    <i class="fas fa-cloud-download-alt"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION MODERN --}}
            <div class="bg-slate-50/50 px-10 py-8 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-6">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                    Showing <span class="text-slate-900">1 - 5</span> of <span class="text-slate-900">24</span> Regulations
                </p>
                
                <div class="flex items-center gap-3">
                    <a href="#" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-200 text-slate-400 hover:text-blue-600 transition-all shadow-sm">
                        <i class="fas fa-chevron-left text-xs"></i>
                    </a>
                    <a href="#" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-blue-600 text-white font-black shadow-xl shadow-blue-600/30">1</a>
                    <a href="#" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-200 text-slate-900 font-black hover:bg-slate-100 transition-all">2</a>
                    <a href="#" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-200 text-slate-900 font-black hover:bg-slate-100 transition-all">3</a>
                    <span class="text-slate-300 font-black px-2">...</span>
                    <a href="#" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-white border border-slate-200 text-slate-400 hover:text-blue-600 transition-all shadow-sm">
                        <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- FOOTER HINT --}}
        <div class="mt-12 text-center">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.3em]">
                Dokumen resmi dikelola oleh <span class="text-slate-600">Biro Hukum Setda Provinsi NTT</span>
            </p>
        </div>
    </div>
</div>
@endsection