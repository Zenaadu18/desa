@php
    $persen_p = $total_pendapatan > 0 ? min(100, round(($realisasi_pendapatan / $total_pendapatan) * 100, 1)) : 0;
    $persen_b = $total_belanja > 0 ? min(100, round(($realisasi_belanja / $total_belanja) * 100, 1)) : 0;
@endphp

<article data-reveal="up" style="--reveal-delay: 40ms" class="civic-card p-6 flex flex-col" x-data="{ tab: 'pendapatan' }">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-desa-100 pb-4 mb-5">
        <h3 class="font-display text-base font-bold text-desa-950">APBDesa Tahun Anggaran {{ $tahun }}</h3>

        <div class="inline-flex rounded-full bg-desa-50 border border-desa-line p-1 gap-1" role="tablist" aria-label="Rincian APBDesa">
            <button type="button" role="tab" :aria-selected="(tab === 'pendapatan').toString()" @click="tab = 'pendapatan'"
                class="rounded-full px-3.5 py-1.5 font-display text-[11px] font-bold transition-colors"
                :class="tab === 'pendapatan' ? 'bg-desa-700 text-white' : 'text-desa-body hover:text-desa-900'">
                Pendapatan ({{ $list_pendapatan->count() }})
            </button>
            <button type="button" role="tab" :aria-selected="(tab === 'belanja').toString()" @click="tab = 'belanja'"
                class="rounded-full px-3.5 py-1.5 font-display text-[11px] font-bold transition-colors"
                :class="tab === 'belanja' ? 'bg-desa-700 text-white' : 'text-desa-body hover:text-desa-900'">
                Belanja ({{ $list_belanja->count() }})
            </button>
        </div>
    </div>

    {{-- Summary KPIs --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mb-5">
        <div class="rounded-xl bg-desa-50 border border-desa-100 p-4">
            <div class="flex items-center justify-between text-xs font-semibold text-desa-muted">
                <span>Realisasi Pendapatan</span>
                <span class="font-extrabold text-desa-800 tabular-nums">{{ str_replace('.', ',', $persen_p) }}%</span>
            </div>
            <p class="mt-1 font-display text-lg font-extrabold text-desa-950 tabular-nums">
                Rp {{ number_format($realisasi_pendapatan, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-desa-muted tabular-nums">Target Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</p>
            <div class="mt-2.5 h-2 rounded-full bg-desa-100 overflow-hidden">
                <div class="desa-meter-fill h-full rounded-full bg-desa-sage" style="width: {{ $persen_p }}%"></div>
            </div>
        </div>

        <div class="rounded-xl bg-desa-50 border border-desa-100 p-4">
            <div class="flex items-center justify-between text-xs font-semibold text-desa-muted">
                <span>Realisasi Belanja</span>
                <span class="font-extrabold text-desa-800 tabular-nums">{{ str_replace('.', ',', $persen_b) }}%</span>
            </div>
            <p class="mt-1 font-display text-lg font-extrabold text-desa-950 tabular-nums">
                Rp {{ number_format($realisasi_belanja, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-desa-muted tabular-nums">Pagu Rp {{ number_format($total_belanja, 0, ',', '.') }}</p>
            <div class="mt-2.5 h-2 rounded-full bg-desa-100 overflow-hidden">
                <div class="desa-meter-fill h-full rounded-full bg-desa-warm" style="width: {{ $persen_b }}%"></div>
            </div>
        </div>
    </div>

    {{-- Pendapatan List --}}
    <div x-show="tab === 'pendapatan'" class="space-y-3.5 flex-1">
        @forelse($list_pendapatan as $item)
            @php $p = $item->anggaran > 0 ? min(100, round(($item->realisasi / $item->anggaran) * 100, 1)) : 0; @endphp
            <div>
                <div class="flex justify-between gap-2 text-xs font-semibold text-desa-ink">
                    <span class="truncate">{{ $item->kategori }}</span>
                    <span class="tabular-nums shrink-0">{{ str_replace('.', ',', $p) }}%</span>
                </div>
                <div class="flex justify-between text-[11px] text-desa-muted tabular-nums mt-0.5 mb-1.5">
                    <span>Realisasi Rp {{ number_format($item->realisasi, 0, ',', '.') }}</span>
                    <span>Target Rp {{ number_format($item->anggaran, 0, ',', '.') }}</span>
                </div>
                <div class="h-2 bg-desa-100 rounded-full overflow-hidden">
                    <div class="desa-meter-fill h-full bg-desa-700 rounded-full" style="width: {{ $p }}%"></div>
                </div>
            </div>
        @empty
            <p class="text-xs text-desa-muted">Data pendapatan tahun {{ $tahun }} belum tersedia.</p>
        @endforelse
    </div>

    {{-- Belanja List --}}
    <div x-show="tab === 'belanja'" x-cloak class="space-y-3.5 flex-1">
        @forelse($list_belanja as $item)
            @php $p = $item->anggaran > 0 ? min(100, round(($item->realisasi / $item->anggaran) * 100, 1)) : 0; @endphp
            <div>
                <div class="flex justify-between gap-2 text-xs font-semibold text-desa-ink">
                    <span class="truncate">{{ $item->kategori }}</span>
                    <span class="tabular-nums shrink-0">{{ str_replace('.', ',', $p) }}%</span>
                </div>
                <div class="flex justify-between text-[11px] text-desa-muted tabular-nums mt-0.5 mb-1.5">
                    <span>Realisasi Rp {{ number_format($item->realisasi, 0, ',', '.') }}</span>
                    <span>Pagu Rp {{ number_format($item->anggaran, 0, ',', '.') }}</span>
                </div>
                <div class="h-2 bg-desa-100 rounded-full overflow-hidden">
                    <div class="desa-meter-fill h-full bg-desa-warm rounded-full" style="width: {{ $p }}%"></div>
                </div>
            </div>
        @empty
            <p class="text-xs text-desa-muted">Data belanja tahun {{ $tahun }} belum tersedia.</p>
        @endforelse
    </div>

    <div class="mt-5 pt-3.5 border-t border-desa-100 flex justify-end">
        <a href="{{ route('apbdesa.infografis') }}" class="text-xs font-semibold text-desa-700 hover:underline">
            Lihat Infografis Lengkap &rarr;
        </a>
    </div>
</article>
