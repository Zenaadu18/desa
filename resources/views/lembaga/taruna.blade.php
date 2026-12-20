@extends('lembaga.layout')

@section('lembaga_title', 'Karang Taruna')
@section('lembaga_subtitle', 'Wadah pengembangan generasi muda Desa Camplong II yang kreatif, tangguh, dan berjiwa sosial.')
@section('lembaga_breadcrumb', 'Karang Taruna')

@section('lembaga_content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="rounded-2xl bg-desa-900 text-white p-6 sm:p-7 flex flex-col justify-center" data-reveal="right">
        <p class="font-display text-[11px] font-bold uppercase tracking-wider text-desa-400 mb-2">Visi Pemuda Desa</p>
        <blockquote class="font-display text-lg font-bold leading-snug text-white">
            "Membangun pemuda Desa Camplong II yang tangguh, inovatif, dan menjadi pilar kesejahteraan sosial."
        </blockquote>
    </div>

    <div class="rounded-2xl border border-desa-line bg-desa-50 p-6 sm:p-7 space-y-4" data-reveal="left" style="--reveal-delay: 60ms">
        <h2 class="font-display text-base font-bold text-desa-950">Bidang Fokus Kegiatan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="rounded-xl bg-white border border-desa-100 p-4 text-center">
                <i class="fas fa-futbol text-desa-700 text-lg mb-2" aria-hidden="true"></i>
                <p class="text-xs font-bold text-desa-950">Olahraga</p>
            </div>
            <div class="rounded-xl bg-white border border-desa-100 p-4 text-center">
                <i class="fas fa-music text-desa-700 text-lg mb-2" aria-hidden="true"></i>
                <p class="text-xs font-bold text-desa-950">Seni Budaya</p>
            </div>
            <div class="rounded-xl bg-white border border-desa-100 p-4 text-center">
                <i class="fas fa-lightbulb text-desa-700 text-lg mb-2" aria-hidden="true"></i>
                <p class="text-xs font-bold text-desa-950">Kewirausahaan</p>
            </div>
        </div>
    </div>
</div>
@endsection
