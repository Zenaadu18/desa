@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen py-24">
    <div class="container mx-auto px-4 md:px-12">
        
        {{-- HEADER SECTION --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16">
            <div class="max-w-2xl">
                <div class="inline-block bg-blue-900 text-white px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-[0.3em] mb-4">
                    Update Terkini
                </div>
                <h1 class="text-5xl md:text-6xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                    Warta <span class="text-orange-500 italic">Desa Camplong 2</span>
                </h1>
                <p class="text-slate-400 font-medium mt-4 uppercase text-xs tracking-widest">Informasi resmi mengenai Desa Camplong 2</p>
            </div>
            
            {{-- Search/Filter Sederhana (Aestetik) --}}
            <div class="relative group">
                <input type="text" placeholder="Cari berita..." 
                    class="bg-white border-none shadow-xl shadow-slate-200/50 rounded-2xl px-6 py-4 text-xs font-bold w-full md:w-72 focus:ring-2 focus:ring-orange-500 transition-all uppercase tracking-wider placeholder:text-slate-300">
                <i class="fas fa-search absolute right-6 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-orange-500 transition-colors"></i>
            </div>
        </div>

        {{-- NEWS GRID --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($beritas as $item)
                <div class="group bg-white rounded-[2.5rem] shadow-2xl shadow-slate-200/60 overflow-hidden border border-white hover:-translate-y-3 transition-all duration-500">
                    
                    {{-- Image Container --}}
                    <div class="relative h-64 overflow-hidden">
                        <img src="{{ asset('storage/berita/' . $item->gambar) }}" 
                             class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                             alt="{{ $item->judul }}">
                        
                        {{-- Floating Category --}}
                        <div class="absolute top-6 left-6">
                            <span class="bg-white/90 backdrop-blur-md text-blue-900 px-4 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-lg">
                                {{ $item->kategori ?? 'Berita' }}
                            </span>
                        </div>

                        {{-- Date Badge --}}
                        <div class="absolute bottom-6 right-6 bg-orange-500 text-white px-4 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-lg transform translate-y-12 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                            {{ $item->created_at->format('d M Y') }}
                        </div>
                    </div>
                    
                    {{-- Content --}}
                    <div class="p-8 md:p-10">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="h-0.5 w-8 bg-orange-500"></div>
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em]">Official News</span>
                        </div>

                        <h2 class="text-xl md:text-2xl font-black text-slate-900 mb-6 leading-tight uppercase tracking-tighter group-hover:text-blue-900 transition-colors line-clamp-2">
                            {{ $item->judul }}
                        </h2>
                        
                        <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                            <a href="{{ route('berita.show', $item->slug) }}" 
                               class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-[0.2em] text-blue-900 hover:text-orange-500 transition-colors">
                                Baca Detail <i class="fas fa-arrow-right text-[8px] transition-transform group-hover:translate-x-2"></i>
                            </a>
                            
                            <div class="flex gap-3 text-slate-200">
                                <i class="fas fa-share-alt hover:text-blue-900 cursor-pointer transition-colors text-xs"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- PAGINATION (Jika Ada) --}}
        @if(method_exists($beritas, 'links'))
            <div class="mt-20">
                {{ $beritas->links() }}
            </div>
        @endif
    </div>
</div>

<style>
    /* Mencegah gambar pecah dan menjaga aspek rasio */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
</style>
@endsection