@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-blue-900 pt-20 pb-32 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <div class="inline-block px-4 py-1 bg-white/20 rounded-full text-[10px] font-black text-white uppercase tracking-[0.3em] mb-4">Kesejahteraan Keluarga</div>
            <h1 class="text-4xl font-black text-white uppercase italic tracking-tighter">TP - PKK</h1>
            <p class="text-pink-100 mt-4 text-sm leading-relaxed opacity-80">Mewujudkan keluarga yang beriman, bertaqwa, berakhlak mulia, sehat, sejahtera, dan mandiri.</p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-6 -mt-16">
        <div class="bg-white p-8 rounded-[3rem] shadow-xl border border-pink-50">
            <h4 class="text-blue-600 font-black uppercase text-xs mb-8 tracking-widest text-center">10 Program Pokok PKK</h4>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                @foreach(['Penghayatan Pancasila', 'Gotong Royong', 'Pangan', 'Sandang', 'Perumahan', 'Pendidikan', 'Kesehatan', 'Koperasi', 'Lingkungan', 'Perencanaan Sehat'] as $prog)
                <div class="p-4 bg-pink-50 rounded-2xl text-center">
                    <p class="text-[10px] font-bold text-blue-700 leading-tight uppercase">{{ $prog }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection