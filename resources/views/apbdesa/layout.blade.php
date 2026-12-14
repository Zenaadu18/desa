@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="Transparansi Keuangan Desa"
        title="APBDesa Camplong II"
        subtitle="Rincian anggaran pendapatan, belanja bidang, dan infografis realisasi APBDesa."
        :breadcrumbs="[['label' => 'APBDesa']]"
    >
        <x-slot:actions>
            <nav aria-label="Submenu APBDesa" class="flex flex-wrap gap-2">
                <a href="{{ route('apbdesa.pendapatan') }}"
                    class="px-4 py-2 rounded-xl text-xs font-semibold transition-colors {{ request()->routeIs('apbdesa.pendapatan') ? 'bg-amber-600 text-white' : 'bg-white/10 text-slate-200 hover:bg-white/20' }}">
                    1. Pendapatan
                </a>
                <a href="{{ route('apbdesa.belanja') }}"
                    class="px-4 py-2 rounded-xl text-xs font-semibold transition-colors {{ request()->routeIs('apbdesa.belanja') ? 'bg-amber-600 text-white' : 'bg-white/10 text-slate-200 hover:bg-white/20' }}">
                    2. Belanja
                </a>
                <a href="{{ route('apbdesa.infografis') }}"
                    class="px-4 py-2 rounded-xl text-xs font-semibold transition-colors {{ request()->routeIs('apbdesa.infografis') ? 'bg-amber-600 text-white' : 'bg-white/10 text-slate-200 hover:bg-white/20' }}">
                    3. Infografis
                </a>
            </nav>
        </x-slot:actions>
    </x-page-header>

    <div class="civic-container -mt-10 relative z-20">
        @yield('sub-content')
    </div>
</div>
@endsection
