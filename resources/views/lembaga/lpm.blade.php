@extends('lembaga.layout')

@section('lembaga_title', 'Lembaga Pemberdayaan Masyarakat (LPM)')
@section('lembaga_subtitle', 'Lembaga mitra Pemerintah Desa dalam perencanaan dan penggerak pembangunan secara gotong royong.')
@section('lembaga_breadcrumb', 'LPM')

@section('lembaga_content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-8 space-y-4" data-reveal="up">
        <div>
            <p class="civic-eyebrow mb-1">Pembangunan Partisipatif</p>
            <h2 class="civic-heading">Tugas &amp; Fungsi Utama LPM</h2>
        </div>

        <ul class="space-y-3 text-sm text-desa-body">
            <li class="flex items-start gap-3 rounded-xl border border-desa-100 bg-desa-50 p-4">
                <i class="fas fa-check-circle text-desa-700 mt-0.5 shrink-0" aria-hidden="true"></i>
                <span>Menyusun rencana pembangunan desa yang partisipatif bersama pemerintah dan warga.</span>
            </li>
            <li class="flex items-start gap-3 rounded-xl border border-desa-100 bg-desa-50 p-4">
                <i class="fas fa-check-circle text-desa-700 mt-0.5 shrink-0" aria-hidden="true"></i>
                <span>Menggerakkan swadaya dan semangat gotong royong masyarakat di seluruh dusun.</span>
            </li>
            <li class="flex items-start gap-3 rounded-xl border border-desa-100 bg-desa-50 p-4">
                <i class="fas fa-check-circle text-desa-700 mt-0.5 shrink-0" aria-hidden="true"></i>
                <span>Melaksanakan serta mengendalikan progres pembangunan desa secara transparan.</span>
            </li>
        </ul>
    </div>

    <aside class="lg:col-span-4 rounded-2xl border border-desa-line bg-desa-50 p-6 text-center" data-reveal="left" style="--reveal-delay: 80ms">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-desa-800 text-white flex items-center justify-center mb-4">
            <i class="fas fa-user-tie text-2xl" aria-hidden="true"></i>
        </div>
        <p class="font-display text-[11px] font-bold uppercase tracking-wider text-desa-700">Kepemimpinan</p>
        <h3 class="mt-1 font-display text-base font-bold text-desa-950">Ketua LPM</h3>
        <p class="mt-1 text-xs text-desa-muted">Data pengurus sedang dilengkapi oleh admin desa.</p>
    </aside>
</div>
@endsection
