<section id="info-widget" class="py-10 lg:py-12 cv-auto" x-data="infoWidget()" x-init="init()">
    <div class="civic-container">
        <x-section-header
            eyebrow="Informasi Lingkungan & Agenda"
            title="Cuaca, Gempa BMKG & Agenda Desa"
            subtitle="Pembaruan prakiraan cuaca dan aktivitas kegempaan bersumber dari layanan terbuka BMKG."
        />

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- 1. Kartu Gempa BMKG --}}
            <div class="civic-card overflow-hidden flex flex-col">
                <div class="px-5 py-3.5 bg-slate-900 text-white flex items-center justify-between">
                    <h3 class="text-xs font-bold flex items-center gap-2">
                        <i class="fas fa-wave-square text-rose-400" aria-hidden="true"></i>
                        <span>Gempa Terkini (BMKG)</span>
                    </h3>
                    <span class="text-[11px] text-slate-300 tabular-nums" x-text="gempa ? gempa.Jam : ''"></span>
                </div>

                <div class="p-5 flex-1">
                    <template x-if="loadingGempa">
                        <div class="space-y-3" aria-live="polite">
                            <div class="h-14 rounded-xl bg-slate-100"></div>
                            <div class="h-4 w-3/4 rounded bg-slate-100"></div>
                            <div class="h-4 w-1/2 rounded bg-slate-100"></div>
                        </div>
                    </template>

                    <template x-if="!loadingGempa && errorGempa">
                        <div class="text-center py-6 space-y-3">
                            <p class="text-xs font-medium text-slate-600">Gagal memuat data gempa BMKG.</p>
                            <button type="button" @click="fetchGempa()" class="civic-btn-secondary text-xs py-1.5 px-3">
                                Muat Ulang
                            </button>
                        </div>
                    </template>

                    <template x-if="!loadingGempa && !errorGempa && gempa">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between rounded-xl bg-rose-50 border border-rose-200/70 p-3.5">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-2xl font-bold text-rose-700 tabular-nums" x-text="gempa.Magnitude"></span>
                                    <span class="text-xs font-semibold text-rose-600">SR</span>
                                </div>
                                <div class="text-right">
                                    <p class="text-[11px] text-slate-500">Kedalaman</p>
                                    <p class="text-sm font-bold text-slate-900 tabular-nums" x-text="gempa.Kedalaman"></p>
                                </div>
                            </div>

                            <div class="space-y-2 text-xs">
                                <p class="font-semibold text-slate-800 flex items-start gap-2">
                                    <i class="fas fa-map-marker-alt text-rose-600 mt-0.5 shrink-0" aria-hidden="true"></i>
                                    <span x-text="gempa.Wilayah"></span>
                                </p>
                                <p class="text-slate-600 bg-slate-50 border border-slate-200/70 rounded-lg px-3 py-2" x-text="gempa.Potensi"></p>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 text-xs text-slate-500 flex items-center justify-between">
                    <span x-text="gempa ? gempa.Tanggal : 'Sumber: BMKG'"></span>
                    <a href="https://www.bmkg.go.id" target="_blank" rel="noopener noreferrer" class="font-semibold text-blue-700 hover:underline">
                        BMKG
                    </a>
                </div>
            </div>

            {{-- 2. Kartu Cuaca BMKG --}}
            <div class="civic-card overflow-hidden flex flex-col">
                <div class="px-5 py-3.5 bg-civic-navy text-white flex items-center justify-between">
                    <h3 class="text-xs font-bold flex items-center gap-2">
                        <i class="fas fa-cloud-sun text-amber-400" aria-hidden="true"></i>
                        <span x-text="namaLokasi ? 'Cuaca ' + namaLokasi : 'Prakiraan Cuaca'"></span>
                    </h3>
                    <button type="button" @click="fetchCuaca()" aria-label="Segarkan data cuaca"
                        class="text-slate-300 hover:text-white transition-colors">
                        <i class="fas fa-rotate-right text-xs" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="p-5 flex-1">
                    <template x-if="loadingCuaca">
                        <div class="space-y-3" aria-live="polite">
                            <div class="h-14 rounded-xl bg-slate-100"></div>
                            <div class="grid grid-cols-4 gap-2">
                                <div class="h-16 rounded-lg bg-slate-100"></div>
                                <div class="h-16 rounded-lg bg-slate-100"></div>
                                <div class="h-16 rounded-lg bg-slate-100"></div>
                                <div class="h-16 rounded-lg bg-slate-100"></div>
                            </div>
                        </div>
                    </template>

                    <template x-if="!loadingCuaca && errorCuaca">
                        <div class="text-center py-6 space-y-3">
                            <p class="text-xs font-medium text-slate-600">Prakiraan cuaca tidak dapat dimuat saat ini.</p>
                            <button type="button" @click="fetchCuaca()" class="civic-btn-secondary text-xs py-1.5 px-3">
                                Coba Lagi
                            </button>
                        </div>
                    </template>

                    <template x-if="!loadingCuaca && !errorCuaca && cuaca">
                        <div class="space-y-5">
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <img :src="cuaca.image" width="48" height="48" loading="lazy" decoding="async"
                                        class="w-12 h-12 shrink-0" :alt="cuaca.weather_desc">
                                    <div>
                                        <p class="text-3xl font-bold text-slate-900 tabular-nums">
                                            <span x-text="cuaca.t"></span><span class="text-base text-slate-500">°C</span>
                                        </p>
                                        <p class="text-xs font-medium text-slate-600" x-text="cuaca.weather_desc"></p>
                                    </div>
                                </div>
                                <div class="text-right text-xs text-slate-600 border-l border-slate-200 pl-4 space-y-1 tabular-nums">
                                    <p><i class="fas fa-droplet text-blue-600 mr-1" aria-hidden="true"></i> <span x-text="cuaca.hu + '%'"></span></p>
                                    <p><i class="fas fa-wind text-slate-400 mr-1" aria-hidden="true"></i> <span x-text="cuaca.ws + ' km/j'"></span></p>
                                </div>
                            </div>

                            <div class="grid grid-cols-4 gap-2 pt-4 border-t border-slate-100">
                                <template x-for="item in cuaca_list" :key="item.local_datetime">
                                    <div class="text-center rounded-lg bg-slate-50 py-2 px-1">
                                        <p class="text-[11px] font-medium text-slate-500 tabular-nums"
                                            x-text="String(new Date(item.local_datetime).getHours()).padStart(2, '0') + ':00'"></p>
                                        <img :src="item.image" width="24" height="24" loading="lazy" decoding="async"
                                            class="w-6 h-6 mx-auto my-1" :alt="item.weather_desc || 'Ikon cuaca'">
                                        <p class="text-xs font-bold text-slate-800 tabular-nums" x-text="item.t + '°'"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 text-xs text-slate-500">
                    Prakiraan per jam wilayah Camplong II
                </div>
            </div>

            {{-- 3. Kartu Agenda Desa --}}
            <div class="civic-card overflow-hidden flex flex-col">
                <div class="px-5 py-3.5 bg-amber-600 text-white flex items-center gap-2">
                    <i class="fas fa-calendar-day text-xs" aria-hidden="true"></i>
                    <h3 class="text-xs font-bold">Agenda Desa</h3>
                </div>

                <div class="p-5 space-y-3 flex-1">
                    @forelse($agendas ?? [] as $agenda)
                        <div class="flex gap-3 p-3 rounded-xl border border-slate-200/80 bg-slate-50">
                            <div class="shrink-0 w-11 h-11 bg-civic-navy rounded-lg flex flex-col items-center justify-center text-white">
                                <span class="text-sm font-bold leading-none tabular-nums">{{ $agenda->tanggal->format('d') }}</span>
                                <span class="text-[10px] uppercase mt-0.5">{{ $agenda->tanggal->format('M') }}</span>
                            </div>
                            <div class="min-w-0">
                                <h4 class="text-sm font-bold text-slate-900 truncate">{{ $agenda->judul }}</h4>
                                <p class="text-xs text-slate-500 mt-0.5 truncate">
                                    <i class="fas fa-map-marker-alt text-amber-600 mr-1" aria-hidden="true"></i>{{ $agenda->lokasi }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="h-full flex flex-col items-center justify-center py-8 text-center">
                            <i class="fas fa-calendar-check text-2xl text-slate-300 mb-2" aria-hidden="true"></i>
                            <p class="text-xs font-medium text-slate-500">Belum ada agenda terjadwal.</p>
                        </div>
                    @endforelse
                </div>

                <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 text-xs text-slate-500">
                    Jadwal kegiatan Pemerintah Desa Camplong II
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('infoWidget', () => ({
            gempa: null,
            cuaca: null,
            cuaca_list: [],
            namaLokasi: '',
            loadingGempa: true,
            loadingCuaca: true,
            errorGempa: false,
            errorCuaca: false,

            async init() {
                await Promise.all([this.fetchGempa(), this.fetchCuaca()]);
                setInterval(() => {
                    this.fetchGempa();
                    this.fetchCuaca();
                }, 15 * 60 * 1000);
            },

            async fetchGempa() {
                this.loadingGempa = true;
                this.errorGempa = false;
                try {
                    const response = await fetch('/api/bmkg-gempa');
                    if (!response.ok) throw new Error('HTTP ' + response.status);
                    this.gempa = await response.json();
                } catch (e) {
                    this.errorGempa = true;
                } finally {
                    this.loadingGempa = false;
                }
            },

            async fetchCuaca() {
                this.loadingCuaca = true;
                this.errorCuaca = false;
                try {
                    const res = await fetch('/api/bmkg-cuaca');
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    const json = await res.json();
                    if (json.data && json.data.length > 0) {
                        this.cuaca = json.data[0].cuaca[0][0];
                        this.cuaca_list = json.data[0].cuaca[0].slice(1, 5);
                        this.namaLokasi = json.lokasi?.desa || 'Kupang';
                    } else {
                        this.errorCuaca = true;
                    }
                } catch (e) {
                    this.errorCuaca = true;
                } finally {
                    this.loadingCuaca = false;
                }
            }
        }));
    });
</script>
@endpush
