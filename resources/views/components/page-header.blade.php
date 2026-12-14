@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'breadcrumbs' => [],
    'tone' => 'navy', // navy | rose
])

@php
    $bgClass = $tone === 'rose'
        ? 'bg-slate-900 border-b border-rose-500/30'
        : 'bg-civic-navy border-b border-slate-800';
    $eyebrowColor = $tone === 'rose' ? 'text-rose-400' : 'text-amber-400';
@endphp

<header class="{{ $bgClass }} relative overflow-hidden pt-12 pb-20 sm:pt-16 sm:pb-24 text-white">
    <div class="civic-grid-bg absolute inset-0 pointer-events-none" aria-hidden="true"></div>

    <div class="civic-container relative z-10">
        @if(!empty($breadcrumbs))
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs text-slate-300">
                <a href="{{ route('beranda') }}" class="hover:text-white transition-colors">Beranda</a>
                @foreach($breadcrumbs as $crumb)
                    <span class="text-slate-500" aria-hidden="true">/</span>
                    @if(!empty($crumb['url']))
                        <a href="{{ $crumb['url'] }}" class="hover:text-white transition-colors">{{ $crumb['label'] }}</a>
                    @else
                        <span class="text-white font-medium">{{ $crumb['label'] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif

        <div class="max-w-3xl">
            @if($eyebrow)
                <p class="text-xs font-semibold tracking-wide {{ $eyebrowColor }} mb-2">
                    {{ $eyebrow }}
                </p>
            @endif
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-white">
                {{ $title }}
            </h1>
            @if($subtitle)
                <p class="mt-3 text-sm sm:text-base text-slate-300 leading-relaxed max-w-2xl">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        @if(isset($actions))
            <div class="mt-6">
                {{ $actions }}
            </div>
        @endif
    </div>
</header>

