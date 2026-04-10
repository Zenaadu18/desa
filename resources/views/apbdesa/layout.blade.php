@extends('layouts.app')
@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-blue-600 pt-16 pb-24 px-4">
        <div class="container mx-auto text-center">
            <h1 class="text-3xl md:text-5xl font-black text-white uppercase italic tracking-tighter mb-4">APBDesa <span class="text-yellow-400">Camplong II</span></h1>
            
            {{-- Tab Menu --}}
            <div class="flex flex-wrap justify-center gap-2 mt-8">
                <a href="{{ route('apbdesa.pendapatan') }}" class="px-6 py-3 rounded-full font-bold text-xs uppercase tracking-widest transition-all {{ request()->routeIs('apbdesa.pendapatan') ? 'bg-white text-blue-600 shadow-lg' : 'bg-blue-700 text-blue-100 hover:bg-blue-500' }}">
                    1. Pendapatan
                </a>
                <a href="{{ route('apbdesa.belanja') }}" class="px-6 py-3 rounded-full font-bold text-xs uppercase tracking-widest transition-all {{ request()->routeIs('apbdesa.belanja') ? 'bg-white text-blue-600 shadow-lg' : 'bg-blue-700 text-blue-100 hover:bg-blue-500' }}">
                    2. Belanja
                </a>
                <a href="{{ route('apbdesa.infografis') }}" class="px-6 py-3 rounded-full font-bold text-xs uppercase tracking-widest transition-all {{ request()->routeIs('apbdesa.infografis') ? 'bg-white text-blue-600 shadow-lg' : 'bg-blue-700 text-blue-100 hover:bg-blue-500' }}">
                    3. Infografis
                </a>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 -mt-10">
        @yield('sub-content')
    </div>
</div>
@endsection