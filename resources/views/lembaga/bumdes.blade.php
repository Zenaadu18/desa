@extends('lembaga.layout')

@section('lembaga_title', 'BUMDes (Badan Usaha Milik Desa)')
@section('lembaga_subtitle', 'Badan Usaha Milik Desa yang mengelola potensi ekonomi lokal untuk kemandirian finansial desa.')
@section('lembaga_breadcrumb', 'BUMDes')

@section('lembaga_content')
<div class="rounded-2xl border border-dashed border-desa-line bg-desa-50 px-6 py-12 text-center" data-reveal="up">
    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-desa-800 text-white">
        <i class="fas fa-store text-xl" aria-hidden="true"></i>
    </div>
    <h2 class="font-display text-lg font-extrabold text-desa-950">Unit Usaha Sedang Dikembangkan</h2>
    <p class="mx-auto mt-2 max-w-lg text-sm text-desa-muted leading-relaxed">
        Saat ini Pemerintah Desa Camplong II sedang mengoptimalkan unit usaha BUMDes untuk pengelolaan pasar desa, layanan simpan pinjam, dan pemasaran produk ekonomi kreatif warga.
    </p>
</div>
@endsection
