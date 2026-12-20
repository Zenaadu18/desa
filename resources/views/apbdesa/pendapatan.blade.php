@extends('apbdesa.layout')

@section('sub-content')
<div class="civic-card p-6 sm:p-8 max-w-4xl mx-auto" data-reveal="up">
    <h2 class="font-display text-lg sm:text-xl font-extrabold text-desa-950 mb-6 flex items-center gap-3">
        <span class="w-1.5 h-6 bg-desa-sage rounded-full" aria-hidden="true"></span>
        <span>Rincian Pendapatan Desa</span>
    </h2>
    <div class="space-y-4">
        @forelse($pendapatan as $p)
            <div class="flex items-center justify-between gap-4 p-5 bg-desa-50 rounded-2xl border border-desa-100">
                <div>
                    <h3 class="text-xs font-bold text-desa-muted uppercase tracking-wider">{{ $p->kategori }}</h3>
                    <p class="font-display text-xl sm:text-2xl font-extrabold text-desa-950 mt-1 tabular-nums">
                        Rp {{ number_format($p->anggaran, 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-11 h-11 bg-desa-100 text-desa-sage rounded-xl flex items-center justify-center shrink-0">
                    <i class="fas fa-plus-circle" aria-hidden="true"></i>
                </div>
            </div>
        @empty
            <p class="text-sm text-desa-muted">Data pendapatan belum tersedia.</p>
        @endforelse
    </div>
</div>
@endsection
