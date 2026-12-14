@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="min-h-screen bg-slate-50 pb-20">
    <x-page-header
        eyebrow="Tentang Desa Camplong II"
        title="Profil Desa"
        subtitle="Sejarah, visi misi, potensi wilayah, serta kondisi geografis dan demografis Desa Camplong II."
        :breadcrumbs="[['label' => 'Profil Desa']]"
    />

    <div class="civic-container max-w-5xl -mt-12 relative z-20 space-y-8">
        <div class="civic-card p-6 sm:p-10">
            @yield('profil_content')
        </div>

        <nav aria-label="Navigasi Profil Desa" class="pt-4">
            <p class="text-xs font-semibold text-slate-500 text-center mb-4">Jelajahi Bagian Profil</p>
            @php
                $navItems = [
                    ['url' => '/profil/sejarah', 'label' => 'Perjalanan Sejarah'],
                    ['url' => '/profil/visi-misi', 'label' => 'Visi & Misi'],
                    ['url' => '/profil/potensi', 'label' => 'Potensi Desa'],
                    ['url' => '/profil/geografis', 'label' => 'Geografis & Demografis'],
                ];
            @endphp
            <div class="flex flex-wrap justify-center gap-2.5">
                @foreach($navItems as $item)
                    @php $active = Request::is(ltrim($item['url'], '/')); @endphp
                    <a href="{{ url($item['url']) }}"
                        class="px-4 py-2.5 rounded-xl text-xs font-semibold border transition-colors {{ $active ? 'bg-civic-navy border-civic-navy text-white' : 'bg-white border-slate-200 text-slate-700 hover:border-blue-700 hover:text-blue-700' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>
    </div>
</div>
@endsection
