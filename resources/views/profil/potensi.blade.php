@extends('profil.layout')

@section('profil_content')
<div class="animate-slide-in max-w-6xl mx-auto pb-24">
    
    {{-- HEADER POTENSI --}}
    <div class="mb-16" data-aos="fade-up">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-12 h-1.5 bg-blue-900 rounded-full"></div>
            <div class="w-4 h-1.5 bg-orange-500 rounded-full"></div>
        </div>
        <h2 class="text-3xl md:text-4xl font-black text-blue-900 uppercase tracking-tighter">
            Potensi <span class="text-orange-500">Unggulan</span>
        </h2>
        <p class="text-gray-500 mt-3 font-medium text-sm md:text-base leading-relaxed uppercase tracking-widest">
            Kekayaan Alam dan Sumber Daya Desa Camplong II
        </p>
    </div>

    {{-- 1. POTENSI PARIWISATA (UTAMA) --}}
    <div class="mb-20" data-aos="fade-up">
        <div class="relative group overflow-hidden rounded-[3rem] shadow-2xl h-[500px]">
            {{-- Background Image TWA --}}
            <img src="https://images.unsplash.com/photo-1542332213-9b5a5a3fad35?auto=format&fit=crop&w=1200" 
                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="TWA Camplong">
            
            {{-- Overlay Gradasi --}}
            <div class="absolute inset-0 bg-gradient-to-t from-blue-950 via-blue-900/40 to-transparent"></div>

            {{-- Content --}}
            <div class="absolute bottom-0 left-0 p-8 md:p-12 z-20">
                <span class="bg-orange-500 text-white text-[10px] font-black px-4 py-1 rounded-full uppercase tracking-[0.2em] mb-4 inline-block">Destinasi Utama</span>
                <h3 class="text-white text-3xl md:text-5xl font-black italic uppercase tracking-tighter mb-4">Taman Wisata Alam <br>Camplong</h3>
                <p class="text-blue-100 max-w-xl text-sm md:text-base leading-relaxed opacity-90 mb-6 font-medium">
                    Kawasan konservasi hutan yang menawarkan kesejukan, kolam renang alami, dan gua-gua bersejarah. Menjadi jantung pariwisata yang mendukung ekonomi lokal warga desa.
                </p>
                <div class="flex gap-4">
                    <div class="flex items-center gap-2 text-orange-400 font-bold text-xs uppercase italic">
                        <i class="fas fa-check-circle"></i> Udara Sejuk
                    </div>
                    <div class="flex items-center gap-2 text-orange-400 font-bold text-xs uppercase italic">
                        <i class="fas fa-check-circle"></i> Flora & Fauna Endemik
                    </div>
                </div>
            </div>
            
            {{-- Floating Badge --}}
            <div class="absolute top-8 right-8 bg-white/10 backdrop-blur-md border border-white/20 p-4 rounded-2xl text-white text-center">
                <i class="fas fa-map-marker-alt text-orange-500 mb-1"></i>
                <p class="text-[9px] font-black uppercase tracking-widest leading-none">Lokasi Strategis</p>
                <p class="text-xs font-bold mt-1">Lintas Timor</p>
            </div>
        </div>
    </div>

    {{-- 2. POTENSI PERTANIAN & PETERNAKAN (GRID) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-20">
        
        {{-- Pertanian --}}
        <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm hover:shadow-xl transition-all group" data-aos="fade-right">
            <div class="flex justify-between items-start mb-8">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl group-hover:bg-emerald-600 group-hover:text-white transition-all">
                    <i class="fas fa-seedling"></i>
                </div>
                <span class="text-[10px] font-black text-emerald-600 uppercase tracking-widest bg-emerald-100 px-3 py-1 rounded-lg">Pertanian</span>
            </div>
            <h4 class="text-blue-900 font-black text-xl uppercase italic mb-3">Hortikultura & Perkebunan</h4>
            <p class="text-gray-500 text-sm leading-relaxed mb-6 font-medium">
                Tanah yang subur mendukung produksi jagung, kacang-kacangan, dan sayuran segar. Camplong II dikenal sebagai salah satu pemasok sayur untuk wilayah Fatuleu dan sekitarnya.
            </p>
            <div class="space-y-3">
                <div class="flex justify-between items-center text-xs font-bold border-b border-gray-50 pb-2">
                    <span class="text-gray-400 uppercase italic">Komoditas Utama</span>
                    <span class="text-blue-900">Jagung, Kelapa, Sayur</span>
                </div>
            </div>
        </div>

        {{-- Peternakan --}}
        <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm hover:shadow-xl transition-all group" data-aos="fade-left">
            <div class="flex justify-between items-start mb-8">
                <div class="w-14 h-14 bg-blue-50 text-blue-900 rounded-2xl flex items-center justify-center text-2xl group-hover:bg-blue-900 group-hover:text-white transition-all">
                    <i class="fas fa-cow"></i>
                </div>
                <span class="text-[10px] font-black text-blue-900 uppercase tracking-widest bg-blue-100 px-3 py-1 rounded-lg">Peternakan</span>
            </div>
            <h4 class="text-blue-900 font-black text-xl uppercase italic mb-3">Sentra Sapi Fatuleu</h4>
            <p class="text-gray-500 text-sm leading-relaxed mb-6 font-medium">
                Budaya peternakan sapi secara turun temurun menjadi pilar ekonomi. Sistem penggemukan sapi di Camplong II terus dikembangkan untuk memenuhi kebutuhan daging daerah.
            </p>
            <div class="space-y-3">
                <div class="flex justify-between items-center text-xs font-bold border-b border-gray-50 pb-2">
                    <span class="text-gray-400 uppercase italic">Jenis Ternak</span>
                    <span class="text-blue-900">Sapi Timor, Kambing</span>
                </div>
            </div>
        </div>

    </div>

    {{-- 3. EKONOMI KREATIF & BUMDES --}}
    <div class="bg-slate-900 rounded-[3rem] p-8 md:p-16 relative overflow-hidden" data-aos="zoom-in">
        {{-- Decor --}}
        <div class="absolute top-0 left-0 w-64 h-64 bg-orange-500/10 blur-[100px] rounded-full"></div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center relative z-10">
            <div>
                <h3 class="text-orange-500 font-black text-xs uppercase tracking-[0.3em] mb-4">Pemberdayaan Warga</h3>
                <h4 class="text-white text-3xl font-black italic uppercase tracking-tighter mb-6">Inovasi <span class="text-blue-400">BUMDes</span> Camplong II</h4>
                <p class="text-slate-400 text-sm md:text-base leading-relaxed mb-8">
                    Badan Usaha Milik Desa (BUMDes) aktif dalam mengelola pasar desa, unit usaha simpan pinjam, serta memfasilitasi pemasaran produk kerajinan tangan khas warga lokal.
                </p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                        <i class="fas fa-store text-orange-500 mb-3"></i>
                        <p class="text-white font-black text-[10px] uppercase italic">Pasar Desa</p>
                        <p class="text-slate-400 text-[10px] mt-1">Pusat transaksi lokal</p>
                    </div>
                    <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                        <i class="fas fa-hands-helping text-blue-400 mb-3"></i>
                        <p class="text-white font-black text-[10px] uppercase italic">Koperasi</p>
                        <p class="text-slate-400 text-[10px] mt-1">Simpan Pinjam Warga</p>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="bg-gradient-to-br from-blue-900 to-orange-500 p-1 rounded-[2.5rem]">
                    <div class="bg-slate-900 rounded-[2.5rem] p-6 text-center">
                        <h5 class="text-white font-black text-5xl mb-2">75+</h5>
                        <p class="text-slate-400 font-bold uppercase text-[10px] tracking-widest">UMKM Aktif Terdaftar</p>
                        <hr class="my-6 border-white/10">
                        <button class="w-full bg-white text-blue-950 font-black py-4 rounded-2xl uppercase text-[10px] tracking-widest hover:bg-orange-500 hover:text-white transition-all">
                            Lihat Produk Desa
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection