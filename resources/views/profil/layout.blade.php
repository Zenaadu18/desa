@extends('layouts.app') 

@section('content')
<div class="min-h-screen bg-gray-50/50">
    {{-- HEADER SECTION - Dibuat lebih dramatis dan kokoh --}}
    <section class="relative py-20 bg-blue-950 overflow-hidden border-b-4 border-orange-500">
        {{-- Background Pattern & Overlays --}}
        <div class="absolute inset-0 opacity-10 pointer-events-none grayscale invert">
            <img src="https://www.toptal.com/designers/subtlepatterns/uploads/topography.png" class="w-full h-full object-cover">
        </div>
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-orange-500/20 rounded-full blur-[120px]"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-blue-600/20 rounded-full blur-[120px]"></div>

        <div class="container mx-auto px-6 md:px-12 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-500/10 border border-orange-500/20 mb-6">
                    <span class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></span>
                    <p class="text-orange-500 text-[10px] font-black uppercase tracking-[0.3em]">Tentang BAPENDA NTT</p>
                </div>
                
                <h1 class="text-white text-4xl md:text-5xl font-black uppercase tracking-tighter leading-none mb-4">
                    Profil <span class="text-orange-500 italic">Instansi</span>
                </h1>
                <div class="w-24 h-1 bg-gradient-to-r from-orange-500 to-transparent mx-auto"></div>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT AREA --}}
    <div class="max-w-5xl mx-auto px-6 relative -mt-10 z-20"> 
        <main class="w-full bg-white rounded-3xl shadow-xl shadow-blue-900/5 border border-gray-100 p-8 md:p-12">
            @yield('profil_content')
        </main>

        {{-- NAVIGATION PILLS - Dibuat lebih modern & intuitif --}}
        <div class="mt-16 pb-20">
            <div class="flex items-center justify-center gap-4 mb-8">
                <div class="h-px flex-grow bg-gray-200"></div>
                <p class="text-gray-400 text-[10px] font-black uppercase tracking-[0.4em] whitespace-nowrap">Navigasi Profil</p>
                <div class="h-px flex-grow bg-gray-200"></div>
            </div>
            
            <div class="flex flex-wrap justify-center gap-3">
                @php
                    $navItems = [
                        ['url' => '/profil/sejarah', 'label' => 'Perjalanan Sejarah'],
                        ['url' => '/profil/visi-misi', 'label' => 'Visi & Misi'],
                        ['url' => '/profil/tujuan', 'label' => 'Tujuan & Sasaran'],
                        ['url' => '/profil/tugas-fungsi', 'label' => 'Tugas & Fungsi'],
                        ['url' => '/profil/struktur', 'label' => 'Susunan Organisasi'],
                        ['url' => '/profil/struktur-uptd', 'label' => 'Struktur UPTD'],
                        ['url' => '/profil/uptd', 'label' => 'Daftar UPTD'],
                        ['url' => '/profil/penerimaan', 'label' => 'Jenis Penerimaan'],
                    ];
                @endphp

                @foreach($navItems as $item)
                <a href="{{ url($item['url']) }}" 
                    class="px-6 py-3 rounded-xl border-2 transition-all duration-300 text-xs font-extrabold uppercase tracking-wider
                    {{ Request::is(ltrim($item['url'], '/')) 
                        ? 'bg-blue-900 border-blue-900 text-white shadow-lg shadow-blue-900/20 scale-105' 
                        : 'bg-white border-gray-100 text-gray-500 hover:border-blue-900 hover:text-blue-900 hover:shadow-md' 
                    }}">
                    {{ $item['label'] }}
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

<style>
    /* Haluskan transisi antar halaman profil */
    .animate-slide-in {
        animation: slideIn 0.5s ease-out forwards;
    }
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection