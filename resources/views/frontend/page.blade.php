@extends('layouts.app') {{-- Sesuaikan dengan layout utama website Anda --}}

@section('content')
<div class="bg-slate-50 min-h-screen py-12">
    <div class="max-w-5xl mx-auto px-6">
        {{-- Breadcrumb Otomatis --}}
        <nav class="flex mb-8 text-sm text-slate-400">
            <a href="/" class="hover:text-blue-900">Beranda</a>
            <span class="mx-2">/</span>
            <span class="text-slate-600 font-medium">{{ $page->title }}</span>
        </nav>

        <article class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            {{-- Header Halaman --}}
            <div class="px-8 py-10 bg-gradient-to-b from-slate-50 to-white border-b border-slate-100">
                <h1 class="text-4xl font-extrabold text-slate-900 leading-tight">
                    {{ $page->title }}
                </h1>
                <div class="mt-4 flex items-center text-slate-400 text-xs">
                    <i class="far fa-calendar-alt mr-2"></i> Terakhir diperbarui: {{ $page->updated_at->format('d M Y') }}
                </div>
            </div>

            {{-- Isi Konten dari CKEditor --}}
            <div class="px-8 py-12 prose prose-slate max-w-none prose-img:rounded-2xl prose-headings:text-blue-900">
                {!! $page->content !!}
            </div>
        </article>
    </div>
</div>

<style>
    /* Styling tambahan agar konten dari Editor terlihat rapi */
    .prose table { width: 100%; border-collapse: collapse; margin: 2rem 0; }
    .prose th, .prose td { border: 1px solid #e2e8f0; padding: 0.75rem; }
    .prose th { bg-color: #f8fafc; }
</style>
@endsection