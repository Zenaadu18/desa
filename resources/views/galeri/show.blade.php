@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
@php
    $fotoPath = str_starts_with($item->foto, 'galeri/') ? asset('storage/' . $item->foto) : asset('storage/galeri/' . $item->foto);
@endphp

<div class="bg-slate-50 min-h-screen py-10 sm:py-14">
    <div class="civic-container max-w-4xl space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold text-blue-700 mb-1">Dokumentasi Desa</p>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $item->judul }}</h1>
                <p class="text-xs text-slate-500 mt-1 tabular-nums">
                    Dipublikasikan pada {{ $item->created_at->translatedFormat('d F Y') }}
                </p>
            </div>
            <a href="{{ route('galeri.index') }}" class="civic-btn-secondary shrink-0 self-start sm:self-auto">
                <i class="fas fa-arrow-left text-xs" aria-hidden="true"></i>
                <span>Kembali ke Galeri</span>
            </a>
        </div>

        <div class="civic-card overflow-hidden bg-slate-950 relative">
            <div class="flex items-center justify-center min-h-[360px] sm:min-h-[480px]">
                <img src="{{ $fotoPath }}" width="1280" height="720"
                    class="max-w-full max-h-[75vh] object-contain" alt="{{ $item->judul }}">
            </div>

            <div class="px-5 py-3.5 bg-white border-t border-slate-200 flex items-center justify-between gap-4">
                <p class="text-sm font-medium text-slate-800">{{ $item->judul }}</p>
                <a href="{{ route('galeri.show', $next_id) }}" class="civic-btn-primary text-xs py-2 px-3.5 shrink-0">
                    <span>Berikutnya</span>
                    <i class="fas fa-chevron-right text-[10px]" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
