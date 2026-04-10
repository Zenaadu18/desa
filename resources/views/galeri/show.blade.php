@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-white min-h-screen py-12">
    <div class="container mx-auto px-4 md:px-32">
        
        <div class="mb-6">
            {{-- PERUBAHAN: Menggunakan $item->judul --}}
            <h1 class="text-2xl font-bold text-blue-900 uppercase">{{ $item->judul }}</h1>
            {{-- PERUBAHAN: Format tanggal otomatis dari database --}}
            <p class="text-gray-500 text-sm">Dipublikasikan pada: {{ $item->created_at->format('d M Y') }}</p>
        </div>

        <div class="relative group rounded-xl overflow-hidden shadow-2xl bg-black flex items-center justify-center" style="min-height: 500px;">
            {{-- PERUBAHAN: Jalur gambar mengarah ke storage --}}
            <img src="{{ asset('storage/galeri/'.$item->foto) }}" class="max-w-full max-h-[80vh] object-contain" alt="{{ $item->judul }}">

            {{-- Fitur Back (Opsional: bisa diarahkan ke index atau ID sebelumnya) --}}
            <a href="{{ route('galeri.index') }}" class="absolute left-4 w-12 h-12 bg-black/20 hover:bg-black/50 text-white rounded-full flex items-center justify-center transition-all opacity-0 group-hover:opacity-100">
                <i class="fas fa-chevron-left"></i>
            </a>

            {{-- Link Next sudah otomatis menggunakan $next_id dari Controller --}}
            <a href="{{ route('galeri.show', $next_id) }}" class="absolute right-4 w-12 h-12 bg-black/20 hover:bg-black/50 text-white rounded-full flex items-center justify-center transition-all opacity-0 group-hover:opacity-100">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>

        <div class="mt-6 bg-blue-100/50 border-b-4 border-blue-400 p-4 rounded-lg">
            <p class="text-center text-gray-800 font-bold text-sm">
                {{-- PERUBAHAN: Karena di database biasanya kolomnya 'judul', kita gunakan judul sebagai caption --}}
                {{ $item->judul }}
            </p>
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('galeri.index') }}" class="text-blue-900 font-bold hover:underline">
                <i class="fas fa-th mr-2"></i> Kembali ke Galeri
            </a>
        </div>
    </div>
</div>
@endsection