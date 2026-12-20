@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-desa-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="Transparansi Keuangan Desa"
        title="APBDesa Camplong II"
        subtitle="Rincian anggaran pendapatan, belanja bidang, dan infografis realisasi APBDesa."
        :breadcrumbs="[['label' => 'APBDesa']]"
    >
        <x-slot:actions>
            <nav aria-label="Submenu APBDesa" class="flex flex-wrap gap-2">
                <a href="{{ route('apbdesa.pendapatan') }}"
                    class="px-4 py-2 rounded-full font-display text-xs font-bold transition-colors {{ request()->routeIs('apbdesa.pendapatan') ? 'bg-desa-400 text-desa-950' : 'bg-white/15 text-white hover:bg-white/25' }}">
                    1. Pendapatan
                </a>
                <a href="{{ route('apbdesa.belanja') }}"
                    class="px-4 py-2 rounded-full font-display text-xs font-bold transition-colors {{ request()->routeIs('apbdesa.belanja') ? 'bg-desa-400 text-desa-950' : 'bg-white/15 text-white hover:bg-white/25' }}">
                    2. Belanja
                </a>
                <a href="{{ route('apbdesa.infografis') }}"
                    class="px-4 py-2 rounded-full font-display text-xs font-bold transition-colors {{ request()->routeIs('apbdesa.infografis') ? 'bg-desa-400 text-desa-950' : 'bg-white/15 text-white hover:bg-white/25' }}">
                    3. Infografis
                </a>
            </nav>
        </x-slot:actions>
    </x-page-header>

    <div class="civic-container -mt-8 relative z-20">
        @yield('sub-content')
    </div>
</div>
@endsection
