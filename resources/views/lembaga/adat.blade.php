@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-20">
    <div class="bg-blue-900 pt-20 pb-32 px-6">
        <div class="max-w-4xl mx-auto text-center">
            <div class="inline-block px-4 py-1 bg-orange-500 rounded-full text-[10px] font-black text-white uppercase tracking-[0.3em] mb-4">Kearifan Lokal</div>
            <h1 class="text-4xl font-black text-white uppercase italic tracking-tighter">Lembaga Adat</h1>
            <p class="text-amber-100 mt-4 text-sm leading-relaxed opacity-80">Pelestari tradisi "Sanaplo" dan penjaga nilai-nilai luhur masyarakat Meto di Camplong II.</p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 -mt-16">
        <div class="bg-white p-8 rounded-[3rem] shadow-xl border border-amber-100 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-8 opacity-5">
                <i class="fas fa-monument text-9xl"></i>
            </div>
            <h4 class="text-amber-800 font-black uppercase text-xs mb-6 tracking-widest">Peran Tokoh Adat</h4>
            <div class="prose prose-sm text-gray-600 leading-relaxed text-justify">
                <p>Lembaga Adat memiliki peran sentral dalam menyelesaikan sengketa sosial melalui pendekatan kekeluargaan, mengatur jalannya upacara adat, serta memastikan identitas "Sanaplo" tetap hidup di tengah generasi muda.</p>
            </div>
        </div>
    </div>
</div>
@endsection