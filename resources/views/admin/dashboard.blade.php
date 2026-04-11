@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
<div class="space-y-8">
    {{-- Header Welcome --}}
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-2xl font-black text-slate-800 tracking-tight">Selamat Datang, <span class="text-blue-600 italic">{{ Auth::user()->name }}</span>! 👋</h1>
            <p class="text-slate-500 mt-1 font-medium">Panel kendali Administrasi Desa Camplong II. Apa yang ingin Anda kelola hari ini?</p>
        </div>
        {{-- Dekorasi Latar Belakang --}}
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-blue-50 rounded-full blur-3xl opacity-50"></div>
    </div>

    {{-- Pintasan Navigasi Cepat (Sesuai Side Menu) --}}
    <div>
        <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
            <span class="w-8 h-[2px] bg-slate-200"></span>
            Pintasan Manajemen Konten
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            {{-- Berita Card --}}
            <a href="{{ route('admin.berita.index') }}" class="group bg-white p-6 rounded-2xl border border-slate-200 hover:border-blue-500 hover:shadow-xl hover:shadow-blue-500/10 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 rounded-xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i class="fas fa-newspaper text-xl"></i>
                    </div>
                    <i class="fas fa-arrow-right text-slate-300 group-hover:text-blue-500 group-hover:translate-x-1 transition-all"></i>
                </div>
                <h4 class="font-bold text-slate-800 group-hover:text-blue-600">Kelola Berita</h4>
                <p class="text-xs text-slate-500 mt-1">Update informasi dan kegiatan desa terbaru.</p>
            </a>

            {{-- Galeri Card --}}
            <a href="{{ route('admin.galeri.index') }}" class="group bg-white p-6 rounded-2xl border border-slate-200 hover:border-orange-500 hover:shadow-xl hover:shadow-orange-500/10 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 rounded-xl bg-orange-50 text-orange-600 group-hover:bg-orange-600 group-hover:text-white transition-colors">
                        <i class="fas fa-images text-xl"></i>
                    </div>
                    <i class="fas fa-arrow-right text-slate-300 group-hover:text-orange-500 group-hover:translate-x-1 transition-all"></i>
                </div>
                <h4 class="font-bold text-slate-800 group-hover:text-orange-600">Dokumentasi Galeri</h4>
                <p class="text-xs text-slate-500 mt-1">Upload foto-foto kegiatan masyarakat desa.</p>
            </a>

            {{-- Pengajuan Card --}}
            <a href="{{ route('admin.pengajuan.index') }}" class="group bg-white p-6 rounded-2xl border border-slate-200 hover:border-green-500 hover:shadow-xl hover:shadow-green-500/10 transition-all duration-300">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 rounded-xl bg-green-50 text-green-600 group-hover:bg-green-600 group-hover:text-white transition-colors">
                        <i class="fas fa-file-contract text-xl"></i>
                    </div>
                    <span class="bg-red-500 text-white text-[10px] px-2 py-0.5 rounded-full animate-pulse">Cek Permohonan</span>
                </div>
                <h4 class="font-bold text-slate-800 group-hover:text-green-600">Layanan Pengajuan</h4>
                <p class="text-xs text-slate-500 mt-1">Proses surat-menyurat online warga desa.</p>
            </a>

        </div>
    </div>

    {{-- Profil & Institusi (Super Admin Only) --}}
    @if(Auth::user()->role === 'super_admin')
    <div>
        <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-4 flex items-center gap-2 pt-4">
            <span class="w-8 h-[2px] bg-slate-200"></span>
            Konfigurasi Institusi
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Pemerintah Desa --}}
            <a href="{{ route('admin.pemerintah.index') }}" class="flex items-center p-4 bg-slate-900 rounded-2xl border border-white/5 hover:bg-slate-800 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-blue-400 mr-4">
                    <i class="fas fa-users-cog"></i>
                </div>
                <div>
                    <h4 class="text-white font-bold text-sm">Struktur Pemerintah</h4>
                    <p class="text-[10px] text-slate-400 uppercase tracking-wider">Update Perangkat Desa</p>
                </div>
            </a>

            {{-- APBDes --}}
            <a href="{{ route('admin.apbdesa.index') }}" class="flex items-center p-4 bg-slate-900 rounded-2xl border border-white/5 hover:bg-slate-800 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center text-emerald-400 mr-4">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div>
                    <h4 class="text-white font-bold text-sm">Transparansi APBDes</h4>
                    <p class="text-[10px] text-slate-400 uppercase tracking-wider">Laporan Anggaran Desa</p>
                </div>
            </a>
        </div>
    </div>
    @endif

    {{-- Footer Info --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-6">
        <div class="p-4 rounded-xl bg-blue-50/50 border border-blue-100">
            <p class="text-[10px] font-black text-blue-400 uppercase tracking-widest">Status Server</p>
            <p class="text-sm font-bold text-blue-900 flex items-center gap-2 mt-1">
                <span class="w-2 h-2 bg-green-500 rounded-full"></span> Terhubung (Vite OK)
            </p>
        </div>
        <div class="p-4 rounded-xl bg-slate-100 border border-slate-200">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Waktu Sistem</p>
            <p class="text-sm font-bold text-slate-700 mt-1 italic">{{ date('d F Y') }}</p>
        </div>
    </div>
</div>
@endsection