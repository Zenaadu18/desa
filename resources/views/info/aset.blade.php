@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-16 px-4">
    <div class="max-w-6xl mx-auto">
        
        {{-- HEADER SECTION --}}
        <div class="mb-16">
            <div class="flex items-center gap-3 mb-4">
                <div class="h-1 w-12 bg-blue-600 rounded-full"></div>
                <span class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-600">Portal Inventaris BMD</span>
            </div>
            <h1 class="text-5xl md:text-6xl font-black text-slate-900 uppercase tracking-tighter leading-none italic">
                Info <span class="text-blue-600">Aset</span> Daerah
            </h1>
            <p class="text-slate-500 mt-4 font-bold text-lg max-w-2xl">Transparansi Pengelolaan Barang Milik Daerah (BMD) Provinsi NTT</p>
        </div>

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-20">
            {{-- Card 1 --}}
            <div class="group relative bg-blue-900 p-10 rounded-[3rem] text-white shadow-2xl shadow-blue-900/30 transition-all hover:-translate-y-2">
                <div class="absolute top-0 right-0 p-6 opacity-10 group-hover:rotate-12 transition-transform">
                    <i class="fas fa-coins text-6xl"></i>
                </div>
                <p class="text-blue-300 text-[10px] font-black uppercase tracking-[0.3em] mb-4">Total Nilai Aset</p>
                <h3 class="text-4xl font-black italic tracking-tighter">Rp 12,4 <span class="text-xl not-italic text-blue-300">Triliun</span></h3>
            </div>

            {{-- Card 2 --}}
            <div class="group bg-white border border-slate-200 p-10 rounded-[3rem] shadow-xl shadow-slate-200/50 transition-all hover:-translate-y-2">
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.3em] mb-4">Total Item Aset</p>
                <h3 class="text-4xl font-black text-slate-900 italic tracking-tighter">15.500 <span class="text-xl not-italic text-slate-400 font-bold uppercase">Unit</span></h3>
            </div>

            {{-- Card 3 --}}
            <div class="group bg-white border border-slate-200 p-10 rounded-[3rem] shadow-xl shadow-slate-200/50 transition-all hover:-translate-y-2">
                <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.3em] mb-4">Indeks Kondisi</p>
                <div class="flex items-end gap-3">
                    <h3 class="text-5xl font-black text-emerald-500 italic tracking-tighter">92%</h3>
                    <span class="text-[10px] font-black text-emerald-600 uppercase tracking-widest mb-2 leading-none italic">Sangat Baik</span>
                </div>
            </div>
        </div>

        {{-- SECTION TITLE --}}
        <div class="flex items-center justify-between mb-10">
            <h2 class="text-3xl font-black text-slate-900 uppercase tracking-tighter flex items-center gap-4 italic">
                <span class="w-12 h-1 bg-blue-600 rounded-full"></span>
                Kategori Aset Daerah
            </h2>
        </div>
        
        {{-- CATEGORY GRID --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($kategori_aset as $aset)
            <div class="group bg-white border border-slate-100 p-10 rounded-[3.5rem] shadow-lg shadow-slate-200/40 hover:shadow-2xl hover:border-blue-600/30 transition-all duration-500 relative overflow-hidden">
                
                {{-- Decorative background icon --}}
                <div class="absolute -right-6 -bottom-6 text-slate-50 text-9xl font-black group-hover:text-blue-50 transition-colors pointer-events-none">
                    <i class="fas {{ $aset['ikon'] }}"></i>
                </div>

                <div class="w-16 h-16 bg-slate-900 text-white rounded-[1.5rem] flex items-center justify-center mb-8 shadow-xl shadow-slate-900/20 group-hover:bg-blue-600 group-hover:rotate-6 transition-all duration-500">
                    <i class="fas {{ $aset['ikon'] }} text-2xl font-black"></i>
                </div>

                <h4 class="text-2xl font-black text-slate-900 mb-6 uppercase tracking-tighter leading-tight relative z-10">{{ $aset['nama'] }}</h4>
                
                <div class="flex justify-between items-end mt-4 relative z-10">
                    <div class="flex flex-col">
                        <span class="text-slate-400 font-black text-[9px] uppercase tracking-widest mb-1 italic">Total Inventaris</span>
                        <span class="text-slate-900 font-black text-2xl tracking-tight italic">{{ $aset['jumlah'] }}</span>
                    </div>
                </div>

                <hr class="my-8 border-slate-50 relative z-10">

                <a href="#" class="relative z-10 text-blue-600 font-black text-[10px] uppercase tracking-[0.2em] flex items-center gap-3 hover:gap-5 transition-all">
                    Eksplorasi Detail <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            @endforeach
        </div>

        {{-- CALL TO ACTION (PPID) --}}
        <div class="mt-24 relative bg-slate-900 rounded-[4rem] p-12 md:p-20 overflow-hidden shadow-3xl shadow-slate-900/40">
            {{-- Decorative shape --}}
            <div class="absolute top-0 right-0 w-1/3 h-full bg-blue-600 -skew-x-12 translate-x-20 opacity-20"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-12">
                <div class="max-w-xl text-center md:text-left">
                    <h3 class="text-3xl font-black text-white mb-4 uppercase tracking-tighter italic">Butuh Data Lebih Spesifik?</h3>
                    <p class="text-slate-400 font-bold text-lg leading-relaxed uppercase text-xs tracking-widest">
                        Ajukan permintaan data aset daerah untuk keperluan penelitian atau informasi publik melalui Portal <span class="text-blue-400">PPID Desa Camplong II</span>.
                    </p>
                </div>
                <a href="#" class="group bg-blue-600 hover:bg-orange-500 text-white px-12 py-5 rounded-[2rem] font-black text-[10px] uppercase tracking-[0.3em] transition-all shadow-xl shadow-blue-600/20 active:scale-95 whitespace-nowrap">
                    Hubungi Kami <i class="fas fa-paper-plane ml-2 group-hover:translate-x-2 transition-transform"></i>
                </a>
            </div>
        </div>

    </div>
</div>

<style>
    /* Custom shadow untuk efek kedalaman */
    .shadow-3xl {
        box-shadow: 0 40px 80px -15px rgba(15, 23, 42, 0.4);
    }
</style>
@endsection