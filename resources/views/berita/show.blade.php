@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
@php
    $gambarPath = $berita->gambar
        ? (str_starts_with($berita->gambar, 'berita/') ? asset('storage/' . $berita->gambar) : asset('storage/berita/' . $berita->gambar))
        : null;
    $shareUrl = urlencode(url()->current());
    $shareTitle = urlencode($berita->judul);
@endphp

<div class="bg-slate-50 min-h-screen py-10 sm:py-14">
    <div class="civic-container max-w-4xl">
        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('beranda') }}" class="hover:text-slate-900">Beranda</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('berita.index') }}" class="hover:text-slate-900">Berita</a>
            <span aria-hidden="true">/</span>
            <span class="font-semibold text-blue-700">{{ $berita->kategori ?? 'Berita Desa' }}</span>
        </nav>

        <article class="civic-card p-6 sm:p-10">
            <header class="pb-6 mb-6 border-b border-slate-200">
                <span class="inline-block rounded-md bg-blue-50 border border-blue-200 px-2.5 py-1 text-xs font-semibold text-blue-700 mb-3">
                    {{ $berita->kategori ?? 'Berita Desa' }}
                </span>

                <h1 class="text-2xl sm:text-4xl font-bold text-slate-900 leading-tight tracking-tight">
                    {{ $berita->judul }}
                </h1>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-600">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-civic-navy text-white flex items-center justify-center shrink-0">
                            <i class="fas fa-landmark text-xs" aria-hidden="true"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-slate-900">Admin Pemerintah Desa Camplong II</p>
                            <time datetime="{{ $berita->created_at->toDateString() }}" class="text-slate-500 tabular-nums">
                                {{ $berita->created_at->translatedFormat('d F Y') }}
                            </time>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer"
                            aria-label="Bagikan ke Facebook"
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-white text-slate-600 hover:border-blue-600 hover:text-blue-700 flex items-center justify-center transition-colors">
                            <i class="fab fa-facebook-f text-xs" aria-hidden="true"></i>
                        </a>
                        <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener noreferrer"
                            aria-label="Bagikan ke WhatsApp"
                            class="w-9 h-9 rounded-xl border border-slate-200 bg-white text-slate-600 hover:border-emerald-600 hover:text-emerald-700 flex items-center justify-center transition-colors">
                            <i class="fab fa-whatsapp text-sm" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </header>

            @if($gambarPath)
                <figure class="mb-8">
                    <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                        <img src="{{ $gambarPath }}" width="1200" height="720"
                            class="w-full max-h-[520px] object-cover" alt="{{ $berita->judul }}">
                    </div>
                    @if($berita->keterangan_gambar)
                        <figcaption class="mt-2.5 text-xs text-slate-500">
                            {{ $berita->keterangan_gambar }}
                        </figcaption>
                    @endif
                </figure>
            @endif

            <div class="prose prose-slate max-w-none prose-headings:font-bold prose-a:text-blue-700 prose-img:rounded-xl text-slate-700 leading-relaxed">
                {!! clean($berita->konten) !!}
            </div>

            @if(isset($berita->galeri) && is_array($berita->galeri))
                <section class="mt-10 pt-8 border-t border-slate-200">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">Galeri Kegiatan</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($berita->galeri as $foto)
                            @php
                                $subFoto = str_starts_with($foto, 'berita/') ? asset('storage/' . $foto) : asset('storage/berita/' . $foto);
                            @endphp
                            <div class="rounded-xl overflow-hidden border border-slate-200 aspect-video bg-slate-100">
                                <img src="{{ $subFoto }}" width="640" height="360" loading="lazy" class="w-full h-full object-cover" alt="Dokumentasi kegiatan">
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </article>

        @if($beritaLainnya->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-xl font-bold text-slate-900 mb-5">Berita Lainnya</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    @foreach($beritaLainnya as $item)
                        @php
                            $otherPath = $item->gambar
                                ? (str_starts_with($item->gambar, 'berita/') ? asset('storage/' . $item->gambar) : asset('storage/berita/' . $item->gambar))
                                : null;
                        @endphp
                        <a href="{{ route('berita.show', $item->slug) }}" class="civic-card-interactive overflow-hidden flex flex-col">
                            <div class="aspect-[16/10] bg-slate-100">
                                @if($otherPath)
                                    <img src="{{ $otherPath }}" width="480" height="300" loading="lazy" class="w-full h-full object-cover" alt="{{ $item->judul }}">
                                @endif
                            </div>
                            <div class="p-4">
                                <p class="text-[11px] text-slate-500 tabular-nums mb-1">{{ $item->created_at->translatedFormat('d M Y') }}</p>
                                <h3 class="text-sm font-bold text-slate-900 line-clamp-2">{{ $item->judul }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <div class="mt-8">
            <a href="{{ route('berita.index') }}" class="civic-btn-secondary">
                <i class="fas fa-arrow-left text-xs" aria-hidden="true"></i>
                <span>Kembali ke Daftar Berita</span>
            </a>
        </div>
    </div>
</div>
@endsection
