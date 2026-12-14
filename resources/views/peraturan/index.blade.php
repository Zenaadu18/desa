@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <x-page-header
        eyebrow="JDIH Desa Camplong II"
        title="Daftar Peraturan Desa"
        subtitle="Basis regulasi dan produk hukum resmi Pemerintah Desa Camplong II."
        :breadcrumbs="[['label' => 'Produk Hukum']]"
    />

    <div class="civic-container -mt-10 relative z-20 space-y-6">
        <div class="civic-card p-4 sm:p-5">
            <form action="{{ route('peraturan.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <label for="search-peraturan" class="sr-only">Cari nomor atau judul peraturan</label>
                <input id="search-peraturan" type="search" name="search" value="{{ request('search') }}"
                    placeholder="Cari nomor atau judul peraturan..."
                    class="civic-input flex-1">
                <div class="flex gap-2">
                    <button type="submit" class="civic-btn-primary shrink-0">
                        <i class="fas fa-search text-xs" aria-hidden="true"></i>
                        <span>Cari</span>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('peraturan.index') }}" class="civic-btn-secondary shrink-0">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="civic-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-600">
                            <th class="px-6 py-4">Nomor &amp; Judul Regulasi</th>
                            <th class="px-6 py-4">Jenis</th>
                            <th class="px-6 py-4 text-center">Tahun</th>
                            <th class="px-6 py-4 text-right">Dokumen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($peraturan as $p)
                            @php
                                $judul = $p->judul ?? $p['tentang'] ?? '-';
                                $jenis = $p->jenis ?? $p['kategori'] ?? 'Peraturan';
                                $fileUrl = !empty($p->file_path) ? asset('storage/' . $p->file_path) : null;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="text-xs font-semibold text-blue-700 tabular-nums mb-0.5">
                                        {{ $p->nomor ?? '-' }}
                                    </p>
                                    <p class="font-semibold text-slate-900 max-w-xl leading-snug">
                                        {{ $judul }}
                                    </p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-50 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                        {{ $jenis }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center font-semibold text-slate-800 tabular-nums">
                                    {{ $p->tahun ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @if($fileUrl)
                                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer"
                                            aria-label="Unduh {{ $judul }}"
                                            class="civic-btn-secondary text-xs py-1.5 px-3">
                                            <i class="fas fa-download text-xs" aria-hidden="true"></i>
                                            <span>Unduh</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">Tidak ada file</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center text-sm text-slate-500">
                                    Belum ada data peraturan desa yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($peraturan, 'hasPages') && $peraturan->hasPages())
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
                    {{ $peraturan->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
