@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="Layanan Mandiri Warga"
        title="Pelacakan Status Permohonan"
        subtitle="Pantau status surat yang telah Anda ajukan melalui akun warga Desa Camplong II."
        :breadcrumbs="[['label' => 'Tracking Layanan']]"
    />

    <div class="civic-container max-w-3xl -mt-12 relative z-20">
        <div class="civic-card p-6 sm:p-10 text-center space-y-5">
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-civic-navy flex items-center justify-center mx-auto">
                <i class="fas fa-magnifying-glass text-lg" aria-hidden="true"></i>
            </div>

            <div class="max-w-lg mx-auto space-y-2">
                <h2 class="text-xl font-bold text-slate-900">Pantau Status Secara Langsung</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Demi menjaga kerahasiaan data pribadi warga (NIK &amp; dokumen syarat), status dan detail pengajuan hanya dapat diakses setelah masuk menggunakan akun warga Anda.
                </p>
            </div>

            <div class="flex flex-wrap justify-center gap-3 pt-2">
                @auth
                    <a href="{{ route('pengajuan.index') }}" class="civic-btn-accent">
                        <i class="fas fa-list-check text-xs" aria-hidden="true"></i>
                        <span>Lihat Riwayat &amp; Status Surat Saya</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="civic-btn-primary">
                        <i class="fas fa-sign-in-alt text-xs" aria-hidden="true"></i>
                        <span>Masuk dengan Akun Warga</span>
                    </a>
                @endauth
                <a href="{{ route('layanan.alur') }}" class="civic-btn-secondary">
                    Lihat Alur Pengajuan
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
