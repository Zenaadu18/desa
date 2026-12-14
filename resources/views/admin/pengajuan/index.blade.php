@extends('layouts.admin')

@section('title', 'Daftar Pengajuan Warga')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Permohonan Layanan Masuk</h2>
            <p class="text-sm text-slate-600 mt-0.5">Verifikasi berkas dan perbarui status pengajuan surat warga Desa Camplong II.</p>
        </div>
        <div class="civic-card px-4 py-2.5 shrink-0">
            <span class="text-xs text-slate-500">Total Pengajuan:</span>
            <span class="ml-1.5 text-base font-bold text-blue-700 tabular-nums">{{ $pengajuanMasuk->total() }}</span>
        </div>
    </div>

    <div class="civic-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                        <th class="px-5 py-3.5">Pemohon</th>
                        <th class="px-5 py-3.5">Jenis Layanan</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($pengajuanMasuk as $item)
                        @php
                            $statusEnum = $item->status instanceof \App\Enums\StatusPengajuan
                                ? $item->status
                                : \App\Enums\StatusPengajuan::tryFrom((string) $item->status);
                            $statusVal = $statusEnum?->value ?? (string) $item->status;
                            $statusLabel = $statusEnum?->label() ?? ucfirst($statusVal);
                            $badgeClass = match($statusVal) {
                                'diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                                default => 'bg-amber-50 text-amber-700 border-amber-200',
                            };
                            $userName = $item->user?->name ?? 'Akun Terhapus';
                            $userNik = $item->user?->nik ?? '-';
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($userName, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900 truncate">{{ $userName }}</p>
                                        <p class="text-xs text-slate-500 font-mono tabular-nums">NIK: {{ $userNik }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-md bg-slate-100 border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-800">
                                    {{ $item->layanan?->nama_layanan ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-600 tabular-nums">
                                {{ $item->created_at->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-xs font-semibold {{ $badgeClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.pengajuan.show', $item->id) }}" class="civic-btn-primary text-xs py-2 px-3.5">
                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                    <span>Periksa</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-16 text-center">
                                <i class="fas fa-folder-open text-3xl text-slate-300 mb-3 block" aria-hidden="true"></i>
                                <p class="text-sm font-medium text-slate-600">Belum ada permohonan surat masuk.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengajuanMasuk->hasPages())
            <div class="px-5 py-4 bg-slate-50 border-t border-slate-200">
                {{ $pengajuanMasuk->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
