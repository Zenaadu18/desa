@extends('layouts.app')
@section('no-hero')
@endsection
@section('content')
@php 
    $totalPenduduk = \App\Models\Penduduks::count() ?: 3627; 
@endphp

<div class="bg-[#f8fafc] min-h-screen pb-24 font-['Plus_Jakarta_Sans',sans-serif]">
    {{-- Header Section --}}
   <div class="bg-gradient-to-br from-blue-900 via-blue-900 to-indigo-900 pt-20 pb-48 px-6 text-center relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:20px_20px]"></div>
        <div class="relative z-10">
            <h1 class="text-4xl md:text-5xl font-[900] text-white uppercase italic tracking-tighter">Sensus & Demografi</h1>
            <p class="text-blue-300 mt-4 text-[10px] font-black uppercase tracking-[0.4em]">Data Terpadu Desa Camplong II Tahun 2024</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 -mt-32 space-y-12 relative z-20">
        
        {{-- Quick Stats Row --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach(['Total Penduduk' => $totalPenduduk, 'Laki-laki' => 1806, 'Perempuan' => 1821, 'Etnis Timor' => 3444] as $label => $val)
            <div class="bg-white/90 backdrop-blur-md p-6 rounded-[2rem] shadow-xl border border-white flex flex-col items-center">
                <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">{{ $label }}</span>
                <h3 class="text-2xl font-[900] text-blue-900 italic">{{ number_format($val) }}</h3>
            </div>
            @endforeach
        </div>

        {{-- Main Content: Gender & Agama --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            {{-- Gender Card --}}
            <div class="bg-white rounded-[3rem] p-10 shadow-xl">
                <h4 class="text-blue-900 font-black uppercase text-xs mb-8 flex justify-between items-center">
                    <span>Distribusi Gender (Tabel 1.3)</span>
                    <i class="fas fa-venus-mars text-orange-500 text-lg"></i>
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                    <canvas id="chartGender"></canvas>
                    <div class="space-y-4">
                        @foreach($gender as $g)
                        @php $p = ($g->total / $totalPenduduk) * 100; @endphp
                        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                            <p class="text-[10px] font-bold text-slate-400 uppercase">{{ $g->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                            <h5 class="text-xl font-black text-blue-900">{{ number_format($g->total) }} <span class="text-xs text-orange-500 italic">{{ number_format($p, 1) }}%</span></h5>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="mt-8 p-6 bg-blue-50/50 rounded-2xl text-[11px] text-slate-600 leading-relaxed italic border border-blue-100">
                    Proporsi penduduk berdasarkan jenis kelamin di Desa Camplong II menunjukkan rasio yang sangat seimbang. Kondisi ini mendukung stabilitas sosial dan ketersediaan tenaga kerja yang produktif dari kedua gender.
                </div>
            </div>

            {{-- Agama Card --}}
            <div class="bg-white rounded-[3rem] p-10 shadow-xl">
                <h4 class="text-blue-900 font-black uppercase text-xs mb-8">Komposisi Agama (Tabel 1.4)</h4>
                <div class="overflow-hidden rounded-2xl border border-slate-50">
                    <table class="w-full text-left">
                        <thead class="bg-slate-900 text-white text-[9px] uppercase font-bold tracking-widest">
                            <tr><th class="px-6 py-4">Agama</th><th class="px-6 py-4">Jiwa</th><th class="px-6 py-4 text-right">%</th></tr>
                        </thead>
                        <tbody class="text-sm font-bold text-blue-900 divide-y divide-slate-50">
                            @foreach($agama as $a)
                            <tr>
                                <td class="px-6 py-4 uppercase text-[10px]">{{ $a->agama }}</td>
                                <td class="px-6 py-4 italic">{{ number_format($a->total) }}</td>
                                <td class="px-6 py-4 text-right text-orange-500 font-black">{{ number_format(($a->total/$totalPenduduk)*100, 2) }}%</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="mt-6 text-[11px] text-slate-500 text-center font-medium italic">
                    Mayoritas penduduk menganut agama <strong>Kristen/Protestan</strong> (94,70%), mencerminkan nilai-nilai religiusitas yang kuat di tengah masyarakat.
                </p>
            </div>
        </div>

        {{-- Etnis Section (Horizontal List) --}}
        <div class="bg-white rounded-[3.5rem] p-12 shadow-xl">
            <h4 class="text-blue-900 font-black uppercase text-xs mb-10 text-center tracking-[0.4em]">Latar Belakang Etnis (Tabel 1.6)</h4>
            <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
                @foreach($etnis as $e)
                <div class="relative p-6 rounded-[2.5rem] bg-slate-50 border border-slate-100 flex flex-col items-center hover:scale-105 transition-transform group">
                    <div class="absolute -top-3 -right-3 bg-orange-500 text-white text-[9px] px-2 py-1 rounded-lg font-black italic shadow-lg">
                        {{ number_format(($e->total/$totalPenduduk)*100, 1) }}%
                    </div>
                    <p class="text-[9px] font-black text-slate-400 uppercase mb-2">{{ $e->etnis }}</p>
                    <h3 class="text-2xl font-[900] text-blue-900 italic leading-none">{{ number_format($e->total) }}</h3>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('chartGender'), {
        type: 'doughnut',
        data: {
            labels: ['L', 'P'],
            datasets: [{
                data: [1806, 1821],
                backgroundColor: ['#1e3a8a', '#f97316'],
                borderWidth: 5,
                borderColor: '#ffffff'
            }]
        },
        options: { cutout: '80%', plugins: { legend: { display: false } } }
    });
</script>
@endsection