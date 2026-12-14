@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="Dokumentasi Desa"
        title="Galeri Foto Camplong II"
        subtitle="Arsip visual kegiatan masyarakat dan program pembangunan desa."
        :breadcrumbs="[['label' => 'Galeri']]"
    />

    <div class="civic-container -mt-10 relative z-20 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($galeris as $item)
                @php
                    $fotoPath = str_starts_with($item->foto, 'galeri/') ? asset('storage/' . $item->foto) : asset('storage/galeri/' . $item->foto);
                @endphp
                <a href="{{ route('galeri.show', $item->id) }}" class="civic-card-interactive overflow-hidden flex flex-col">
                    <div class="aspect-[16/10] bg-slate-100 overflow-hidden">
                        <img src="{{ $fotoPath }}" width="640" height="400" loading="lazy" decoding="async"
                            class="w-full h-full object-cover" alt="{{ $item->judul }}">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between gap-3">
                        <h2 class="text-base font-bold text-slate-900 line-clamp-2 leading-snug">{{ $item->judul }}</h2>
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span>Admin Desa</span>
                            <time datetime="{{ $item->created_at->toDateString() }}" class="tabular-nums">
                                {{ $item->created_at->translatedFormat('d M Y') }}
                            </time>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full civic-card p-12 text-center">
                    <p class="text-sm font-medium text-slate-500">Belum ada foto di galeri desa.</p>
                </div>
            @endforelse
        </div>

        @if(method_exists($galeris, 'links') && $galeris->hasPages())
            <div class="civic-card p-4">
                {{ $galeris->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
