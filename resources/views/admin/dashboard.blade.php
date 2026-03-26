@extends('layouts.admin')

@section('title', 'Dashboard Utama')

@section('content')
<div class="space-y-8">
    <div class="relative overflow-hidden bg-blue-900 rounded-3xl p-8 md:p-12 shadow-2xl shadow-blue-900/20">
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-48 h-48 bg-orange-500/20 rounded-full blur-2xl"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <h1 class="text-3xl md:text-4xl font-black text-white leading-tight uppercase tracking-tighter">
                    Selamat Datang, <br>
                    <span class="text-orange-400">Administrator CMS BPAD NTT</span>
                </h1>
                <p class="mt-4 text-blue-100 text-lg font-medium opacity-90">
                    Kelola seluruh konten informasi dan publikasi aset daerah melalui panel kendali modern Anda.
                </p>
            </div>
            <div class="hidden lg:block">
                <div class="w-32 h-32 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/20">
                    <i class="fas fa-shield-alt text-5xl text-orange-400 animate-pulse"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-all">
                    <i class="fas fa-newspaper text-xl"></i>
                </div>
                <span class="text-[10px] font-bold text-green-500 bg-green-50 px-2 py-1 rounded-full uppercase italic">Aktif</span>
            </div>
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest">Total Berita</h3>
            <p class="text-3xl font-black text-gray-800 mt-1">{{ number_format($totalBerita) }}</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center text-orange-600 group-hover:bg-orange-600 group-hover:text-white transition-all">
                    <i class="fas fa-images text-xl"></i>
                </div>
                <span class="text-[10px] font-bold text-blue-500 bg-blue-50 px-2 py-1 rounded-full uppercase italic">Visual</span>
            </div>
            <h3 class="text-sm font-bold text-gray-400 uppercase tracking-widest">Foto Galeri</h3>
            <p class="text-3xl font-black text-gray-800 mt-1">{{ number_format($totalGaleri) }}</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all group lg:col-span-2 flex items-center justify-between bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
            <div>
                <h3 class="text-lg font-bold text-blue-900">Akses Cepat</h3>
                <p class="text-xs text-gray-500">Update konten terbaru hari ini</p>
                <div class="flex gap-2 mt-3">
                    <a href="{{ route('admin.galeri.create') }}" class="px-4 py-2 bg-blue-900 text-white text-[10px] font-bold rounded-lg hover:bg-orange-500 transition-colors uppercase">Tambah Foto</a>
                    <a href="#" class="px-4 py-2 bg-gray-100 text-gray-600 text-[10px] font-bold rounded-lg hover:bg-gray-200 transition-colors uppercase">Lihat Website</a>
                </div>
            </div>
            <i class="fas fa-bolt text-4xl text-yellow-400 opacity-20 mr-4"></i>
        </div>
    </div>
</div>
@endsection