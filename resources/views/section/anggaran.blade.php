<section class="py-10 px-4 bg-gray-50">
    <div class="container mx-auto">
        {{-- Title Section --}}
        <div class="relative flex items-center justify-center mb-10">

            {{-- Judul Tengah --}}
            <div class="text-center">
                <h2 class="text-2xl md:text-3xl font-black uppercase tracking-wide text-slate-800 italic">
                    Transparansi <span class="text-blue-600">Anggaran</span>
                </h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mt-2 rounded-full"></div>
            </div>

            {{-- BUTTON KANAN --}}
            <a href="{{ route('apbdesa.pendapatan') }}"
                class="absolute right-0 top-1/2 -translate-y-1/2 
        hidden md:flex group text-xs font-bold text-blue-600 hover:text-blue-800 transition-all uppercase tracking-widest items-center bg-blue-50 px-4 py-2 rounded-lg border border-blue-100 shadow-sm">
                Lihat Anggaran
                <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- CARD 1: RINGKASAN PELAKSANAAN --}}
            <div class="bg-white rounded-xl shadow border overflow-hidden">
                <div
                    class="bg-gradient-to-r from-pink-600 to-blue-800 text-white text-center font-bold py-2 text-[10px] uppercase tracking-widest">
                    APBDes {{ $tahun }} Pelaksanaan
                </div>
                <div class="p-4 space-y-5">
                    {{-- Item Pendapatan Global --}}
                    @php
                    $persen_p = $total_pendapatan > 0 ? ($realisasi_pendapatan / $total_pendapatan) * 100 : 0;
                    $persen_b = $total_belanja > 0 ? ($realisasi_belanja / $total_belanja) * 100 : 0;
                    @endphp
                    <div>
                        <p class="text-sm font-black text-slate-700 mb-1 uppercase italic">Total Pendapatan</p>
                        <div class="flex justify-between text-[10px] font-bold text-slate-500">
                            <span>Rp. {{ number_format($realisasi_pendapatan, 0, ',', '.') }}</span>
                            <span>Rp. {{ number_format($total_pendapatan, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-gray-100 h-2 rounded-full mt-1.5 overflow-hidden">
                            <div class="bg-emerald-500 h-full progress-bar" style="width: {{ $persen_p }}%"></div>
                        </div>
                        <p class="text-[10px] font-black text-emerald-600 mt-1">{{ round($persen_p) }}% Terpenuhi</p>
                    </div>

                    <div>
                        <p class="text-sm font-black text-slate-700 mb-1 uppercase italic">Total Belanja</p>
                        <div class="flex justify-between text-[10px] font-bold text-slate-500">
                            <span>Rp. {{ number_format($realisasi_belanja, 0, ',', '.') }}</span>
                            <span>Rp. {{ number_format($total_belanja, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-gray-100 h-2 rounded-full mt-1.5 overflow-hidden">
                            <div class="bg-orange-500 h-full progress-bar" style="width: {{ $persen_b }}%"></div>
                        </div>
                        <p class="text-[10px] font-black text-orange-600 mt-1">{{ round($persen_b) }}% Terealisasi</p>
                    </div>
                </div>
            </div>

            {{-- CARD 2: DETAIL PENDAPATAN --}}
            <div class="bg-white rounded-xl shadow border overflow-hidden">
                <div
                    class="bg-gradient-to-r from-pink-600 to-blue-800 text-white text-center font-bold py-2 text-[10px] uppercase tracking-widest">
                    APBDes {{ $tahun }} Sumber Dana
                </div>
                <div class="p-4 space-y-4">
                    @foreach($list_pendapatan as $item)
                    @php $p = $item->anggaran > 0 ? ($item->realisasi / $item->anggaran) * 100 : 0; @endphp
                    <div>
                        <p class="text-[11px] font-bold text-slate-700 mb-1">{{ $item->kategori }}</p>
                        <div class="flex justify-between text-[9px] text-slate-500 font-medium">
                            <span>Rp. {{ number_format($item->realisasi, 0, ',', '.') }}</span>
                            <span>Rp. {{ number_format($item->anggaran, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-gray-100 h-1.5 rounded-full mt-1 overflow-hidden">
                            <div class="bg-pink-500 h-full progress-bar" style="width: {{ $p }}%"></div>
                        </div>
                        <p class="text-[9px] font-black text-slate-400 mt-0.5">{{ round($p) }}%</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- CARD 3: DETAIL BELANJA BIDANG --}}
            <div class="bg-white rounded-xl shadow border overflow-hidden">
                <div
                    class="bg-gradient-to-r from-pink-600 to-blue-800 text-white text-center font-bold py-2 text-[10px] uppercase tracking-widest">
                    APBDes {{ $tahun }} Belanja Bidang
                </div>
                <div class="p-4 space-y-4">
                    @foreach($list_belanja as $item)
                    @php $p = $item->anggaran > 0 ? ($item->realisasi / $item->anggaran) * 100 : 0; @endphp
                    <div>
                        <p class="text-[11px] font-bold text-slate-700 mb-1 leading-tight">{{ $item->kategori }}</p>
                        <div class="flex justify-between text-[9px] text-slate-500">
                            <span>Rp. {{ number_format($item->realisasi, 0, ',', '.') }}</span>
                            <span>Rp. {{ number_format($item->anggaran, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-gray-100 h-1.5 rounded-full mt-1 overflow-hidden">
                            <div class="bg-blue-600 h-full progress-bar" style="width: {{ $p }}%"></div>
                        </div>
                        <p class="text-[9px] font-black text-slate-400 mt-0.5">{{ round($p) }}%</p>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>