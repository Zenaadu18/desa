@extends('apbdesa.layout')

@section('sub-content')
<div class="max-w-5xl mx-auto space-y-8">
    {{-- Card Grafik Realisasi --}}
    <div class="bg-white rounded-[3rem] p-8 md:p-12 shadow-xl border border-slate-100 text-center">
        <h3 class="text-2xl font-black text-slate-800 mb-2 uppercase italic">Realisasi Anggaran Keseluruhan</h3>
        <p class="text-slate-500 text-sm mb-10">Persentase penyerapan anggaran tahun {{ $tahun }}</p>
        
        {{-- Progress Lingkaran / Besar --}}
        <div class="relative w-48 h-48 mx-auto mb-10">
            <svg class="w-full h-full" viewBox="0 0 36 36">
                <path class="text-slate-100" stroke-dasharray="100, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3"/>
                <path class="text-blue-600" stroke-dasharray="{{ $persen_total }}, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center">
                <span class="text-4xl font-black text-slate-800 tracking-tighter">{{ $persen_total }}%</span>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest italic">Terpakai</span>
            </div>
        </div>

        {{-- Bar Detail --}}
        <div class="space-y-6 text-left max-w-2xl mx-auto">
            @foreach($belanja as $b)
                @php $p = $b->anggaran > 0 ? round(($b->realisasi / $b->anggaran) * 100) : 0; @endphp
                <div>
                    <div class="flex justify-between text-[11px] font-black uppercase text-slate-500 mb-2">
                        <span>{{ $b->kategori }}</span>
                        <span class="text-blue-600">{{ $p }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 h-4 rounded-full overflow-hidden p-1">
                        <div class="bg-blue-600 h-full rounded-full transition-all duration-1000" style="width: {{ $p }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection