<article id="info-widget" data-reveal="up" style="--reveal-delay: 120ms" class="lg:col-span-2 civic-card p-6" x-data="infoWidget()" x-init="init()">
    <div class="flex items-center justify-between gap-3 border-b border-desa-100 pb-4 mb-5">
        <h3 class="font-display text-base font-bold text-desa-950 flex items-center gap-2">
            <i class="fas fa-cloud-sun text-desa-700" aria-hidden="true"></i>
            <span>Cuaca &amp; Gempa BMKG</span>
        </h3>
        <button type="button" @click="fetchGempa(); fetchCuaca()" aria-label="Segarkan data cuaca dan gempa BMKG"
            class="w-9 h-9 rounded-full text-desa-800 hover:bg-desa-100 flex items-center justify-center transition-colors">
            <i class="fas fa-rotate-right text-xs" aria-hidden="true"></i>
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        {{-- Kartu Cuaca --}}
        <div class="rounded-xl bg-desa-50 border border-desa-100 p-4 sm:p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="font-display text-[11px] font-bold uppercase tracking-wider text-desa-800"
                    x-text="namaLokasi ? 'Cuaca ' + namaLokasi : 'Prakiraan Cuaca'"></span>
                <span class="text-[11px] text-desa-muted">BMKG</span>
            </div>

            <template x-if="loadingCuaca">
                <div class="space-y-2.5" aria-live="polite">
                    <div class="h-10 rounded-lg bg-desa-100"></div>
                    <div class="h-4 w-2/3 rounded bg-desa-100"></div>
                </div>
            </template>

            <template x-if="!loadingCuaca && errorCuaca">
                <div class="py-2 flex items-center justify-between gap-3">
                    <p class="text-xs text-desa-muted">Prakiraan cuaca tidak dapat dimuat saat ini.</p>
                    <button type="button" @click="fetchCuaca()" class="civic-btn-secondary text-xs py-1.5 px-3 shrink-0">Coba Lagi</button>
                </div>
            </template>

            <template x-if="!loadingCuaca && !errorCuaca && cuaca">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <img :src="cuaca.image" width="44" height="44" loading="lazy" decoding="async"
                            class="w-11 h-11 shrink-0" :alt="cuaca.weather_desc">
                        <div>
                            <p class="font-display text-2xl sm:text-3xl font-extrabold text-desa-950 tabular-nums">
                                <span x-text="cuaca.t"></span><span class="text-base text-desa-muted">&deg;C</span>
                            </p>
                            <p class="text-xs font-semibold text-desa-700" x-text="cuaca.weather_desc"></p>
                        </div>
                    </div>
                    <div class="text-right text-xs text-desa-body space-y-1 tabular-nums">
                        <p><i class="fas fa-droplet text-desa-700 mr-1" aria-hidden="true"></i> <span x-text="cuaca.hu + '%'"></span></p>
                        <p><i class="fas fa-wind text-desa-400 mr-1" aria-hidden="true"></i> <span x-text="cuaca.ws + ' km/j'"></span></p>
                    </div>
                </div>
            </template>
        </div>

        {{-- Kartu Gempa --}}
        <div class="rounded-xl bg-desa-50 border border-desa-100 p-4 sm:p-5">
            <div class="flex items-center justify-between mb-2">
                <span class="font-display text-[11px] font-bold uppercase tracking-wider text-desa-800">Gempa Terkini</span>
                <span class="text-[11px] text-desa-muted tabular-nums" x-text="gempa ? gempa.Jam : 'BMKG'"></span>
            </div>

            <template x-if="loadingGempa">
                <div class="space-y-2.5" aria-live="polite">
                    <div class="h-10 rounded-lg bg-desa-100"></div>
                    <div class="h-4 w-3/4 rounded bg-desa-100"></div>
                </div>
            </template>

            <template x-if="!loadingGempa && errorGempa">
                <div class="py-2 flex items-center justify-between gap-3">
                    <p class="text-xs text-desa-muted">Gagal memuat data gempa BMKG.</p>
                    <button type="button" @click="fetchGempa()" class="civic-btn-secondary text-xs py-1.5 px-3 shrink-0">Muat Ulang</button>
                </div>
            </template>

            <template x-if="!loadingGempa && !errorGempa && gempa">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-3">
                        <span class="inline-flex items-baseline gap-1 rounded-lg bg-[#fdf2f4] px-2.5 py-1 font-display text-lg font-extrabold text-desa-danger tabular-nums">
                            <span x-text="gempa.Magnitude"></span>
                            <small class="text-xs font-semibold">SR</small>
                        </span>
                        <span class="text-xs font-bold text-desa-body tabular-nums">Kedalaman <span x-text="gempa.Kedalaman"></span></span>
                    </div>
                    <p class="text-xs font-semibold text-desa-900" x-text="gempa.Wilayah"></p>
                    <p class="text-[11px] text-desa-muted" x-text="gempa.Potensi + ' | ' + gempa.Tanggal"></p>
                </div>
            </template>
        </div>
    </div>
</article>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('infoWidget', () => ({
            gempa: null,
            cuaca: null,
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
                        this.namaLokasi = json.lokasi?.desa || 'Camplong II';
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
