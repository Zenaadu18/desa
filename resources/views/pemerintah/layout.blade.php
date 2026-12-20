@extends('layouts.app')

@section('no-hero', '1')

@section('content')
    <div class="min-h-screen bg-desa-50 pb-16">
    <x-page-header
        eyebrow="Tata Kelola Pemerintahan"
        :title="trim($__env->yieldContent('pemerintah_title', 'Pemerintah Desa'))"
        :subtitle="trim($__env->yieldContent('pemerintah_subtitle', 'Aparatur penyelenggara pemerintahan, permusyawaratan, produk hukum, dan bagan tata kerja desa.'))"
        :breadcrumbs="[
            ['label' => 'Pemerintah'],
            ['label' => trim($__env->yieldContent('pemerintah_breadcrumb', 'Informasi'))],
        ]"
    />

    <section class="civic-container -mt-8 relative z-20 space-y-5">
        @php
            $pemerintahTabs = [
                [
                    'label' => 'Pemerintah Desa',
                    'short' => 'Pemdes',
                    'route' => 'pemdes',
                    'url' => route('pemdes'),
                    'icon' => 'fa-user-tie',
                ],
                [
                    'label' => 'Badan Permusyawaratan',
                    'short' => 'BPD',
                    'route' => 'bpd',
                    'url' => route('bpd'),
                    'icon' => 'fa-scale-balanced',
                ],
                [
                    'label' => 'Produk Hukum',
                    'short' => 'Peraturan',
                    'route' => 'peraturan.*',
                    'url' => route('peraturan.index'),
                    'icon' => 'fa-gavel',
                ],
                [
                    'label' => 'Struktur Organisasi',
                    'short' => 'SOTK',
                    'route' => 'struktur',
                    'url' => route('struktur'),
                    'icon' => 'fa-sitemap',
                ],
            ];
        @endphp

        <nav aria-label="Submenu Pemerintah" class="civic-card p-2 overflow-x-auto">
            <div class="flex min-w-max sm:grid sm:grid-cols-4 gap-1.5">
                @foreach ($pemerintahTabs as $tab)
                    @php
                        $isActive = request()->routeIs($tab['route']);
                    @endphp
                    <a
                        href="{{ $tab['url'] }}"
                        @class([
                            'inline-flex items-center justify-center sm:justify-start gap-2 whitespace-nowrap rounded-xl px-3.5 py-2.5 font-display text-xs font-semibold transition-colors',
                            'bg-desa-800 text-white shadow-xs' => $isActive,
                            'text-desa-body hover:bg-desa-50 hover:text-desa-800' => !$isActive,
                        ])
                        @if ($isActive) aria-current="page" @endif
                    >
                        <i class="fa-solid {{ $tab['icon'] }} text-[11px] {{ $isActive ? 'text-desa-200' : 'text-desa-400' }}" aria-hidden="true"></i>
                        <span class="hidden sm:inline">{{ $tab['label'] }}</span>
                        <span class="sm:hidden">{{ $tab['short'] }}</span>
                    </a>
                @endforeach
            </div>
        </nav>

        <div class="civic-card p-5 sm:p-7">
            @yield('pemerintah_content')
        </div>
    </section>
    </div>
@endsection

