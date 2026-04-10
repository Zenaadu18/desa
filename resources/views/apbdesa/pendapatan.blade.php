@extends('apbdesa.layout')

@section('sub-content')
<div class="bg-white rounded-[3rem] p-8 shadow-xl shadow-blue-900/5 border border-slate-100 max-w-4xl mx-auto">
    <h3 class="text-xl font-black text-slate-800 mb-8 uppercase italic flex items-center gap-3">
        <span class="w-2 h-8 bg-emerald-500 rounded-full"></span>
        Rincian Pendapatan Desa
    </h3>
    <div class="space-y-6">
        @foreach($pendapatan as $p)
        <div class="flex items-center justify-between p-6 bg-slate-50 rounded-[2rem] border border-slate-100">
            <div>
                <h4 class="font-bold text-slate-700 uppercase text-xs tracking-wider">{{ $p->kategori }}</h4>
                <p class="text-2xl font-black text-slate-900 mt-1">Rp {{ number_format($p->anggaran, 0, ',', '.') }}</p>
            </div>
            <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-plus-circle"></i>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection