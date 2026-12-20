@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
    'tone' => 'teal', // teal | rose
])

@php
    $bgClass = $tone === 'rose'
        ? 'bg-desa-950 border-b border-rose-500/30'
        : 'bg-desa-900';
    $eyebrowColor = $tone === 'rose' ? 'text-rose-300' : 'text-desa-400';
@endphp

<header class="{{ $bgClass }} relative overflow-hidden pt-8 pb-16 sm:pt-10 sm:pb-20 text-white">
    <img src="{{ asset('img/cover/gunung.webp') }}"
        width="1920" height="480"
        loading="eager" decoding="async"
        alt=""
        aria-hidden="true"
        class="absolute inset-0 w-full h-full object-cover opacity-20 pointer-events-none">
    <div class="absolute inset-0 bg-gradient-to-b from-desa-900/80 via-desa-800/70 to-desa-950/90 pointer-events-none" aria-hidden="true"></div>

    <div class="civic-container relative z-10 civic-enter">
        @if(!empty($breadcrumbs))
            <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-xs text-desa-200">
                <a href="{{ route('beranda') }}" class="hover:text-white transition-colors">Beranda</a>
                @foreach($breadcrumbs as $crumb)
                    <span class="text-white/40" aria-hidden="true">/</span>
                    @if(!empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}" class="hover:text-white transition-colors">{{ $crumb['label'] }}</a>
                    @else
                        <span class="text-white font-medium">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <div class="max-w-2xl">
            @if($eyebrow)
                <p class="font-display text-[11px] font-semibold uppercase tracking-wider {{ $eyebrowColor }} mb-1.5">
                    {{ $eyebrow }}
                </p>
            @endif
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-white leading-snug">
                {{ $title }}
            </h1>
            @if($subtitle)
                <p class="mt-2 text-xs sm:text-sm text-[#dcecef] leading-relaxed max-w-xl">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        @if(isset($actions))
            <div class="mt-5">
                {{ $actions }}
            </div>
        @endif
    </div>

    <svg class="absolute left-0 right-0 -bottom-px w-full h-7 sm:h-9 pointer-events-none z-[2]" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true">
        <path fill="#f2f7f8" d="M0,26 C260,58 540,4 860,34 C1120,56 1300,14 1440,30 L1440,60 L0,60 Z" />
    </svg>
</header>
