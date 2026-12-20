@extends('profil.layout')

@section('profil_title', 'Potensi Unggulan Desa')
@section('profil_subtitle', 'Kekayaan alam, pariwisata, pertanian, peternakan, serta pemberdayaan ekonomi lokal.')

@section('profil_content')
<div class="space-y-8">
    {{-- 1. Destinasi Utama: TWA Camplong --}}
    <div data-reveal="up" class="rounded-2xl border border-desa-line overflow-hidden bg-desa-900 text-white grid grid-cols-1 lg:grid-cols-12">
        <div class="lg:col-span-5 relative min-h-[220px] bg-desa-800">
            <img src="{{ asset('img/cover/gunung.webp') }}" width="800" height="540"
                alt="Kawasan Alam Desa Camplong II"
                class="w-full h-full object-cover">
        </div>
        <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-center space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-desa-400 px-3 py-1 font-display text-[11px] font-bold text-desa-950">Destinasi Utama</span>
                <span class="rounded-full bg-white/15 px-3 py-1 text-[11px] font-medium text-white/90">Jalur Lintas Timor</span>
            </div>

            <h2 class="text-xl sm:text-2xl font-bold text-white">Taman Wisata Alam (TWA) Camplong</h2>
            <p class="text-xs sm:text-sm text-[#d6eaec] leading-relaxed">
                Kawasan konservasi hutan yang menawarkan udara sejuk, kolam pemandian alami, serta gua bersejarah. Keberadaan TWA Camplong mendukung sektor pariwisata dan perputaran ekonomi warga sekitar.
            </p>

            <div class="flex flex-wrap gap-4 pt-1 text-xs font-medium text-desa-200">
                <span class="flex items-center gap-1.5"><i class="fas fa-check-circle" aria-hidden="true"></i> Kawasan Konservasi</span>
                <span class="flex items-center gap-1.5"><i class="fas fa-check-circle" aria-hidden="true"></i> Flora &amp; Fauna Endemik</span>
            </div>
        </div>
    </div>

    {{-- 2. Sektor Pertanian & Peternakan --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <article data-reveal="right" class="rounded-xl border border-slate-200 bg-slate-50/70 p-5 space-y-3">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center">
                    <i class="fas fa-seedling" aria-hidden="true"></i>
                </div>
                <span class="rounded-md bg-emerald-50 border border-emerald-200 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                    Pertanian
                </span>
            </div>
            <h3 class="text-base font-bold text-slate-900">Hortikultura &amp; Perkebunan</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Lahan subur di Camplong II menopang budidaya jagung, jambu mente, kelapa, dan aneka sayuran segar untuk pasokan wilayah Fatuleu dan sekitarnya.
            </p>
            <div class="pt-3 border-t border-slate-200 flex items-center justify-between text-xs">
                <span class="text-slate-500">Komoditas Utama</span>
                <span class="font-semibold text-slate-900">Jagung, Kelapa, Sayuran</span>
            </div>
        </article>

        <article data-reveal="left" style="--reveal-delay: 60ms" class="rounded-xl border border-slate-200 bg-slate-50/70 p-5 space-y-3">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 flex items-center justify-center">
                    <i class="fas fa-cow" aria-hidden="true"></i>
                </div>
                <span class="rounded-md bg-blue-50 border border-blue-200 px-2.5 py-1 text-[11px] font-semibold text-blue-700">
                    Peternakan
                </span>
            </div>
            <h3 class="text-base font-bold text-slate-900">Sentra Ternak Fatuleu</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Budaya beternak sapi secara turun-temurun menjadi penopang utama ekonomi rumah tangga, didukung pengembangan Hijauan Makanan Ternak (HMT).
            </p>
            <div class="pt-3 border-t border-slate-200 flex items-center justify-between text-xs">
                <span class="text-slate-500">Jenis Ternak</span>
                <span class="font-semibold text-slate-900">Sapi Timor, Kambing</span>
            </div>
        </article>
    </div>

    {{-- 3. Pemberdayaan Ekonomi & BUMDes --}}
    <div data-reveal="up" class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
        <div class="space-y-2 max-w-2xl">
            <p class="civic-eyebrow">Pemberdayaan Ekonomi Warga</p>
            <h3 class="text-lg font-bold text-slate-900">Pengembangan BUMDes &amp; Pasar Desa</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Badan Usaha Milik Desa (BUMDes) Camplong II berperan dalam pengelolaan pasar desa, layanan simpan pinjam, dan pemasaran produk usaha lokal warga.
            </p>
        </div>

        <a href="{{ route('lembaga.bumdes') }}" class="civic-btn-primary shrink-0 self-start md:self-auto">
            <span>Profil BUMDes</span>
            <i class="fas fa-arrow-right text-xs" aria-hidden="true"></i>
        </a>
    </div>
</div>
@endsection
