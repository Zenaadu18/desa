@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="Standar Pelayanan Publik"
        title="Alur & Prosedur Layanan"
        subtitle="Tahapan pengurusan dokumen administrasi kependudukan di Pemerintah Desa Camplong II."
        :breadcrumbs="[['label' => 'Alur Pelayanan']]"
    />

    <div class="civic-container max-w-4xl -mt-12 relative z-20 space-y-6">
        <div class="civic-card p-6 sm:p-10">
            <div class="border-l-4 border-amber-600 pl-4 mb-8">
                <h2 class="text-xl font-bold text-slate-900">Prosedur Administrasi Surat</h2>
                <p class="text-sm text-slate-600 mt-1">Ikuti langkah berikut untuk pengajuan daring maupun tatap muka di kantor desa.</p>
            </div>

            @php
                $steps = [
                    ['num' => '01', 'title' => 'Persiapan Berkas', 'desc' => 'Siapkan dokumen persyaratan seperti KK, KTP, dan Surat Pengantar RT/RW (bila disyaratkan) dalam bentuk fisik atau foto/scan.'],
                    ['num' => '02', 'title' => 'Pengajuan & Verifikasi', 'desc' => 'Kirim permohonan melalui Layanan Mandiri atau serahkan berkas ke petugas loket kantor desa pada jam kerja.'],
                    ['num' => '03', 'title' => 'Pemrosesan Dokumen', 'desc' => 'Perangkat desa memverifikasi kelengkapan syarat, menyusun draf surat, dan meneruskannya untuk penandatanganan Kepala Desa.'],
                    ['num' => '04', 'title' => 'Pengambilan Dokumen', 'desc' => 'Setelah status selesai, ambil dokumen fisik yang telah dilegalisir di kantor desa dengan menunjukkan identitas pemohon.'],
                ];
            @endphp

            <ol class="space-y-6">
                @foreach($steps as $step)
                    <li class="flex gap-4 sm:gap-6 items-start">
                        <div class="w-11 h-11 rounded-xl bg-civic-navy text-white font-mono text-sm font-bold flex items-center justify-center shrink-0">
                            {{ $step['num'] }}
                        </div>
                        <div class="pt-0.5 pb-5 border-b border-slate-100 flex-1 last:border-0">
                            <h3 class="text-base font-bold text-slate-900">{{ $step['title'] }}</h3>
                            <p class="mt-1 text-sm text-slate-600 leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="rounded-xl bg-slate-50 border border-slate-200 p-5">
                    <h4 class="text-sm font-bold text-slate-900 mb-2 flex items-center gap-2">
                        <i class="fas fa-clock text-amber-600" aria-hidden="true"></i>
                        <span>Jam Pelayanan Kantor</span>
                    </h4>
                    <ul class="text-xs text-slate-600 space-y-1.5 tabular-nums">
                        <li>Senin - Kamis: 08.00 - 14.30 WITA</li>
                        <li>Jumat: 08.00 - 11.30 WITA</li>
                    </ul>
                </div>

                <div class="rounded-xl bg-civic-navy text-white p-5">
                    <h4 class="text-sm font-bold text-white mb-2 flex items-center gap-2">
                        <i class="fas fa-circle-check text-amber-400" aria-hidden="true"></i>
                        <span>Bebas Biaya</span>
                    </h4>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Seluruh pelayanan administrasi surat di Kantor Desa Camplong II tidak dipungut biaya (gratis).
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
