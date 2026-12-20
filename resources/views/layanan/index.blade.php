@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="Akun Warga"
        title="Riwayat Pengajuan Surat"
        subtitle="Pantau progres verifikasi dan riwayat permohonan layanan mandiri Anda."
        :breadcrumbs="[['label' => 'Layanan Saya']]"
    />

    <div class="civic-container -mt-12 relative z-20 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="civic-card p-5 flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-slate-100 text-civic-navy flex items-center justify-center shrink-0">
                    <i class="fas fa-user" aria-hidden="true"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-xs text-slate-500">Pemohon</p>
                    <p class="text-sm font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                </div>
            </div>

            <div class="civic-card p-5 flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                    <i class="fas fa-file-alt" aria-hidden="true"></i>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Total Pengajuan</p>
                    <p class="text-sm font-bold text-slate-900 tabular-nums">{{ $riwayat->total() }} Surat</p>
                </div>
            </div>

            <div class="civic-card p-5 flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-slate-500">Butuh surat baru?</p>
                    <p class="text-sm font-bold text-slate-900">Layanan Mandiri</p>
                </div>
                <a href="{{ route('layanan.daftar') }}" class="civic-btn-accent text-xs py-2.5 px-4 shrink-0">
                    <i class="fas fa-plus" aria-hidden="true"></i>
                    <span>Ajukan</span>
                </a>
            </div>
        </div>

        <div class="civic-card overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Daftar Permohonan Anda</h2>
                <span class="text-xs text-slate-500 tabular-nums">{{ $riwayat->total() }} entri</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                            <th class="px-6 py-3.5">Tanggal</th>
                            <th class="px-6 py-3.5">Kode Tracking</th>
                            <th class="px-6 py-3.5">Jenis Layanan</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($riwayat as $item)
                            @php
                                $statusEnum = $item->status instanceof \App\Enums\StatusPengajuan
                                    ? $item->status
                                    : \App\Enums\StatusPengajuan::tryFrom((string) $item->status);
                                $statusValue = $statusEnum?->value ?? (string) $item->status;
                                $statusLabel = $statusEnum?->label() ?? ucfirst($statusValue);
                                $badgeClass = match($statusValue) {
                                    'diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-amber-50 text-amber-700 border-amber-200',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900 tabular-nums">{{ $item->created_at->format('d/m/Y') }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->created_at->diffForHumans() }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-mono text-xs font-semibold text-slate-700 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-md">
                                        #{{ $item->kode_tracking ?? $item->id }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-900">
                                    {{ $item->layanan?->nama_layanan ?? 'Layanan Desa' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-xs font-semibold {{ $badgeClass }}">
                                        {{ $statusValue === 'selesai' ? 'Selesai — siap diambil' : $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('pengajuan.show', $item->id) }}"
                                        class="civic-btn-secondary text-xs py-1.5 px-3">
                                        <span>Lihat</span>
                                        <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <i class="fas fa-folder-open text-3xl text-slate-300 mb-3 block" aria-hidden="true"></i>
                                    <p class="text-sm font-semibold text-slate-700">Belum ada riwayat pengajuan</p>
                                    <p class="text-xs text-slate-500 mt-1 mb-4">Ajukan surat pertama Anda melalui daftar layanan desa.</p>
                                    <a href="{{ route('layanan.daftar') }}" class="civic-btn-primary text-xs py-2.5 px-4">
                                        Pilih Layanan
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($riwayat->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $riwayat->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
