@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
@php
    $profilTabs = [
        ['route' => 'profil.sejarah', 'url' => '/profil/sejarah', 'icon' => 'fa-landmark', 'label' => 'Sejarah Desa'],
        ['route' => 'profil.visi-misi', 'url' => '/profil/visi-misi', 'icon' => 'fa-bullseye', 'label' => 'Visi & Misi'],
        ['route' => 'profil.geografis', 'url' => '/profil/geografis', 'icon' => 'fa-map-marked-alt', 'label' => 'Wilayah & Geografis'],
        ['route' => 'profil.potensi', 'url' => '/profil/potensi', 'icon' => 'fa-seedling', 'label' => 'Potensi Desa'],
    ];
@endphp

<div class="min-h-screen bg-desa-50 pb-16">
    <x-page-header
        eyebrow="Profil Pemerintah Desa"
        :title="View::getSection('profil_title', 'Profil Desa Camplong II')"
        :subtitle="View::getSection('profil_subtitle', 'Mengenal sejarah, arah pembangunan, kondisi wilayah, serta potensi unggulan Desa Camplong II.')"
        :breadcrumbs="[['label' => 'Profil Desa']]"
    />

    <div class="civic-container -mt-8 relative z-20 space-y-5">
        {{-- Modern Submenu Tab Bar --}}
        <nav aria-label="Submenu Profil Desa" class="civic-card p-2">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                @foreach($profilTabs as $tab)
                    @php $isActive = Request::is(ltrim($tab['url'], '/')); @endphp
                    <a href="{{ route($tab['route']) }}"
                        class="flex items-center justify-center sm:justify-start gap-2.5 px-3.5 py-2.5 rounded-xl font-display text-xs font-semibold transition-all {{ $isActive ? 'bg-desa-800 text-white shadow-xs' : 'text-desa-body hover:bg-desa-50 hover:text-desa-800' }}">
                        <i class="fas {{ $tab['icon'] }} {{ $isActive ? 'text-desa-200' : 'text-desa-400' }}" aria-hidden="true"></i>
                        <span class="truncate">{{ $tab['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </nav>

        {{-- Konten Utama Submenu --}}
        <div class="civic-card p-5 sm:p-7 lg:p-8">
            @yield('profil_content')
        </div>
    </div>
</div>
@endsection
