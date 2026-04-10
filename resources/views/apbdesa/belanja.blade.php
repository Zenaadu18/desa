@extends('apbdesa.layout')

@section('sub-content')
<div class="bg-white rounded-[3rem] p-8 shadow-xl shadow-blue-900/5 border border-slate-100 max-w-4xl mx-auto">
    <h3 class="text-xl font-black text-slate-800 mb-8 uppercase italic flex items-center gap-3">
        <span class="w-2 h-8 bg-orange-500 rounded-full"></span>
        Rincian Belanja Per Bidang
    </h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($belanja as $b)
        <div class="p-6 border-2 border-slate-50 rounded-[2.5rem] hover:border-orange-200 transition-all">
            <h4 class="font-bold text-slate-600 text-[11px] uppercase mb-2">{{ $b->kategori }}</h4>
            <p class="text-xl font-black text-slate-900">Rp {{ number_format($b->anggaran, 0, ',', '.') }}</p>
            <div class="mt-4 flex items-center gap-2">
                <span class="text-[10px] font-black px-3 py-1 bg-orange-100 text-orange-600 rounded-full uppercase tracking-tighter italic">Alokasi Dana</span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection