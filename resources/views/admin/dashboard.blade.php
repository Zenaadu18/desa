@extends('layouts.admin')

@section('title', 'Dashboard Utama')

@section('content')
<div class="space-y-8 pb-12">
    {{-- Hero Section --}}
    <div class="relative overflow-hidden bg-blue-900 rounded-3xl p-8 md:p-12 shadow-2xl shadow-blue-900/20">
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-48 h-48 bg-orange-500/20 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-3 py-1 bg-orange-500 text-white text-[10px] font-bold rounded-full uppercase tracking-widest">Sistem Aktif</span>
                    <span class="text-blue-200 text-xs font-medium">{{ now()->format('d F Y') }}</span>
                </div>
                <h1 class="text-3xl md:text-4xl font-black text-white leading-tight uppercase tracking-tighter">
                    Selamat Datang, <br>
                    <span class="text-orange-400">Administrator Website Desa Camplong II</span>
                </h1>
                <p class="mt-4 text-blue-100 text-lg font-medium opacity-90 leading-relaxed">
                    Pantau kinerja publikasi dan integritas data aset daerah Provinsi NTT melalui satu pintu kendali.
                </p>
            </div>
            <div class="hidden lg:block">
                <div class="w-32 h-32 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/20 shadow-inner">
                    <i class="fas fa-shield-alt text-5xl text-orange-400 animate-pulse"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Statistics --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Berita Card --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all">
                    <i class="fas fa-newspaper text-xl"></i>
                </div>
                <span class="text-[10px] font-bold text-green-500 bg-green-50 px-2 py-1 rounded-full uppercase italic">+{{ $beritaHariIni ?? 0 }} Hari Ini</span>
            </div>
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest">Total Berita</h3>
            <p class="text-3xl font-black text-gray-800 mt-1">{{ number_format($totalBerita) }}</p>
            <div class="mt-4 pt-4 border-t border-gray-50 flex items-center text-[10px] text-gray-400 font-bold uppercase">
                <i class="fas fa-check-circle text-green-500 mr-2"></i> Terverifikasi Publik
            </div>
        </div>

        {{-- Galeri Card --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600 group-hover:bg-orange-600 group-hover:text-white transition-all">
                    <i class="fas fa-images text-xl"></i>
                </div>
                <span class="text-[10px] font-bold text-blue-500 bg-blue-50 px-2 py-1 rounded-full uppercase italic">Visual</span>
            </div>
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest">Foto Galeri</h3>
            <p class="text-3xl font-black text-gray-800 mt-1">{{ number_format($totalGaleri) }}</p>
            <div class="mt-4 pt-4 border-t border-gray-50 flex items-center text-[10px] text-gray-400 font-bold uppercase">
                <i class="fas fa-hdd text-orange-400 mr-2"></i> Media Terpusat
            </div>
        </div>

        {{-- Akses Cepat --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm lg:col-span-2 flex items-center justify-between bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] bg-blue-900/5 hover:bg-blue-900/10 transition-colors">
            <div class="z-10">
                <h3 class="text-lg font-bold text-blue-900">Kendali Publikasi</h3>
                <p class="text-xs text-gray-500 mt-1">Lakukan pembaruan konten secara instan hari ini.</p>
                <div class="flex gap-3 mt-5">
                    <a href="{{ route('admin.berita.create') }}" class="px-5 py-2.5 bg-blue-900 text-white text-[11px] font-bold rounded-xl hover:bg-orange-500 transition-all uppercase shadow-lg shadow-blue-900/20">
                        <i class="fas fa-plus mr-2"></i> Tulis Berita
                    </a>
                    <a href="{{ route('admin.galeri.create') }}" class="px-5 py-2.5 bg-white text-blue-900 border border-blue-100 text-[11px] font-bold rounded-xl hover:bg-gray-50 transition-all uppercase shadow-sm">
                        <i class="fas fa-camera mr-2"></i> Galeri Baru
                    </a>
                </div>
            </div>
            <div class="hidden sm:block">
                <i class="fas fa-bolt text-5xl text-orange-400 opacity-30 animate-pulse"></i>
            </div>
        </div>
    </div>

    {{-- Bottom Grid: Recent Activity & System Status --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        {{-- Aktivitas Terbaru --}}
        <div class="lg:col-span-2 bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50">
                <h3 class="text-sm font-black text-blue-900 uppercase tracking-widest">Aktivitas Terbaru</h3>
                <a href="{{ route('admin.berita.index') }}" class="text-[10px] font-bold text-blue-600 hover:text-orange-500 uppercase">Lihat Semua <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
            <div class="p-6">
                <div class="space-y-6">
                    @forelse($recentBeritas as $berita)
                    <div class="flex items-center gap-4 group">
                        <div class="w-12 h-12 rounded-xl bg-gray-100 overflow-hidden flex-shrink-0">
                            <img src="{{ asset('storage/berita/'.$berita->gambar) }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all" alt="thumb">
                        </div>
                        <div class="flex-1">
                            <h4 class="text-sm font-bold text-gray-800 line-clamp-1 group-hover:text-blue-600 transition-colors">{{ $berita->judul }}</h4>
                            <div class="flex items-center gap-3 mt-1 text-[10px] text-gray-400 font-medium">
                                <span class="uppercase tracking-wider"><i class="fas fa-tag mr-1"></i> {{ $berita->kategori }}</span>
                                <span><i class="fas fa-clock mr-1"></i> {{ $berita->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <a href="{{ route('admin.berita.edit', $berita->id) }}" class="w-8 h-8 rounded-lg flex items-center justify-center text-gray-400 hover:bg-blue-50 hover:text-blue-600 transition-all">
                            <i class="fas fa-edit text-xs"></i>
                        </a>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-folder-open text-gray-200 text-4xl mb-3"></i>
                        <p class="text-xs text-gray-400 font-bold uppercase">Belum ada aktivitas berita</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- System Health / Info --}}
        <div class="space-y-6">
            <div class="bg-blue-900 rounded-3xl p-6 shadow-xl shadow-blue-900/20 text-white relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:scale-125 transition-transform">
                    <i class="fas fa-database text-6xl"></i>
                </div>
                <h3 class="text-xs font-bold text-blue-300 uppercase tracking-[0.2em] mb-6">Informasi Server</h3>
                <div class="space-y-4 relative z-10">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-medium opacity-70 italic font-serif">DB Connection</span>
                        <span class="flex items-center text-[10px] font-bold text-green-400"><i class="fas fa-circle text-[6px] mr-2 animate-pulse"></i> CONNECTED</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-medium opacity-70 italic font-serif">Storage Used</span>
                        <span class="text-[10px] font-black uppercase">740 MB / 2 GB</span>
                    </div>
                    <div class="w-full bg-blue-800 h-1 rounded-full overflow-hidden">
                        <div class="bg-orange-400 h-full w-[35%] rounded-full"></div>
                    </div>
                    <div class="pt-4 mt-4 border-t border-white/10">
                        <p class="text-[9px] font-bold text-blue-300 uppercase tracking-widest">Host:</p>
                        <p class="text-xs font-mono opacity-80 mt-1">{{ request()->getHost() }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm">
                <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest mb-4">Support IT NTT</h3>
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-black text-xs">IT</div>
                    <div>
                        <p class="text-[11px] font-bold text-gray-800">Bantuan Teknis</p>
                        <p class="text-[10px] text-gray-400">admin.bpad@nttprov.go.id</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection