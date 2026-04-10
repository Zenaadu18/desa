@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-blue-900 pt-20 pb-32 px-6">
        <div class="max-w-4xl mx-auto text-center">
        
            <h1 class="text-4xl font-black text-white uppercase italic tracking-tighter">Karang Taruna</h1>
            <p class="text-blue-100 mt-4 text-sm leading-relaxed opacity-80">Wadah pengembangan generasi muda Desa Camplong II yang kreatif dan berjiwa sosial.</p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-6 -mt-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-blue-50">
                <h4 class="text-blue-600 font-black uppercase text-xs mb-4">Visi Pemuda</h4>
                <p class="text-sm text-gray-600 leading-relaxed italic">"Membangun pemuda Desa Camplong II yang tangguh, inovatif, dan menjadi pilar kesejahteraan sosial."</p>
            </div>
            <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-blue-50">
                <h4 class="text-blue-600 font-black uppercase text-xs mb-4">Bidang Fokus</h4>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 bg-slate-100 rounded-lg text-[10px] font-bold text-gray-500 uppercase">Olahraga</span>
                    <span class="px-3 py-1 bg-slate-100 rounded-lg text-[10px] font-bold text-gray-500 uppercase">Seni Budaya</span>
                    <span class="px-3 py-1 bg-slate-100 rounded-lg text-[10px] font-bold text-gray-500 uppercase">Kewirausahaan</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection