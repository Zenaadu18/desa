

@extends('pemerintah.layout')

@section('pemerintah_title', 'Struktur Organisasi')
@section('pemerintah_subtitle', 'Bagan Susunan Organisasi dan Tata Kerja (SOTK) resmi Pemerintah Desa.')
@section('pemerintah_breadcrumb', 'Struktur Organisasi')

@section('pemerintah_content')
    @if ($struktur && $struktur->image)
        @php
            $chartUrl = asset('storage/' . $struktur->image);
            $chartTitle = $struktur->title ?: 'Bagan Struktur Organisasi Pemerintah Desa';
        @endphp

        <div class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <span class="civic-eyebrow">SOTK Pemerintahan</span>
                    <h2 class="civic-heading mt-1 text-lg sm:text-xl">{{ $chartTitle }}</h2>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        @click="$dispatch('open-preview-modal', {{ \Illuminate\Support\Js::from(['title' => $chartTitle, 'url' => $chartUrl]) }})"
                        class="civic-btn-primary px-3.5 py-2 text-xs"
                    >
                        <i class="fa-solid fa-magnifying-glass-plus text-[11px]" aria-hidden="true"></i>
                        <span>Perbesar Bagan</span>
                    </button>

                    <a
                        href="{{ $chartUrl }}"
                        download
                        class="civic-btn-secondary px-3.5 py-2 text-xs"
                    >
                        <i class="fa-solid fa-download text-[11px]" aria-hidden="true"></i>
                        <span>Unduh Gambar</span>
                    </a>
                </div>
            </div>

            <figure data-reveal="up" class="overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-3 sm:p-5">
                <img
                    src="{{ $chartUrl }}"
                    alt="{{ $chartTitle }}"
                    class="mx-auto max-h-[760px] w-full rounded-lg object-contain bg-white"
                >
                <figcaption class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-200/80 pt-3 text-xs text-slate-500">
                    <span>Klik tombol <strong class="font-semibold text-civic-navy">Perbesar Bagan</strong> untuk melihat detail tulisan dengan jelas.</span>
                    <span class="font-mono text-[11px]">Diperbarui {{ $struktur->updated_at->format('d M Y') }}</span>
                </figcaption>
            </figure>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4" data-reveal="up">
                <div class="flex items-start gap-3.5 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-civic-blue">
                        <i class="fa-regular fa-calendar-check text-sm" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-wider text-slate-500">Status Dokumen</p>
                        <p class="mt-0.5 text-sm font-bold text-civic-navy">SOTK Aktif &amp; Berlaku</p>
                        <p class="mt-0.5 text-xs text-slate-500">Pembaruan terakhir tercatat pada {{ $struktur->updated_at->format('d M Y') }}.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5 rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                        <i class="fa-solid fa-file-shield text-sm" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-wider text-slate-500">Koordinasi Kerja</p>
                        <p class="mt-0.5 text-sm font-bold text-civic-navy">Sekretariat, Pelaksana &amp; Kewilayahan</p>
                        <p class="mt-0.5 text-xs text-slate-500">Menghubungkan unsur pimpinan desa dengan unit layanan masyarakat.</p>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 px-6 py-12 text-center">
            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-200/70 text-slate-500">
                <i class="fa-solid fa-sitemap text-lg" aria-hidden="true"></i>
            </div>
            <h2 class="font-display text-base font-bold text-civic-navy">Bagan Struktur Belum Tersedia</h2>
            <p class="mx-auto mt-1 max-w-md text-xs text-slate-500">
                Gambar bagan Susunan Organisasi dan Tata Kerja Pemerintah Desa belum diunggah oleh admin desa.
            </p>
        </div>
    @endif
@endsection
