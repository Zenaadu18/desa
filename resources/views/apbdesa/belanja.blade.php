@extends('apbdesa.layout')

@section('sub-content')
<div class="civic-card p-6 sm:p-8 max-w-4xl mx-auto" data-reveal="up">
    <h2 class="font-display text-lg sm:text-xl font-extrabold text-desa-950 mb-6 flex items-center gap-3">
        <span class="w-1.5 h-6 bg-desa-warm rounded-full" aria-hidden="true"></span>
        <span>Rincian Belanja Per Bidang</span>
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($belanja as $b)
            <div class="p-5 bg-desa-50 border border-desa-100 rounded-2xl hover:border-desa-700/40 transition-colors">
                <h3 class="font-bold text-desa-muted text-xs uppercase tracking-wide mb-2">{{ $b->kategori }}</h3>
                <p class="font-display text-xl font-extrabold text-desa-950 tabular-nums">
                    Rp {{ number_format($b->anggaran, 0, ',', '.') }}
                </p>
                <div class="mt-3">
                    <span class="text-[11px] font-bold px-2.5 py-1 bg-white border border-desa-line text-desa-800 rounded-full">
                        Alokasi Dana
                    </span>
                </div>
            </div>
        @empty
            <p class="text-sm text-desa-muted col-span-full">Data belanja belum tersedia.</p>
        @endforelse
    </div>
</div>
@endsection
