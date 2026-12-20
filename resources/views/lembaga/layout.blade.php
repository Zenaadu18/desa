@extends('layouts.app')

@section('no-hero', '1')

@section('content')
@php
    $lembagaTabs = [
        ['route' => 'lembaga.lpm', 'icon' => 'fa-users', 'label' => 'LPM'],
        ['route' => 'lembaga.pkk', 'icon' => 'fa-hand-holding-heart', 'label' => 'TP PKK'],
        ['route' => 'lembaga.taruna', 'icon' => 'fa-people-group', 'label' => 'Karang Taruna'],
        ['route' => 'lembaga.bumdes', 'icon' => 'fa-store', 'label' => 'BUMDes'],
        ['route' => 'lembaga.adat', 'icon' => 'fa-monument', 'label' => 'Lembaga Adat'],
    ];
@endphp

<div class="min-h-screen bg-desa-50 pb-16">
    <x-page-header
        eyebrow="Lembaga Kemasyarakatan Desa"
        :title="trim($__env->yieldContent('lembaga_title', 'Lembaga Desa'))"
        :subtitle="trim($__env->yieldContent('lembaga_subtitle', 'Mitra Pemerintah Desa dalam pemberdayaan, pembangunan, dan kesejahteraan masyarakat.'))"
        :breadcrumbs="[
            ['label' => 'Lembaga'],
            ['label' => trim($__env->yieldContent('lembaga_breadcrumb', 'Informasi'))],
        ]"
    />

    <div class="civic-container -mt-8 relative z-20 space-y-5">
        <nav aria-label="Submenu Lembaga Desa" class="civic-card p-2 overflow-x-auto">
            <div class="flex min-w-max sm:grid sm:grid-cols-5 gap-1.5">
                @foreach($lembagaTabs as $tab)
                    @php $isActive = request()->routeIs($tab['route']); @endphp
                    <a href="{{ route($tab['route']) }}"
                        @class([
                            'inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-xl px-3.5 py-2.5 font-display text-xs font-semibold transition-colors',
                            'bg-desa-800 text-white shadow-xs' => $isActive,
                            'text-desa-body hover:bg-desa-50 hover:text-desa-800' => !$isActive,
                        ])
                        @if($isActive) aria-current="page" @endif>
                        <i class="fas {{ $tab['icon'] }} text-[11px] {{ $isActive ? 'text-desa-200' : 'text-desa-400' }}" aria-hidden="true"></i>
                        <span>{{ $tab['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </nav>

        <div class="civic-card p-5 sm:p-7">
            @yield('lembaga_content')
        </div>
    </div>
</div>
@endsection

