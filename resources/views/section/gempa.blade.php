<section id="info-widget" class="py-5 relative" x-data="infoWidget()" x-init="init()">
    {{-- Dekorasi Latar Belakang --}}
    <div class="absolute top-0 left-1/4 w-64 h-64 bg-blue-100 rounded-full blur-3xl opacity-50 -z-10"></div>

    <div class="container mx-auto ">
        <div class="relative mb-10">

            {{-- TITLE CENTER --}}
            <div class="text-center">
                <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase italic">
                    Perkiraan Cuaca dan Agenda <span class="text-blue-600">Desa</span>
                </h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mt-2 rounded-full"></div>

            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- 1. KARTU GEMPABUMI (SIMPLIFIED) --}}
            <div
                class="bg-white/80 backdrop-blur-xl rounded-[32px] shadow-2xl shadow-slate-200/60 border border-white overflow-hidden flex flex-col group transition-all duration-500 hover:shadow-red-100">
                <div class="bg-gradient-to-r from-red-600 to-red-500 p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center text-white">
                            <i class="fas fa-house-damage text-sm"></i>
                        </div>
                        <h3 class="text-white font-black uppercase tracking-widest text-[11px]">Gempa Terkini</h3>
                    </div>
                    <span class="text-[10px] text-red-100 font-bold" x-text="gempa ? gempa.Jam : ''"></span>
                </div>

                <div class="p-5 flex-grow">
                    <template x-if="gempa">
                        <div class="space-y-4">
                            <div
                                class="flex items-center justify-between bg-red-50 p-3 rounded-2xl border border-red-100">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-3xl font-black text-red-600" x-text="gempa.Magnitude"></span>
                                    <span class="text-[10px] font-bold text-red-400">SR</span>
                                </div>
                                <div class="text-right">
                                    <p class="text-[9px] text-slate-400 uppercase font-black">Kedalaman</p>
                                    <p class="text-sm font-bold text-slate-700" x-text="gempa.Kedalaman"></p>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <div class="flex gap-3 items-start">
                                    <i class="fas fa-map-marker-alt text-red-500 mt-1 text-xs"></i>
                                    <p class="text-xs text-slate-700 font-bold leading-tight" x-text="gempa.Wilayah">
                                    </p>
                                </div>
                                <div class="flex items-center gap-2 p-2 rounded-xl bg-slate-50 border border-slate-100">
                                    <i class="fas fa-info-circle text-orange-400 text-[10px]"></i>
                                    <p class="text-[10px] font-bold text-slate-500 uppercase" x-text="gempa.Potensi">
                                    </p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="p-4 bg-slate-50/80 border-t border-slate-100 mt-auto text-center">
                    <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest"
                        x-text="gempa ? gempa.Tanggal : 'Memuat...'"></span>
                </div>
            </div>

            {{-- 2. KARTU CUACA (SIMPLIFIED) --}}
            <div
                class="bg-white/80 backdrop-blur-xl rounded-[32px] shadow-2xl shadow-slate-200/60 border border-white overflow-hidden flex flex-col group transition-all duration-500 hover:shadow-blue-100">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-500 p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center text-white">
                            <i class="fas fa-cloud-sun text-sm"></i>
                        </div>
                        <h3 class="text-white font-black uppercase tracking-widest text-[11px]"
                            x-text="namaLokasi || 'Cuaca'"></h3>
                    </div>
                    <i class="fas fa-sync-alt text-blue-100 text-[10px] animate-spin-slow"></i>
                </div>

                <div class="p-5 flex-grow">
                    <template x-if="cuaca">
                        <div class="flex flex-col gap-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <img :src="cuaca.image" loading="eager" fetchpriority="high" decoding="async"
                                        class="w-12 h-12 drop-shadow-md" :alt="cuaca.weather_desc">
                                    <div>
                                        <div class="flex items-start">
                                            <span class="text-3xl font-black text-slate-800" x-text="cuaca.t"></span>
                                            <span class="text-sm font-bold text-blue-500">°C</span>
                                        </div>
                                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter"
                                            x-text="cuaca.weather_desc"></p>
                                    </div>
                                </div>
                                <div class="text-right border-l pl-4 border-slate-100">
                                    <div class="flex items-center gap-2 mb-1 justify-end">
                                        <span class="text-[10px] font-bold text-slate-400"
                                            x-text="cuaca.hu + '%'"></span>
                                        <i class="fas fa-tint text-blue-400 text-[10px]"></i>
                                    </div>
                                    <div class="flex items-center gap-2 justify-end">
                                        <span class="text-[10px] font-bold text-slate-400"
                                            x-text="cuaca.ws + ' km/j'"></span>
                                        <i class="fas fa-wind text-slate-300 text-[10px]"></i>
                                    </div>
                                </div>
                            </div>

                            {{-- Hourly Small --}}
                            <div class="grid grid-cols-4 gap-2 pt-4 border-t border-slate-50">
                                <template x-for="item in cuaca_list">
                                    <div class="text-center">
                                        <p class="text-[8px] font-black text-slate-400 mb-1"
                                            x-text="new Date(item.local_datetime).getHours() + ':00'"></p>
                                        <img :src="item.image" loading="eager" fetchpriority="high" decoding="async"
                                            class="w-6 h-6 mx-auto mb-1">
                                        <p class="text-[10px] font-black text-slate-700" x-text="item.t + '°'"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
                <div class="p-4 bg-slate-50/80 border-t border-slate-100 mt-auto text-center">
                    <a href="#"
                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 hover:text-blue-600">Ramalan
                        Lengkap</a>
                </div>
            </div>

            {{-- 3. KARTU AGENDA DESA (AS IS - TETAP) --}}
            <div
                class="bg-white/80 backdrop-blur-xl rounded-[32px] shadow-2xl shadow-slate-200/60 border border-white overflow-hidden flex flex-col group transition-all duration-500 hover:shadow-amber-200/50">
                <div class="bg-gradient-to-r from-amber-500 to-orange-500 p-4 flex items-center gap-3">
                    <div class="w-8 h-8 bg-white/20 rounded-xl flex items-center justify-center text-white">
                        <i class="fas fa-calendar-day text-sm"></i>
                    </div>
                    <h3 class="text-white font-black uppercase tracking-widest text-[11px]">Agenda Desa</h3>
                </div>

                <div class="p-5 space-y-3 flex-grow">
                    @forelse($agendas ?? [] as $agenda)
                    <div
                        class="flex gap-3 p-3 rounded-2xl border border-slate-50 hover:bg-amber-50/50 transition-all cursor-pointer">
                        <div
                            class="flex-shrink-0 w-10 h-11 bg-amber-500 rounded-lg flex flex-col items-center justify-center text-white">
                            <span class="text-xs font-black leading-none">{{ $agenda->tanggal->format('d') }}</span>
                            <span class="text-[7px] uppercase font-black mt-0.5">{{ $agenda->tanggal->format('M')
                                }}</span>
                        </div>
                        <div class="min-w-0">
                            <h4 class="text-[11px] font-black text-slate-800 truncate">{{ $agenda->judul }}</h4>
                            <p class="text-[9px] text-slate-400 font-bold mt-0.5"><i
                                    class="fas fa-map-marker-alt text-amber-500 mr-1"></i> {{ $agenda->lokasi }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-6 opacity-30">
                        <i class="fas fa-calendar-check text-3xl mb-2 block"></i>
                        <p class="text-[10px] font-black uppercase">Agenda Kosong</p>
                    </div>
                    @endforelse
                </div>

                <div class="p-4 bg-slate-50/80 mt-auto border-t border-slate-100 text-center">
                    <a href="#"
                        class="text-[10px] font-black uppercase tracking-widest text-slate-500 hover:text-amber-600">Selengkapnya</a>
                </div>
            </div>

        </div>
    </div>
</section>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('infoWidget', () => ({
            gempa: null,
            cuaca: null,
            cuaca_list: [],
            namaLokasi: '',
            loadingGempa: true,
            loadingCuaca: true,

            async init() {
                // Panggil keduanya saat startup
                await Promise.all([this.fetchGempa(), this.fetchCuaca()]);
                
                setInterval(() => {
                    this.fetchGempa();
                    this.fetchCuaca();
                }, 15 * 60 * 1000);
            },

            async fetchGempa() {
                this.loadingGempa = true;
                try {
                    const response = await fetch('/api/bmkg-gempa');
                    const data = await response.json();
                    
                    // BMKG XML ke JSON biasanya strukturnya langsung ke objek gempa
                    // Jika di api.php anda return $xml->gempa, maka data adalah objeknya
                    this.gempa = data; 
                } catch (e) { console.error("Error Gempa:", e); }
                finally { this.loadingGempa = false; }
            },

            async fetchCuaca() {
                this.loadingCuaca = true;
                try {
                    const res = await fetch('/api/bmkg-cuaca');
                    const json = await res.json();
                    
                    // Pastikan mapping sesuai dengan struktur API baru BMKG
                    if(json.data && json.data.length > 0) {
                        // Ambil cuaca jam sekarang
                        this.cuaca = json.data[0].cuaca[0][0]; 
                        // Ambil list cuaca untuk ramalan per jam
                        this.cuaca_list = json.data[0].cuaca[0].slice(1, 5); 
                        this.namaLokasi = json.lokasi.desa || 'Kupang';
                    }
                } catch (e) { console.error("Error Cuaca:", e); }
                finally { this.loadingCuaca = false; }
            }
        }));
    });
</script>