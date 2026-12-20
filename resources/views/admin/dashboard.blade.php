@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
<div class="space-y-8">
    <div class="civic-card p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold text-blue-700 mb-1">Panel Administrasi</p>
            <h2 class="text-2xl font-bold text-slate-900">
                Selamat datang, {{ Auth::user()->name }}
            </h2>
            <p class="text-sm text-slate-600 mt-1">
                Kelola layanan pengajuan warga, publikasi berita, dan informasi Desa Camplong II.
            </p>
        </div>
        <div class="rounded-xl bg-slate-50 border border-slate-200 px-4 py-3 text-left sm:text-right shrink-0">
            <p class="text-[11px] font-medium text-slate-500">Tanggal Sistem</p>
            <p class="text-sm font-bold text-slate-900 tabular-nums">{{ now()->translatedFormat('d F Y') }}</p>
        </div>
    </div>

    @if(isset($totalBerita) || isset($totalGaleri) || isset($beritaHariIni))
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <a href="{{ route('admin.pengajuan.index', ['status' => 'pending']) }}" class="civic-card-interactive p-5">
                <p class="text-xs text-slate-500">Pengajuan Pending</p>
                <p class="mt-1 text-2xl font-bold text-amber-700 tabular-nums">{{ $pengajuanPending ?? 0 }}</p>
            </a>
            <a href="{{ route('admin.pengajuan.index', ['status' => 'diproses']) }}" class="civic-card-interactive p-5">
                <p class="text-xs text-slate-500">Pengajuan Diproses</p>
                <p class="mt-1 text-2xl font-bold text-blue-700 tabular-nums">{{ $pengajuanDiproses ?? 0 }}</p>
            </a>
            <a href="{{ route('admin.pengaduan.index') }}" class="civic-card-interactive p-5">
                <p class="text-xs text-slate-500">Pengaduan Baru</p>
                <p class="mt-1 text-2xl font-bold text-rose-700 tabular-nums">{{ $pengaduanBaru ?? 0 }}</p>
            </a>
            <div class="civic-card p-5">
                <p class="text-xs text-slate-500">Total Berita</p>
                <p class="mt-1 text-2xl font-bold text-slate-900 tabular-nums">{{ $totalBerita ?? 0 }}</p>
            </div>
            <div class="civic-card p-5">
                <p class="text-xs text-slate-500">Total Galeri</p>
                <p class="mt-1 text-2xl font-bold text-slate-900 tabular-nums">{{ $totalGaleri ?? 0 }}</p>
            </div>
        </div>
    @endif

    <div>
        <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Akses Cepat Layanan &amp; Konten</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('admin.pengajuan.index') }}" class="civic-card-interactive p-5 flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                    <i class="fas fa-file-signature" aria-hidden="true"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900">Layanan Pengajuan</h4>
                    <p class="text-xs text-slate-600 mt-1">Verifikasi permohonan surat warga dan cetak dokumen.</p>
                </div>
            </a>

            <a href="{{ route('admin.berita.index') }}" class="civic-card-interactive p-5 flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                    <i class="fas fa-newspaper" aria-hidden="true"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900">Kelola Berita</h4>
                    <p class="text-xs text-slate-600 mt-1">Publikasikan informasi dan pengumuman kegiatan desa.</p>
                </div>
            </a>

            <a href="{{ route('admin.galeri.index') }}" class="civic-card-interactive p-5 flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                    <i class="fas fa-images" aria-hidden="true"></i>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900">Dokumentasi Galeri</h4>
                    <p class="text-xs text-slate-600 mt-1">Unggah foto dokumentasi kegiatan masyarakat desa.</p>
                </div>
            </a>
        </div>
    </div>

    @if(Auth::user()->role === 'super_admin')
        <div>
            <h3 class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Konfigurasi Institusi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('admin.pemerintah.index') }}" class="rounded-2xl bg-civic-navy text-white p-5 border border-slate-800 hover:bg-civic-navy-soft transition-colors flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-white/10 text-amber-400 flex items-center justify-center shrink-0">
                        <i class="fas fa-users-cog" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white">Struktur Pemerintah</h4>
                        <p class="text-xs text-slate-300 mt-0.5">Kelola data perangkat desa dan BPD.</p>
                    </div>
                </a>

                <a href="{{ route('admin.apbdesa.index') }}" class="rounded-2xl bg-civic-navy text-white p-5 border border-slate-800 hover:bg-civic-navy-soft transition-colors flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-white/10 text-emerald-400 flex items-center justify-center shrink-0">
                        <i class="fas fa-coins" aria-hidden="true"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white">Transparansi APBDesa</h4>
                        <p class="text-xs text-slate-300 mt-0.5">Perbarui anggaran dan realisasi APBDesa.</p>
                    </div>
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
