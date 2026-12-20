@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
@php
    $statusEnum = $pengajuan->status instanceof \App\Enums\StatusPengajuan
        ? $pengajuan->status
        : \App\Enums\StatusPengajuan::tryFrom((string) $pengajuan->status);
    $statusValue = $statusEnum?->value ?? (string) $pengajuan->status;
    $statusLabel = $statusEnum?->label() ?? ucfirst($statusValue);
    $badgeClass = match($statusValue) {
        'diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
        'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
        default => 'bg-amber-50 text-amber-700 border-amber-200',
    };
@endphp

<div class="bg-slate-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="Detail Permohonan"
        :title="$pengajuan->layanan?->nama_layanan ?? 'Detail Pengajuan'"
        :subtitle="'Kode Tracking: #' . ($pengajuan->kode_tracking ?? $pengajuan->id)"
        :breadcrumbs="[
            ['label' => 'Layanan Saya', 'url' => route('pengajuan.index')],
            ['label' => 'Detail'],
        ]"
    />

    <div class="civic-container max-w-4xl -mt-12 relative z-20 space-y-6">
        <div class="civic-card p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 mb-6 border-b border-slate-200">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Data Formulir</h2>
                    <p class="text-xs text-slate-500 mt-0.5 tabular-nums">
                        Diajukan pada {{ $pengajuan->created_at->translatedFormat('d M Y, H:i') }}
                    </p>
                </div>

                <span class="inline-flex items-center rounded-lg border px-3 py-1.5 text-xs font-semibold self-start sm:self-auto {{ $badgeClass }}">
                    {{ $statusValue === 'selesai' ? 'Selesai — silakan ke kantor desa' : $statusLabel }}
                </span>
            </div>

            @if($pengajuan->catatan_admin)
                <div class="mb-6 rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-700">
                    <p class="font-bold text-slate-900 mb-1">Catatan Petugas:</p>
                    <p>{{ $pengajuan->catatan_admin }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @forelse($dataForm ?? [] as $label => $value)
                    @if(!is_array($value))
                        <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5">
                            <p class="text-[11px] font-medium text-slate-500 capitalize mb-0.5">
                                {{ str_replace('_', ' ', $label) }}
                            </p>
                            <p class="text-sm font-semibold text-slate-900 break-words">
                                {{ $value !== '' && $value !== null ? $value : '-' }}
                            </p>
                        </div>
                    @endif
                @empty
                    <p class="col-span-full text-sm text-slate-500">Tidak ada rincian formulir.</p>
                @endforelse
            </div>
        </div>

        <div class="civic-card p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-blue-700 flex items-center justify-center shrink-0">
                    <i class="fas fa-paperclip" aria-hidden="true"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">Berkas Lampiran</h2>
                    <p class="text-xs text-slate-500">Klik berkas untuk pratinjau dokumen yang Anda unggah.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                @forelse($pengajuan->lampiran as $file)
                    <button type="button" x-data
                        @click="$dispatch('open-preview-modal', { title: {{ Js::from($file->judul_file) }}, url: {{ Js::from($file->file_url) }} })"
                        class="flex w-full text-left items-center gap-3.5 p-3.5 rounded-xl bg-slate-50 border border-slate-200 hover:border-blue-600/50 hover:bg-white transition-colors">
                        <div class="w-10 h-10 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-500 shrink-0">
                            <i class="fas fa-file-alt" aria-hidden="true"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ $file->judul_file }}</p>
                            <p class="text-[11px] text-blue-700 font-medium mt-0.5">Lihat dokumen</p>
                        </div>
                    </button>
                @empty
                    <p class="col-span-full text-xs text-slate-500">Tidak ada berkas lampiran.</p>
                @endforelse
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('pengajuan.index') }}" class="civic-btn-secondary">
                <i class="fas fa-arrow-left text-xs" aria-hidden="true"></i>
                <span>Kembali ke Riwayat</span>
            </a>

            @if(($statusValue ?? '') === 'selesai')
                <a href="{{ route('pengajuan.cetak_pdf', $pengajuan->id) }}" class="civic-btn-primary">
                    <i class="fas fa-file-pdf text-xs" aria-hidden="true"></i>
                    <span>Unduh Surat (PDF)</span>
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
