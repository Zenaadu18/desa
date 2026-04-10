@extends('profil.layout')

@section('profil_content')
<div class="animate-slide-in max-w-4xl mx-auto pb-20">
    {{-- HEADER SECTION --}}
    <div class="mb-12" data-aos="fade-up">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-12 h-1.5 bg-blue-900 rounded-full"></div>
            <div class="w-4 h-1.5 bg-orange-500 rounded-full"></div>
        </div>
        <h2 class="text-3xl md:text-4xl font-black text-blue-900 uppercase tracking-tighter">
            Geografis <span class="text-orange-500">& Demografis</span>
        </h2>
        <p class="text-gray-500 mt-3 font-medium text-sm md:text-base leading-relaxed uppercase tracking-widest">
            Bentang Alam dan Struktur Kependudukan Desa Camplong II.
        </p>
    </div>

    {{-- STATISTIC CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12" data-aos="fade-up">
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-900">
                <i class="fas fa-vector-square text-xl"></i>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-gray-400 tracking-widest">Luas Wilayah</p>
                <h4 class="text-xl font-bold text-blue-900">11.625 <span class="text-sm font-medium">Km²</span></h4>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-500">
                <i class="fas fa-users text-xl"></i>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-gray-400 tracking-widest">Populasi (2024)</p>
                <h4 class="text-xl font-bold text-blue-900">3.627 <span class="text-sm font-medium">Jiwa</span></h4>
            </div>
        </div>
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-green-50 rounded-2xl flex items-center justify-center text-green-600">
                <i class="fas fa-home text-xl"></i>
            </div>
            <div>
                <p class="text-[10px] uppercase font-black text-gray-400 tracking-widest">Kepala Keluarga</p>
                <h4 class="text-xl font-bold text-blue-900">921 <span class="text-sm font-medium">KK</span></h4>
            </div>
        </div>
    </div>

    {{-- BATAS WILAYAH & PETA --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
        <div data-aos="fade-right">
            <h4 class="text-blue-900 font-black uppercase text-sm mb-6 flex items-center gap-2">
                <i class="fas fa-map-marked-alt text-orange-500"></i> Batas Administrasi
            </h4>
            <div class="space-y-4">
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="bg-white px-3 py-1 rounded-lg shadow-sm text-blue-900 font-bold text-xs">Utara</span>
                    <p class="text-sm text-gray-600 font-medium">Desa Ekateta (Kec. Fatuleu)</p>
                </div>
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="bg-white px-3 py-1 rounded-lg shadow-sm text-blue-900 font-bold text-xs">Selatan</span>
                    <p class="text-sm text-gray-600 font-medium">Kel. Camplong I dan Desa Kuimasi</p>
                </div>
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="bg-white px-3 py-1 rounded-lg shadow-sm text-blue-900 font-bold text-xs">Timur</span>
                    <p class="text-sm text-gray-600 font-medium">Desa Sillu dan Desa Oesusu</p>
                </div>
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="bg-white px-3 py-1 rounded-lg shadow-sm text-blue-900 font-bold text-xs">Barat</span>
                    <p class="text-sm text-gray-600 font-medium">Desa Tolnaku dan Kec. Kupang Timur</p>
                </div>
            </div>
        </div>

        <div data-aos="fade-left">
            <div class="relative rounded-[2rem] overflow-hidden shadow-2xl border-8 border-white">
                <img src="/img/wilayah.png" alt="Peta Desa Camplong II" class="w-full h-full object-cover">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-blue-900 p-6">
                    <p class="text-white text-[10px] font-bold uppercase tracking-widest">Gambar 1.1: Peta Desa Camplong II</p>
                </div>
            </div>
        </div>
    </div>

    {{-- KONDISI ALAM & TOPOGRAFI --}}
    <div class="bg-blue-900 rounded-[2.5rem] p-8 md:p-12 text-white mb-16 relative overflow-hidden" data-aos="zoom-in">
        <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500/10 blur-3xl rounded-full"></div>
        <div class="relative z-10">
            <h4 class="text-orange-400 font-black uppercase text-xs tracking-widest mb-8">Kondisi Alam & Topografi</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="text-3xl font-black mb-2 italic">30%</div>
                    <p class="text-blue-100 text-xs leading-relaxed opacity-80 uppercase tracking-tighter">Tanah Datar sampai Berombak</p>
                </div>
                <div class="border-l border-blue-800 md:pl-8">
                    <div class="text-3xl font-black mb-2 italic">45%</div>
                    <p class="text-blue-100 text-xs leading-relaxed opacity-80 uppercase tracking-tighter">Berombak sampai Berbukit</p>
                </div>
                <div class="border-l border-blue-800 md:pl-8">
                    <div class="text-3xl font-black mb-2 italic">25%</div>
                    <p class="text-blue-100 text-xs leading-relaxed opacity-80 uppercase tracking-tighter">Berbukit sampai Bergunung</p>
                </div>
            </div>

            <div class="mt-12 pt-8 border-t border-blue-800 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-center gap-4">
                    <i class="fas fa-thermometer-half text-orange-400 text-2xl"></i>
                    <p class="text-sm font-medium">Suhu Harian: <span class="text-orange-400 font-bold">26°C — 31°C</span></p>
                </div>
                <div class="flex items-center gap-4">
                    <i class="fas fa-cloud-showers-heavy text-orange-400 text-2xl"></i>
                    <p class="text-sm font-medium">Hujan: <span class="text-orange-400 font-bold">Juli — Oktober</span></p>
                </div>
            </div>
        </div>
    </div>

    {{-- PEMBAGIAN WILAYAH DUSUN --}}
    <div data-aos="fade-up">
        <h4 class="text-blue-900 font-black uppercase text-sm mb-6 flex items-center gap-2">
            <i class="fas fa-sitemap text-orange-500"></i> Struktur Kewilayahan
        </h4>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @php
                $dusuns = [
                    ['I', '6 RT', '3 RW'], ['II', '3 RT', '1 RW'], ['III', '2 RT', '2 RW'],
                    ['IV', '2 RT', '1 RW'], ['V', '5 RT', '2 RW'], ['VI', '4 RT', '2 RW']
                ];
            @endphp
            @foreach($dusuns as $dusun)
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm text-center group hover:bg-blue-900 transition-all duration-300">
                <h5 class="text-blue-900 font-black group-hover:text-orange-400 transition-colors">Dusun {{ $dusun[0] }}</h5>
                <p class="text-[10px] text-gray-500 group-hover:text-white uppercase font-bold mt-1">{{ $dusun[1] }} | {{ $dusun[2] }}</p>
            </div>
            @endforeach
        </div>
        <p class="text-center mt-8 text-[10px] text-gray-400 italic uppercase tracking-widest">Sumber: Profil Desa Camplong II — Periode Maret 2024</p>
    </div>
</div>
@endsection