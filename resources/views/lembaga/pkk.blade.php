@extends('lembaga.layout')

@section('lembaga_title', 'Tim Penggerak PKK')
@section('lembaga_subtitle', 'Mewujudkan keluarga yang beriman, bertaqwa, berakhlak mulia, sehat, sejahtera, dan mandiri.')
@section('lembaga_breadcrumb', 'TP PKK')

@section('lembaga_content')
<div class="space-y-6">
    <div data-reveal="up">
        <p class="civic-eyebrow mb-1">Kesejahteraan Keluarga</p>
        <h2 class="civic-heading">10 Program Pokok PKK</h2>
    </div>

    @php
        $programs = [
            ['01', 'Penghayatan & Pengamalan Pancasila'],
            ['02', 'Gotong Royong'],
            ['03', 'Pangan'],
            ['04', 'Sandang'],
            ['05', 'Perumahan & Tata Laksana'],
            ['06', 'Pendidikan & Keterampilan'],
            ['07', 'Kesehatan'],
            ['08', 'Pengembangan Koperasi'],
            ['09', 'Kelestarian Lingkungan'],
            ['10', 'Perencanaan Sehat'],
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3.5" data-reveal="up" style="--reveal-delay: 60ms">
        @foreach($programs as $prog)
            <div class="rounded-xl border border-desa-line bg-desa-50 p-4 flex flex-col gap-2 hover:border-desa-700 hover:bg-white transition-colors">
                <span class="font-mono text-xs font-bold text-desa-700 tabular-nums">{{ $prog[0] }}</span>
                <p class="text-xs font-bold text-desa-950 leading-snug">{{ $prog[1] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
