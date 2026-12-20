@extends('layouts.app')

@section('no-hero', '1')

@section('content')
@php
    $apbTabs = [
        ['route' => 'apbdesa.pendapatan', 'icon' => 'fa-arrow-trend-up', 'label' => 'Pendapatan Desa'],
        ['route' => 'apbdesa.belanja', 'icon' => 'fa-coins', 'label' => 'Belanja Desa'],
        ['route' => 'apbdesa.infografis', 'icon' => 'fa-chart-pie', 'label' => 'Infografis APBDesa'],
    ];
@endphp

<div class="min-h-screen bg-desa-50 pb-20">
    <x-page-header
        eyebrow="Transparansi Keuangan Desa"
        title="APBDesa Camplong II"
        subtitle="Rincian anggaran pendapatan, belanja bidang, dan infografis realisasi APBDesa."
        :breadcrumbs="[['label' => 'APBDesa']]"
    />

    <div class="civic-container -mt-8 relative z-20 space-y-5">
        {{-- Submenu Tab Bar (seragam dengan Profil & Statistik) --}}
        <nav aria-label="Submenu APBDesa" class="civic-card p-2">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-1.5">
                @foreach($apbTabs as $tab)
                    @php $isActive = request()->routeIs($tab['route']); @endphp
                    <a href="{{ route($tab['route']) }}"
                        class="flex items-center justify-center sm:justify-start gap-2.5 px-3.5 py-2.5 rounded-xl font-display text-xs font-semibold transition-all {{ $isActive ? 'bg-desa-800 text-white shadow-xs' : 'text-desa-body hover:bg-desa-50 hover:text-desa-800' }}">
                        <i class="fas {{ $tab['icon'] }} {{ $isActive ? 'text-desa-200' : 'text-desa-400' }}" aria-hidden="true"></i>
                        <span class="truncate">{{ $tab['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </nav>

        {{-- Konten Utama Submenu --}}
        @yield('sub-content')
    </div>
</div>
@endsection
