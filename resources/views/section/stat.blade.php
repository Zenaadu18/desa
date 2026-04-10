<style>
    /* CSS Utility untuk animasi dashoffset SVG */
    .stroke-dash-100 {
        stroke-dasharray: 283;
        /* Keliling lingkaran (2 * PI * r) */
        stroke-dashoffset: 283;
        /* Mulai dari kosong */
        transition: stroke-dashoffset 1.5s ease-out;
        /* Animasi mulus saat muncul */
    }

    /* Efek hover: Tampilkan progress saat card di-hover */
    .group:hover .stroke-dash-active {
        stroke-dashoffset: var(--dashoffset) !important;
    }

    /* Penyesuaian tipografi agar lebih modern */
    .font-tracking-tight {
        letter-spacing: -0.05em;
    }
</style>

{{-- SECTION STATISTIK - Modern Soft UI Style --}}
<section id="statistik" class="py-16 relative overflow-hidden " x-data="{ 
        stats: [
            { label: 'Wilayah', val: 100, color: 'text-purple-500', icon: 'fa-map-marked-alt' },
            { label: 'Pendidikan', val: {{ $statsData['persen_pendidikan'] ?? 0 }}, color: 'text-emerald-500', icon: 'fa-graduation-cap' },
            { label: 'Pekerjaan', val: {{ $statsData['persen_pekerjaan'] ?? 0 }}, color: 'text-orange-400', icon: 'fa-tools' },
            { label: 'Usia Produktif', val: 80, color: 'text-blue-500', icon: 'fa-users' }
        ]
    }">

    <div class="container mx-auto px-4 md:px-12 relative z-10">
        {{-- Header Section --}}
        <div class="relative mb-12">
            <div class="text-center"> {{-- Mengubah text-center secara keseluruhan --}}
                <span class="text-blue-600 font-black text-[10px] uppercase tracking-[0.4em] mb-2 block">
                    Data Realtime
                </span>

                <h2 class="text-3xl md:text-4xl font-black text-slate-800 tracking-tight uppercase italic">
                    Statistik <span class="text-blue-600">Desa</span>
                </h2>

                {{-- Mengubah margin agar bar biru di tengah (mx-auto) --}}
                <div class="w-24 h-1.5 bg-blue-600 mt-4 rounded-full mx-auto"></div>
            </div>

            {{-- Button Lihat Semua Detail --}}
            <a href="{{ route('statistik.kependudukan') }}"
                class="absolute right-0 top-1/2 -translate-y-1/2 hidden md:flex group text-xs font-bold text-blue-600 hover:text-white transition-all uppercase tracking-widest items-center bg-blue-50 hover:bg-blue-600 px-6 py-3 rounded-2xl border border-blue-100 shadow-sm">
                Detail Statistik
                <i class="fas fa-chart-line ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        {{-- Card Container Utama --}}
        <div
            class="bg-white rounded-[3rem] shadow-2xl shadow-blue-900/5 border border-slate-100 p-8 md:p-14 hover:border-blue-100 transition-all duration-500 group/main">
            <div class="flex flex-col xl:flex-row items-center gap-12">

                {{-- Info Gender (Data Real) --}}
                <div
                    class="flex-shrink-0 flex gap-10 border-b xl:border-b-0 xl:border-r border-slate-100 pb-10 xl:pb-0 xl:pr-14 w-full xl:w-auto justify-center">
                    <div class="text-center group cursor-pointer">
                        <div
                            class="w-24 h-24 bg-blue-50 rounded-3xl flex items-center justify-center text-blue-600 text-4xl mb-5 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-500 shadow-inner border border-blue-100/50">
                            <i class="fas fa-male"></i>
                        </div>
                        <div class="text-3xl font-black text-slate-900 tracking-tighter">{{
                            number_format($statsData['laki_laki'] ?? 0, 0, ',', '.') }}</div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mt-1">Laki-laki</p>
                    </div>

                    <div class="text-center group cursor-pointer">
                        <div
                            class="w-24 h-24 bg-pink-50 rounded-3xl flex items-center justify-center text-pink-500 text-4xl mb-5 group-hover:scale-110 group-hover:bg-pink-500 group-hover:text-white transition-all duration-500 shadow-inner border border-pink-100/50">
                            <i class="fas fa-female"></i>
                        </div>
                        <div class="text-3xl font-black text-slate-900 tracking-tighter">{{
                            number_format($statsData['perempuan'] ?? 0, 0, ',', '.') }}</div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mt-1">Perempuan</p>
                    </div>
                </div>

                {{-- Interactive Progress Circles --}}
                <div class="flex-grow grid grid-cols-2 md:grid-cols-4 gap-6 w-full">
                    <template x-for="stat in stats" :key="stat.label">
                        <div class="flex flex-col items-center group cursor-pointer bg-slate-50/50 p-6 rounded-[2.5rem] border border-slate-100/50 hover:bg-white hover:shadow-2xl hover:shadow-blue-500/10 hover:-translate-y-2 transition-all duration-700"
                            x-init="$nextTick(() => { $el.style.setProperty('--dashoffset', 283 - (283 * stat.val / 100)) })">

                            <div class="relative w-24 h-24 md:w-32 md:h-32 flex items-center justify-center mb-6">
                                {{-- SVG Progress Circle --}}
                                <svg class="w-full h-full transform -rotate-90 drop-shadow-sm">
                                    <circle cx="50%" cy="50%" r="42%" stroke="currentColor" stroke-width="8"
                                        fill="transparent" class="text-slate-200/50" />
                                    <circle cx="50%" cy="50%" r="42%" stroke="currentColor" stroke-width="10"
                                        fill="transparent" :class="stat.color" stroke-linecap="round"
                                        style="stroke-dasharray: 283; transition: stroke-dashoffset 1.5s cubic-bezier(0.4, 0, 0.2, 1);"
                                        :style="'stroke-dashoffset: ' + (283 - (283 * stat.val / 100))" />
                                </svg>

                                {{-- Icon & Value Overlay --}}
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <div
                                        class="w-10 h-10 bg-white rounded-xl shadow-md border border-slate-50 flex items-center justify-center group-hover:scale-110 transition-transform duration-500">
                                        <i class="fas" :class="stat.icon + ' ' + stat.color" class="text-base"></i>
                                    </div>
                                    <span class="text-[11px] font-black text-slate-900 mt-2"
                                        x-text="stat.val + '%'"></span>
                                </div>
                            </div>

                            <h4 class="text-center px-2">
                                <span
                                    class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 group-hover:text-blue-500 transition-colors">Data</span>
                                <span
                                    class="block text-xs md:text-sm font-bold text-slate-800 tracking-tight leading-tight uppercase italic"
                                    x-text="stat.label"></span>
                            </h4>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Bottom Counter Bar --}}
            <div class="mt-12 pt-10 border-t border-slate-100 flex flex-wrap justify-between items-end gap-8">
                <div class="group cursor-pointer">
                    <span class="text-blue-600 text-[10px] font-black uppercase tracking-[0.3em] block mb-2">Populasi
                        Keseluruhan</span>
                    <div class="flex items-baseline gap-2">
                        <span
                            class="text-5xl font-black text-slate-900 tracking-tighter group-hover:text-blue-600 transition-colors duration-500">
                            {{ number_format($statsData['total'] ?? 0, 0, ',', '.') }}
                        </span>
                        <span class="text-sm font-black text-slate-400 uppercase tracking-widest italic">Jiwa</span>
                    </div>
                </div>

                {{-- Quick Stats Kelahiran/Kematian --}}
                <div class="flex flex-wrap gap-4">
                    <div
                        class="px-8 py-5 bg-blue-50 rounded-[2rem] border border-blue-100/50 hover:bg-blue-600 group/item transition-all duration-500">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-blue-600 shadow-sm group-hover/item:rotate-12 transition-transform">
                                <i class="fas fa-baby"></i>
                            </div>
                            <div>
                                <span
                                    class="text-[10px] font-black text-blue-600 uppercase block group-hover/item:text-white/80 transition-colors">Kelahiran</span>
                                <span
                                    class="text-2xl font-black text-slate-900 group-hover/item:text-white transition-colors">
                                    {{ $statsData['kelahiran_bulan_ini'] ?? 0 }}
                                    <span class="text-[10px] font-medium ml-1 opacity-60">Bulan Ini</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div
                        class="px-8 py-5 bg-rose-50 rounded-[2rem] border border-rose-100/50 hover:bg-rose-600 group/item transition-all duration-500">
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-rose-600 shadow-sm group-hover/item:rotate-12 transition-transform">
                                <i class="fas fa-dove"></i>
                            </div>
                            <div>
                                <span
                                    class="text-[10px] font-black text-rose-600 uppercase block group-hover/item:text-white/80 transition-colors">Kematian</span>
                                <span
                                    class="text-2xl font-black text-slate-900 group-hover/item:text-white transition-colors">
                                    {{ $statsData['kematian_bulan_ini'] ?? 0 }}
                                    <span class="text-[10px] font-medium ml-1 opacity-60">Bulan Ini</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>