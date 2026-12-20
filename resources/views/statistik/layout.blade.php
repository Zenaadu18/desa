@extends('layouts.app')

@section('no-hero', '1')

@section('content')
@php
    $statistikTabs = [
        ['route' => 'statistik.kependudukan', 'icon' => 'fa-users', 'label' => 'Kependudukan'],
        ['route' => 'statistik.ekonomi', 'icon' => 'fa-briefcase', 'label' => 'Ekonomi & Profesi'],
        ['route' => 'statistik.kesehatan', 'icon' => 'fa-heart-pulse', 'label' => 'Kesehatan'],
        ['route' => 'statistik.bansos', 'icon' => 'fa-hand-holding-heart', 'label' => 'Bantuan Sosial'],
    ];
@endphp

<div class="min-h-screen bg-desa-50 pb-20">
    <x-page-header
        eyebrow="Statistik & Data Terpadu Desa"
        :title="View::getSection('statistik_title', 'Statistik Desa Camplong II')"
        :subtitle="View::getSection('statistik_subtitle', 'Pemetaan data kependudukan, struktur ekonomi, indikator kesehatan, dan penyaluran bantuan sosial.')"
        :breadcrumbs="[['label' => 'Statistik'], ['label' => View::getSection('statistik_crumb', 'Data Desa')]]"
    />

    <div class="civic-container -mt-8 relative z-20 space-y-5">
        {{-- Submenu Tab Bar --}}
        <nav aria-label="Submenu Statistik Desa" class="civic-card p-2">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                @foreach($statistikTabs as $tab)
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
        @yield('statistik_content')
    </div>
</div>
@endsection

