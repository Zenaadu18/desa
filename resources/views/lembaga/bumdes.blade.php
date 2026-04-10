@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-blue-900 pt-20 pb-32 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <div class="inline-block px-4 py-1 bg-amber-400 rounded-full text-[10px] font-black text-green-900 uppercase tracking-[0.3em] mb-4">Ekonomi Desa</div>
            <h1 class="text-4xl font-black text-white uppercase italic tracking-tighter">BUMDes</h1>
            <p class="text-green-100 mt-4 text-sm leading-relaxed opacity-80">Badan Usaha Milik Desa yang mengelola potensi ekonomi lokal untuk kemandirian finansial desa.</p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-6 -mt-16">
        <div class="bg-white p-10 rounded-[3rem] shadow-xl border border-green-50 text-center">
            <i class="fas fa-tools text-4xl text-green-700 mb-6"></i>
            <h2 class="text-2xl font-black text-blue-900 uppercase italic">Unit Usaha Sedang Dikembangkan</h2>
            <p class="text-gray-500 mt-4 max-w-lg mx-auto text-sm">Saat ini kami sedang mengoptimalkan unit usaha untuk mendukung ekonomi kreatif warga Desa Camplong II.</p>
        </div>
    </div>
</div>
@endsection