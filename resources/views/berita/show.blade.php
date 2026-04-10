@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-white min-h-screen py-20">
    <div class="container mx-auto px-4">

        {{-- WRAPPER KONTEN (Max-width agar mata tidak lelah membaca) --}}
        <div class="max-w-4xl mx-auto">

            {{-- BREADCRUMB & CATEGORY --}}
            <div class="mb-10 flex flex-wrap items-center gap-3">
                <a href="{{ route('berita.index') }}"
                    class="text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-blue-900 transition-all">Berita</a>
                <span class="text-slate-300 text-xs">/</span>
                <span
                    class="bg-blue-900 text-white text-[9px] font-black px-4 py-1.5 rounded-full tracking-widest uppercase shadow-lg shadow-blue-900/20">
                    {{ $berita->kategori ?? 'Informasi Aset' }}
                </span>
            </div>

            {{-- JUDUL BERITA --}}
            <h1
                class="text-4xl md:text-4xl font-black text-slate-900 leading-[1.1] tracking-tighter mb-10 uppercase italic">
                {{ $berita->judul }}
            </h1>

            {{-- METADATA PENULIS & TANGGAL --}}
            <div
                class="flex flex-col md:flex-row md:items-center justify-between py-8 mb-12 border-y border-slate-100 gap-6">
                <div class="flex items-center">
                    <div
                        class="w-12 h-12 bg-slate-900 rounded-2xl flex items-center justify-center text-white mr-4 shadow-xl shadow-slate-900/20">
                        <i class="fas fa-user-shield text-sm"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">
                            Publikasi Oleh</p>
                        <p class="text-sm font-black text-blue-900 uppercase tracking-tight tracking-widest">Admin
                            Bapenda NTT</p>
                    </div>
                </div>
                <div class="flex items-center gap-6">
                    <div class="text-right">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">
                            Waktu Rilis</p>
                        <p class="text-sm font-bold text-slate-700 italic">{{ $berita->created_at->translatedFormat('d F
                            Y') }}</p>
                    </div>
                    <div class="flex gap-2 ml-4 border-l pl-6 border-slate-100">
                        <button title="Share Facebook"
                            class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 hover:bg-blue-600 hover:text-white transition-all"><i
                                class="fab fa-facebook-f text-xs"></i></button>
                        <button title="Share WhatsApp"
                            class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 hover:bg-green-600 hover:text-white transition-all"><i
                                class="fab fa-whatsapp text-xs"></i></button>
                    </div>
                </div>
            </div>

            {{-- GAMBAR UTAMA --}}
            <div class="relative group mb-16">
                <div
                    class="rounded-[2.5rem] md:rounded-[3.5rem] overflow-hidden shadow-3xl bg-slate-50 border border-slate-100">
                    @if($berita->gambar)
                    <img src="{{ asset('storage/berita/' . $berita->gambar) }}"
                        class="w-full h-auto max-h-[600px] object-cover group-hover:scale-105 transition-transform duration-[2s]"
                        alt="{{ $berita->judul }}">
                    @else
                    <img src="{{ asset('img/default-berita.jpg') }}" class="w-full h-auto" alt="Default">
                    @endif
                </div>

                {{-- KETERANGAN GAMBAR --}}
                @if($berita->keterangan_gambar)
                <div class="mt-4 px-6 md:px-10 flex items-start space-x-3 italic">
                    <div class="mt-2 w-8 h-[1px] bg-slate-300"></div> {{-- Garis dekoratif kecil --}}
                    <p class="text-sm text-slate-500 leading-relaxed font-medium">
                        <span
                            class="font-bold text-slate-700 not-italic uppercase tracking-tighter text-[10px] mr-1">Ket
                            :</span>
                        {{ $berita->keterangan_gambar }}
                    </p>
                </div>
                @endif

                <div class="absolute -bottom-6 -left-6 w-32 h-32 bg-blue-900 rounded-full blur-[80px] opacity-10 z-0">
                </div>
            </div>

            {{-- ISI BERITA (EDITORIAL STYLE) --}}
            <article class="editorial-body">
                {{-- Gunakan {!! !!} tanpa nl2br agar tag HTML dari editor terbaca --}}
                <div class="prose prose-slate prose-lg max-w-none text-justify berita-content">
                    {!! $berita->konten !!}
                </div>
            </article>

            {{-- GALERI (Opsional) --}}
            @if(isset($berita->galeri) && is_array($berita->galeri))
            <div class="mt-24 pt-20 border-t border-slate-100">
                <div class="flex items-center justify-between mb-12">
                    <h3 class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic">Galeri <span
                            class="text-orange-500">Kegiatan</span></h3>
                    <div class="h-1 flex-1 bg-slate-50 ml-8 rounded-full"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @foreach($berita->galeri as $foto)
                    <div
                        class="group relative rounded-[2.5rem] overflow-hidden aspect-video shadow-xl border-4 border-white transform hover:-rotate-1 transition-all duration-500">
                        <img src="{{ asset('storage/berita/' . $foto) }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div
                            class="absolute inset-0 bg-blue-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                            <i class="fas fa-search-plus text-white text-3xl"></i>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- SECTION BACA JUGA --}}
            <div class="mt-24 pt-20 border-t border-slate-100">
                <div class="flex items-center space-x-4 mb-10">
                    <div class="w-2 h-8 bg-blue-900 rounded-full"></div>
                    <h3 class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic">
                        Baca <span class="text-blue-600">Juga</span>
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($beritaLainnya as $item)
                    <a href="{{ route('berita.show', $item->slug) }}" class="group block">
                        <div class="relative overflow-hidden rounded-[2rem] aspect-[4/3] mb-5 shadow-lg shadow-slate-200/50">
                            {{-- Image --}}
                            @if($item->gambar)
                                <img src="{{ asset('storage/berita/' . $item->gambar) }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <img src="{{ asset('img/default-berita.jpg') }}" class="w-full h-full object-cover">
                            @endif
                            
                            
                        </div>
                        
                        {{-- Title --}}
                        <h4 class="text-lg font-black text-slate-800 leading-tight group-hover:text-blue-700 transition-colors line-clamp-2 uppercase italic tracking-tighter">
                            {{ $item->judul }}
                        </h4>
                        
                        {{-- Date --}}
                        <div class="flex items-center mt-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                            <i class="far fa-calendar-alt mr-2"></i>
                            {{ $item->created_at->translatedFormat('d M Y') }}
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>

            {{-- FOOTER / BACK NAVIGATION --}}
            <div
                class="mt-24 py-12 border-t border-slate-100 flex flex-col md:flex-row items-center justify-between gap-8">
                <a href="{{ route('berita.index') }}"
                    class="group flex items-center gap-4 text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 hover:text-blue-900 transition-all">
                    <i class="fas fa-arrow-left text-[10px] group-hover:-translate-x-3 transition-transform"></i>
                    Kembali ke Daftar Berita
                </a>

                <div class="flex items-center gap-6">
                    <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Bagikan Berita:</span>
                    <div class="flex gap-3">
                        <a href="#"
                            class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-blue-900 hover:text-white transition-all shadow-sm"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="#"
                            class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-green-500 hover:text-white transition-all shadow-sm"><i
                                class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- CSS KHUSUS UNTUK RAPIH RATA KIRI-KANAN --}}
<style>
    /* Styling Paragraf dari CKEditor */
    .editorial-body .prose p {
        text-align: justify;
        /* Rata Kiri Kanan */
        text-justify: inter-word;
        /* Mengatur spasi antar kata agar tidak berantakan */
        line-height: 1.85;
        /* Spasi antar baris yang nyaman */
        margin-bottom: 2rem;
        /* Jarak antar paragraf */
        color: #334155;
        /* Slate 700 */
        font-size: 1.15rem;
    }

    /* Huruf pertama di awal berita dibuat besar (Dropcap) */
    .editorial-body .prose p:first-of-type::first-letter {
        float: left;
        font-size: 4rem;
        line-height: 1;
        font-weight: 900;
        padding-right: 0.75rem;
        color: #1e3a8a;
        /* Blue 900 */
        text-transform: uppercase;
        font-style: italic;
    }

    /* Styling Heading di dalam Berita */
    .editorial-body .prose h2,
    .editorial-body .prose h3 {
        color: #0f172a;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: -0.05em;
        margin-top: 3rem;
        margin-bottom: 1rem;
    }

    /* Styling Gambar di dalam konten */
    .editorial-body .prose img {
        border-radius: 2rem;
        box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1);
        margin: 3rem 0;
    }

    /* Styling Kutipan/Blockquote */
    .editorial-body .prose blockquote {
        border-left: 6px solid #f97316;
        /* Orange 500 */
        background-color: #f8fafc;
        padding: 1.5rem 2rem;
        border-radius: 0 1.5rem 1.5rem 0;
        font-style: italic;
        color: #1e3a8a;
    }

    /* Responsif Mobile */
    @media (max-width: 768px) {
        .editorial-body .prose p {
            text-align: left;
            /* Pada Mobile lebih nyaman rata kiri */
            font-size: 1.05rem;
        }

        .editorial-body .prose p:first-of-type::first-letter {
            font-size: 3rem;
        }
    }

    /* Membatasi judul 'Baca Juga' maksimal 2 baris agar rapi */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }

    /* Efek hover pada card 'Baca Juga' */
    .group:hover img {
        filter: brightness(0.9);
    }
</style>
@endsection