@extends('layouts.app')

@section('no-hero', '1')

@section('content')
<div class="bg-desa-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="Layanan Mandiri Warga"
        title="Pelacakan Status Permohonan"
        subtitle="Masukkan kode tracking surat Anda (contoh: C2-20261220XXXX) untuk melihat progres secara langsung."
        :breadcrumbs="[['label' => 'Tracking Layanan']]"
    />

    <div class="civic-container max-w-3xl -mt-8 relative z-20 space-y-6">
        <form method="GET" action="{{ route('layanan.tracking') }}" class="civic-card p-6 sm:p-8 space-y-4">
            <label for="kode-tracking" class="civic-label">Kode Tracking Pengajuan</label>
            <div class="flex flex-col sm:flex-row gap-3">
                <input id="kode-tracking" type="text" name="kode" value="{{ $kode ?? '' }}" required
                    placeholder="Masukkan kode tracking, mis. C2-2026..."
                    class="civic-input flex-1 font-mono uppercase">
                <button type="submit" class="civic-btn-primary shrink-0">
                    <i class="fas fa-magnifying-glass text-xs" aria-hidden="true"></i>
                    <span>Lacak Status</span>
                </button>
            </div>
        </form>

        @if(!empty($kode))
            @if($hasil)
                @php
                    $statusEnum = $hasil->status instanceof \App\Enums\StatusPengajuan
                        ? $hasil->status
                        : \App\Enums\StatusPengajuan::tryFrom((string) $hasil->status);
                    $statusVal = $statusEnum?->value ?? (string) $hasil->status;
                    $statusLabel = $statusEnum?->label() ?? ucfirst($statusVal);
                    $badgeClass = match($statusVal) {
                        'diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                        default => 'bg-amber-50 text-amber-700 border-amber-200',
                    };
                @endphp
                <div class="civic-card p-6 sm:p-8 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-desa-100 pb-4">
                        <div>
                            <p class="font-mono text-xs text-desa-muted">#{{ $hasil->kode_tracking }}</p>
                            <h2 class="font-display text-lg font-extrabold text-desa-950 mt-0.5">
                                {{ $hasil->layanan?->nama_layanan ?? 'Permohonan Layanan' }}
                            </h2>
                        </div>
                        <span class="rounded-full border px-3.5 py-1 text-xs font-bold {{ $badgeClass }}">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="rounded-xl bg-desa-50 border border-desa-100 p-4">
                            <p class="text-desa-muted">Tanggal Pengajuan</p>
                            <p class="font-bold text-desa-950 mt-1 tabular-nums">{{ $hasil->created_at?->translatedFormat('d F Y, H:i') }} WITA</p>
                        </div>
                        <div class="rounded-xl bg-desa-50 border border-desa-100 p-4">
                            <p class="text-desa-muted">Pembaruan Terakhir</p>
                            <p class="font-bold text-desa-950 mt-1 tabular-nums">{{ $hasil->updated_at?->translatedFormat('d F Y, H:i') }} WITA</p>
                        </div>
                    </div>

                    @if($hasil->catatan_admin)
                        <div class="rounded-xl bg-desa-50 border border-desa-line p-4 text-xs text-desa-body">
                            <strong class="block text-desa-900 mb-1">Catatan Petugas Desa:</strong>
                            <p>{{ $hasil->catatan_admin }}</p>
                        </div>
                    @endif

                    <p class="text-[11px] text-desa-muted">
                        Untuk melindungi privasi warga, data pribadi pemohon dan berkas lampiran hanya dapat dilihat setelah masuk ke akun warga.
                    </p>
                </div>
            @else
                <div class="civic-card p-8 text-center">
                    <i class="fas fa-circle-exclamation text-2xl text-desa-400 mb-2" aria-hidden="true"></i>
                    <h2 class="font-display text-base font-bold text-desa-950">Kode Tracking Tidak Ditemukan</h2>
                    <p class="text-xs text-desa-muted mt-1">Pastikan kode tracking yang Anda masukkan sudah benar.</p>
                </div>
            @endif
        @else
            <div class="civic-card p-6 sm:p-8 text-center space-y-4">
                <p class="text-sm text-desa-body">
                    Anda juga dapat melihat seluruh riwayat pengajuan serta mengunduh surat yang telah selesai melalui akun warga.
                </p>
                <div class="flex flex-wrap justify-center gap-3">
                    @auth
                        <a href="{{ route('pengajuan.index') }}" class="civic-btn-primary">Lihat Riwayat Surat Saya</a>
                    @else
                        <a href="{{ route('login') }}" class="civic-btn-primary">Masuk dengan Akun Warga</a>
                    @endauth
                    <a href="{{ route('layanan.alur') }}" class="civic-btn-secondary">Lihat Alur Pengajuan</a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
