@php
    $persen_p = $total_pendapatan > 0 ? min(100, round(($realisasi_pendapatan / $total_pendapatan) * 100, 1)) : 0;
    $persen_b = $total_belanja > 0 ? min(100, round(($realisasi_belanja / $total_belanja) * 100, 1)) : 0;
@endphp

<section class="py-10 lg:py-12 bg-white border-y border-slate-200 cv-auto">
    <div class="civic-container">
        <x-section-header
            eyebrow="Akuntabilitas Publik"
            title="Transparansi APBDesa {{ $tahun }}"
            subtitle="Ringkasan realisasi pendapatan dan belanja Pemerintah Desa Camplong II tahun berjalan."
            :actionHref="route('apbdesa.infografis')"
            actionLabel="Detail APBDesa"
        />

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Ringkasan Pelaksanaan --}}
            <div class="civic-card p-6 space-y-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-bold text-slate-900">Ringkasan Pelaksanaan</h3>
                    <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700 tabular-nums">TA {{ $tahun }}</span>
                </div>

                <div>
                    <div class="flex items-baseline justify-between gap-2 mb-1">
                        <span class="text-xs font-semibold text-slate-600">Realisasi Pendapatan</span>
                        <span class="text-xs font-bold text-emerald-700 tabular-nums">{{ $persen_p }}%</span>
                    </div>
                    <p class="text-lg font-bold text-slate-900 tabular-nums">
                        Rp {{ number_format($realisasi_pendapatan, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-slate-500 tabular-nums mb-2">
                        dari target Rp {{ number_format($total_pendapatan, 0, ',', '.') }}
                    </p>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="bg-emerald-600 h-full rounded-full" style="width: {{ $persen_p }}%"></div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <div class="flex items-baseline justify-between gap-2 mb-1">
                        <span class="text-xs font-semibold text-slate-600">Realisasi Belanja</span>
                        <span class="text-xs font-bold text-amber-700 tabular-nums">{{ $persen_b }}%</span>
                    </div>
                    <p class="text-lg font-bold text-slate-900 tabular-nums">
                        Rp {{ number_format($realisasi_belanja, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-slate-500 tabular-nums mb-2">
                        dari pagu Rp {{ number_format($total_belanja, 0, ',', '.') }}
                    </p>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="bg-amber-600 h-full rounded-full" style="width: {{ $persen_b }}%"></div>
                    </div>
                </div>
            </div>

            {{-- Sumber Pendapatan --}}
            <div class="civic-card p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Sumber Pendapatan</h3>
                    <a href="{{ route('apbdesa.pendapatan') }}" class="text-xs font-semibold text-blue-700 hover:underline">Rincian</a>
                </div>
                <div class="space-y-4">
                    @forelse($list_pendapatan as $item)
                        @php $p = $item->anggaran > 0 ? min(100, round(($item->realisasi / $item->anggaran) * 100)) : 0; @endphp
                        <div>
                            <div class="flex justify-between gap-2 text-xs mb-1">
                                <span class="font-semibold text-slate-800 truncate">{{ $item->kategori }}</span>
                                <span class="font-bold text-slate-700 tabular-nums shrink-0">{{ $p }}%</span>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-500 tabular-nums mb-1.5">
                                <span>Rp {{ number_format($item->realisasi, 0, ',', '.') }}</span>
                                <span>Rp {{ number_format($item->anggaran, 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-blue-700 h-full rounded-full" style="width: {{ $p }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Data pendapatan tahun {{ $tahun }} belum tersedia.</p>
                    @endforelse
                </div>
            </div>

            {{-- Belanja Bidang --}}
            <div class="civic-card p-6">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Belanja Bidang</h3>
                    <a href="{{ route('apbdesa.belanja') }}" class="text-xs font-semibold text-blue-700 hover:underline">Rincian</a>
                </div>
                <div class="space-y-4">
                    @forelse($list_belanja as $item)
                        @php $p = $item->anggaran > 0 ? min(100, round(($item->realisasi / $item->anggaran) * 100)) : 0; @endphp
                        <div>
                            <div class="flex justify-between gap-2 text-xs mb-1">
                                <span class="font-semibold text-slate-800 truncate">{{ $item->kategori }}</span>
                                <span class="font-bold text-slate-700 tabular-nums shrink-0">{{ $p }}%</span>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-500 tabular-nums mb-1.5">
                                <span>Rp {{ number_format($item->realisasi, 0, ',', '.') }}</span>
                                <span>Rp {{ number_format($item->anggaran, 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-civic-navy h-full rounded-full" style="width: {{ $p }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Data belanja tahun {{ $tahun }} belum tersedia.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
