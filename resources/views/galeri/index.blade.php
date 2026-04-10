@extends('layouts.app')
@section('no-hero')
@endsection

@section('content')
<div class="bg-gray-50 py-16">
    <div class="container mx-auto px-4 md:px-20">
        <h1 class="text-3xl font-black text-blue-900 text-center mb-12">Galeri Foto Desa Camplong 2</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- Loop menggunakan variabel $galeris dari database --}}
            @foreach($galeris as $item)
            <a href="{{ route('galeri.show', $item->id) }}" class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all">
                <div class="h-56 overflow-hidden bg-gray-200">
                    {{-- PERUBAHAN: Mengambil foto dari storage --}}
                    <img src="{{ asset('storage/galeri/'.$item->foto) }}" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                         alt="{{ $item->judul }}">
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-gray-800 text-sm uppercase leading-snug mb-8 h-10 line-clamp-2">
                        {{ $item->judul }}
                    </h3>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-[10px] text-gray-400"></i>
                        </div>
                        <div class="text-[10px]">
                            {{-- Menampilkan info statis atau dari kolom lain jika ada --}}
                            <p class="font-bold text-gray-600 uppercase">Written by Admin</p>
                            <p class="text-gray-400">on {{ $item->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection