@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4">
    <div class="max-w-7xl mx-auto">
        
        {{-- HEADER SECTION --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div>
                <div class="inline-block bg-blue-900 text-white px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-[0.3em] mb-4 shadow-xl shadow-blue-900/20">
                    Data Realisasi Fiskal
                </div>
                <h1 class="text-5xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                    Info <span class="text-blue-700">PAD</span> NTT
                </h1>
                <p class="text-slate-400 mt-4 font-bold uppercase text-xs tracking-[0.2em]">Monitoring Transparansi Pendapatan Asli Daerah</p>
            </div>

            {{-- FILTER CARD (Compact & Modern) --}}
            <div class="bg-white p-3 rounded-[2rem] shadow-2xl shadow-slate-200/50 border border-white flex items-center gap-3">
                <form action="#" method="GET" class="flex items-center gap-3">
                    <div class="relative">
                        <i class="fas fa-calendar-alt absolute left-5 top-1/2 -translate-y-1/2 text-blue-600 text-xs"></i>
                        <select class="appearance-none bg-slate-50 border-none rounded-2xl pl-12 pr-10 py-3 text-xs font-black text-slate-700 focus:ring-2 focus:ring-blue-600 transition-all cursor-pointer uppercase tracking-widest">
                            <option value="2025">Tahun 2026</option>
                            <option value="2025">Tahun 2025</option>
                            <option value="2024">Tahun 2024</option>
                        </select>
                    </div>
                    <button type="submit" class="bg-blue-900 hover:bg-orange-500 text-white w-12 h-12 rounded-2xl flex items-center justify-center transition-all shadow-lg shadow-blue-900/20 active:scale-90">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </form>
            </div>
        </div>

        @php
            $totalTarget = array_sum(array_column($data_pad, 'target'));
            $totalReal = array_sum(array_column($data_pad, 'realisasi'));
            $totalPersen = ($totalReal / $totalTarget) * 100;
        @endphp

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-white relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-slate-50 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 relative z-10">Total Target PAD</p>
                <h3 class="text-2xl font-black text-slate-900 relative z-10">Rp {{ number_format($totalTarget, 0, ',', '.') }}</h3>
            </div>
            <div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-white relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 relative z-10 text-blue-600">Total Realisasi</p>
                <h3 class="text-2xl font-black text-slate-900 relative z-10">Rp {{ number_format($totalReal, 0, ',', '.') }}</h3>
            </div>
            <div class="bg-blue-900 p-8 rounded-[2.5rem] shadow-xl relative overflow-hidden group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-white/10 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <p class="text-[10px] font-black text-blue-200 uppercase tracking-widest mb-2 relative z-10">Persentase Capaian</p>
                <h3 class="text-4xl font-black text-white relative z-10 tracking-tighter">{{ number_format($totalPersen, 1) }}%</h3>
            </div>
        </div>

        {{-- TABLE DATA --}}
        <div class="bg-white rounded-[3rem] shadow-2xl shadow-slate-200/60 border border-white overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900">
                            <th class="px-10 py-8 text-[10px] font-black text-blue-200 uppercase tracking-[0.2em]">Jenis Penerimaan Pajak / Retribusi</th>
                            <th class="px-10 py-8 text-[10px] font-black text-blue-200 uppercase tracking-[0.2em] text-right">Target Anggaran</th>
                            <th class="px-10 py-8 text-[10px] font-black text-blue-200 uppercase tracking-[0.2em] text-right">Realisasi Saat Ini</th>
                            <th class="px-10 py-8 text-[10px] font-black text-blue-200 uppercase tracking-[0.2em] text-center">Progress Capaian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($data_pad as $item)
                        @php
                            $persen = ($item['realisasi'] / $item['target']) * 100;
                            $barColor = $persen >= 90 ? 'bg-emerald-500' : ($persen >= 50 ? 'bg-orange-500' : 'bg-rose-500');
                            $textColor = $persen >= 90 ? 'text-emerald-600' : ($persen >= 50 ? 'text-orange-600' : 'text-rose-600');
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition-all group">
                            <td class="px-10 py-8">
                                <div class="flex items-center gap-4">
                                    <div class="w-2 h-10 {{ $barColor }} rounded-full opacity-20 group-hover:opacity-100 transition-all"></div>
                                    <span class="text-slate-900 font-black text-sm uppercase tracking-tight">{{ $item['jenis'] }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-8 text-right font-bold text-slate-500 text-sm">
                                Rp {{ number_format($item['target'], 0, ',', '.') }}
                            </td>
                            <td class="px-10 py-8 text-right font-black text-slate-900 text-sm">
                                Rp {{ number_format($item['realisasi'], 0, ',', '.') }}
                            </td>
                            <td class="px-10 py-8">
                                <div class="flex flex-col items-center gap-3">
                                    <span class="font-black {{ $textColor }} text-base">{{ number_format($persen, 1) }}%</span>
                                    <div class="w-32 bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="{{ $barColor }} h-full transition-all duration-1000" style="width: {{ $persen }}%"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{-- FOOTER TABLE INFO --}}
            <div class="bg-slate-50 px-10 py-6 border-t border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center italic">
                    * Data diperbarui secara berkala sesuai dengan sinkronisasi sistem perbendaharaan daerah NTT.
                </p>
            </div>
        </div>

    </div>
</div>
@endsection