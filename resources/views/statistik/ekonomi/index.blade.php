@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
@php 
    // Proteksi data agar tidak terjadi error pembagian nol
    $totalJiwa = \App\Models\Penduduks::count() ?: 3627;
    $totalKK = 1344;
    $kkMiskin = 423;
    $kkReguler = $totalKK - $kkMiskin;
@endphp

<div class="bg-[#f8fafc] min-h-screen pb-24 font-['Plus_Jakarta_Sans',sans-serif]">
    {{-- Modern Header dengan Animated Mesh Gradient --}}
    <div class="bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 pt-24 pb-52 px-6 text-center relative overflow-hidden">
        {{-- Dekorasi Latar Belakang --}}
        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(#4f46e5 1px, transparent 1px); background-size: 30px 30px;"></div>
         <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:20px_20px]"></div>
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-500/20 rounded-full blur-[120px] -mr-40 -mt-40"></div>
        
        <div class="relative z-10">
            <span class="inline-block px-4 py-1.5 mb-4 border border-blue-400/30 rounded-full bg-blue-500/10 backdrop-blur-md text-[10px] font-black text-blue-300 uppercase tracking-[0.3em]">
                Economic Insights 2026
            </span>
            <h1 class="text-5xl md:text-6xl font-[900] text-white uppercase italic tracking-tighter leading-none mb-4">
                Potensi <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-amber-200">Ekonomi</span>
            </h1>
            <p class="text-blue-200/60 max-w-lg mx-auto text-xs font-medium leading-relaxed">
                Analisis struktur mata pencaharian dan pemetaan kesejahteraan keluarga untuk mendukung kemandirian ekonomi desa.
            </p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 -mt-36 space-y-10 relative z-20">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            {{-- Bagian Kiri: Tabel Pekerjaan (8 Kolom) --}}
            <div class="lg:col-span-8 bg-white rounded-[3.5rem] p-10 md:p-14 shadow-[0_40px_80px_-15px_rgba(0,0,0,0.05)] border border-white/50">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-4">
                    <div>
                        <h4 class="text-blue-900 font-black uppercase text-xs tracking-[0.2em] mb-1 italic">Struktur Profesi Masyarakat Desa Camplong 2</h4>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Klasifikasi Berdasarkan Jiwa</p>
                    </div>
                    <div class="px-6 py-3 bg-slate-50 rounded-2xl border border-slate-100">
                        <span class="text-[10px] font-black text-slate-400 uppercase block mb-1">Populasi Terdaftar</span>
                        <span class="text-xl font-[900] text-blue-900 italic">{{ number_format($totalJiwa) }} <small class="text-xs not-italic text-slate-400">Jiwa</small></span>
                    </div>
                </div>

                <div class="space-y-8">
                    @foreach($pekerjaan as $p)
                    @php $persen = ($totalJiwa > 0) ? ($p->total / $totalJiwa) * 100 : 0; @endphp
                    <div class="group cursor-default">
                        <div class="flex justify-between items-end mb-3 px-1">
                            <div class="flex items-center gap-3">
                                <div class="w-1.5 h-1.5 rounded-full bg-orange-500 group-hover:scale-150 transition-transform"></div>
                                <span class="text-xs font-black text-slate-600 uppercase tracking-tight group-hover:text-blue-900 transition-colors">{{ $p->pekerjaan }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-lg font-[900] text-blue-900 italic leading-none">{{ number_format($p->total) }}</span>
                                <span class="text-[10px] font-black text-orange-500 ml-2 italic">{{ number_format($persen, 1) }}%</span>
                            </div>
                        </div>
                        {{-- Progress Bar Modern --}}
                        <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden p-[2px]">
                            <div class="bg-gradient-to-r from-blue-900 via-blue-700 to-indigo-500 h-full rounded-full transition-all duration-1000 group-hover:brightness-110" 
                                 style="width: {{ $persen }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-16 p-10 bg-gradient-to-br from-blue-50 to-indigo-50/30 rounded-[2.5rem] border border-blue-100/50 relative">
                    <i class="fas fa-quote-left absolute top-6 left-6 text-blue-200 text-3xl opacity-50"></i>
                    <p class="text-xs text-blue-900/70 leading-relaxed text-justify italic font-medium relative z-10 pl-4">
                        Dominasi sektor <strong>Pertanian (82.38%)</strong> mengukuhkan Desa Camplong II sebagai lumbung agraris. Fokus pengembangan selanjutnya adalah hilirisasi produk tani guna meningkatkan nilai tambah ekonomi bagi masyarakat lokal.
                    </p>
                </div>
            </div>

            {{-- Bagian Kanan: Sidebar Kesejahteraan (4 Kolom) --}}
            <div class="lg:col-span-4 space-y-8">
                
                {{-- Card Persentase Miskin --}}
                <div class="bg-slate-900 rounded-[3rem] p-10 text-white shadow-2xl shadow-blue-900/20 relative overflow-hidden group">
                    <div class="absolute -right-10 -bottom-10 opacity-10 group-hover:scale-110 transition-transform duration-700">
                        <i class="fas fa-chart-pie text-[15rem] italic text-white"></i>
                    </div>
                    
                    <div class="relative z-10">
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] mb-6 text-blue-400 italic">Tingkat Kesejahteraan</p>
                        <div class="flex items-baseline gap-2 mb-4">
                            <h2 class="text-6xl font-[900] italic tracking-tighter">{{ number_format(($kkMiskin/$totalKK)*100, 1) }}%</h2>
                            <span class="text-xs font-bold text-blue-300 uppercase tracking-widest">KK Miskin</span>
                        </div>
                        <div class="w-full bg-white/10 h-1 rounded-full mb-6">
                            <div class="bg-orange-500 h-full" style="width: {{ ($kkMiskin/$totalKK)*100 }}%"></div>
                        </div>
                        <p class="text-[11px] font-medium text-slate-400 leading-snug">
                            Terdapat <span class="text-white font-bold">{{ $kkMiskin }}</span> keluarga dari total <span class="text-white font-bold">{{ $totalKK }}</span> KK yang tergolong dalam kategori prasejahtera.
                        </p>
                    </div>
                </div>

                {{-- Detail Rincian KK --}}
                <div class="bg-white rounded-[3rem] p-10 shadow-xl border border-slate-100">
                    <h5 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-8 text-center border-b border-slate-50 pb-4">
                        Database Keluarga
                    </h5>
                    <div class="space-y-6">
                        <div class="flex justify-between items-center group">
                            <span class="text-[10px] font-black text-slate-400 uppercase group-hover:text-blue-900 transition-colors">Total Kepala Keluarga</span>
                            <span class="text-2xl font-[900] text-blue-900 italic leading-none">{{ number_format($totalKK) }}</span>
                        </div>
                        <div class="flex justify-between items-center group">
                            <span class="text-[10px] font-black text-slate-400 uppercase group-hover:text-red-500 transition-colors">Keluarga Prasejahtera</span>
                            <span class="text-2xl font-[900] text-red-600 italic leading-none">{{ number_format($kkMiskin) }}</span>
                        </div>
                        <div class="flex justify-between items-center group border-t border-slate-50 pt-6">
                            <span class="text-[10px] font-black text-slate-400 uppercase group-hover:text-green-600 transition-colors">Keluarga Sejahtera</span>
                            <span class="text-2xl font-[900] text-emerald-600 italic leading-none">{{ number_format($kkReguler) }}</span>
                        </div>
                    </div>
                </div>
                
                
            </div>
        </div>

    </div>
</div>
@endsection