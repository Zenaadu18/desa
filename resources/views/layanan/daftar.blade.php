@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="Portal Pelayanan Mandiri"
        title="Pilih Jenis Layanan"
        subtitle="Pilih dokumen administrasi yang ingin Anda ajukan. Siapkan hasil pindai atau foto dokumen persyaratan (JPG/PNG/PDF)."
        :breadcrumbs="[['label' => 'Daftar Layanan']]"
    />

    <div class="civic-container -mt-12 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($layanans as $l)
                <article class="civic-card-interactive p-6 flex flex-col justify-between gap-5">
                    <div>
                        <div class="flex items-center gap-3.5 mb-3">
                            <div class="w-11 h-11 rounded-xl bg-slate-100 text-civic-navy flex items-center justify-center shrink-0">
                                @if($l->slug == 'skck')
                                    <i class="fas fa-shield-alt text-base" aria-hidden="true"></i>
                                @elseif($l->slug == 'akta')
                                    <i class="fas fa-file-medical text-base" aria-hidden="true"></i>
                                @elseif($l->slug == 'ktp-kk')
                                    <i class="fas fa-id-card text-base" aria-hidden="true"></i>
                                @else
                                    <i class="fas fa-file-alt text-base" aria-hidden="true"></i>
                                @endif
                            </div>
                            <h2 class="text-base font-bold text-slate-900 leading-snug">
                                {{ $l->nama_layanan }}
                            </h2>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            {{ $l->deskripsi ?? 'Ajukan permohonan surat pengantar dan dokumen kependudukan secara daring.' }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <a href="{{ route('pengajuan.create', $l->slug) }}"
                            class="inline-flex items-center justify-between w-full text-xs font-semibold text-blue-700 hover:text-amber-600 transition-colors">
                            <span>Mulai Pengajuan</span>
                            <i class="fas fa-arrow-right text-[11px]" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full civic-card p-12 text-center">
                    <i class="fas fa-box-open text-slate-300 text-4xl mb-3" aria-hidden="true"></i>
                    <p class="text-sm font-medium text-slate-600">Belum ada layanan yang tersedia saat ini.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10 rounded-2xl bg-civic-navy text-white p-6 sm:p-8 border border-slate-800 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-xl">
                <h3 class="text-lg font-bold text-white">Butuh Bantuan Pengajuan?</h3>
                <p class="mt-1.5 text-sm text-slate-300 leading-relaxed">
                    Jika Anda mengalami kendala saat mengisi formulir atau NIK belum terdaftar, hubungi petugas di Kantor Desa Camplong II atau sampaikan melalui halaman pengaduan.
                </p>
            </div>
            <a href="{{ route('layanan.lapor') }}" class="civic-btn-accent shrink-0 self-start md:self-auto">
                <i class="fas fa-headset text-xs" aria-hidden="true"></i>
                <span>Hubungi / Lapor</span>
            </a>
        </div>
    </div>
</div>
@endsection
