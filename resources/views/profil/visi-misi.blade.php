@extends('profil.layout')

@section('profil_title', 'Visi & Misi Pembangunan')
@section('profil_subtitle', 'Arah kebijakan dan prioritas pembangunan Pemerintah Desa Camplong II, Kecamatan Fatuleu.')

@section('profil_content')
<div class="space-y-8">
    {{-- Banner Visi --}}
    <div data-reveal="up" class="rounded-2xl bg-desa-900 text-white p-6 sm:p-8 border border-desa-800 relative overflow-hidden">
        <div class="civic-grid-bg absolute inset-0 pointer-events-none" aria-hidden="true"></div>
        <div class="relative z-10 max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-desa-400/20 border border-desa-400/40 px-3 py-1 font-display text-[11px] font-bold uppercase tracking-wider text-desa-200 mb-3">
                Visi Desa Camplong II
            </span>
            <blockquote class="font-display text-lg sm:text-2xl font-bold leading-snug text-white">
                "Mewujudkan Masyarakat Desa Camplong II secara menyeluruh yang Maju, Mandiri, di Bidang Pertanian, Perkebunan, Peternakan, serta Sehat dan Sejahtera."
            </blockquote>
        </div>
    </div>

    {{-- Grid Misi Pembangunan --}}
    <div>
        <div class="mb-4" data-reveal="up">
            <p class="civic-eyebrow mb-1">Arah Langkah</p>
            <h2 class="text-xl font-bold text-slate-900">Enam Misi Pembangunan Desa</h2>
        </div>

        @php
            $misiList = [
                ['01', 'Reformasi Tata Kelola', 'Mengoptimalkan kinerja perangkat desa sesuai tugas pokok dan fungsi demi pelayanan masyarakat yang cepat dan akuntabel.'],
                ['02', 'Ekonomi & Kemandirian', 'Meningkatkan luas areal HMT (Hijauan Makanan Ternak), komoditas jambu mente, serta produktivitas pertanian lahan kering.'],
                ['03', 'Konservasi & Potensi Alam', 'Meningkatkan kapasitas sumber daya manusia dan memanfaatkan potensi alam serta destinasi unggulan untuk kesejahteraan warga.'],
                ['04', 'Perlindungan Sosial', 'Meningkatkan akses dan kualitas layanan kesehatan serta pendidikan masyarakat secara merata.'],
                ['05', 'Pembangunan Partisipatif', 'Meningkatkan kesejahteraan warga dengan melibatkan seluruh komponen masyarakat secara langsung dalam kegiatan pembangunan desa.'],
                ['06', 'Transparansi Anggaran', 'Melaksanakan pembangunan yang jujur, adil, transparan, dan dapat dipertanggungjawabkan kepada publik.'],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($misiList as $index => $misi)
                <div data-reveal="up" style="--reveal-delay: {{ $index * 50 }}ms"
                    class="rounded-xl border border-desa-line bg-desa-50/70 p-4 sm:p-5 flex items-start gap-4 hover:border-desa-700/50 hover:bg-white transition-colors">
                    <div class="w-10 h-10 rounded-xl bg-desa-800 text-desa-200 font-mono text-xs font-bold flex items-center justify-center shrink-0">
                        {{ $misi[0] }}
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-desa-950">{{ $misi[1] }}</h3>
                        <p class="mt-1 text-xs text-desa-body leading-relaxed">{{ $misi[2] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
