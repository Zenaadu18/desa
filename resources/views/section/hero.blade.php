<section class="py-10 lg:py-12">
    <div class="civic-container">
        <div data-reveal="up">
            <x-section-header
                eyebrow="Dokumentasi Kegiatan"
                title="Galeri Desa Terbaru"
                subtitle="Rekam kegiatan pemerintahan, pembangunan, dan kebersamaan warga Desa Camplong II."
                :actionHref="route('galeri.index')"
                actionLabel="Semua Galeri"
            />
        </div>

        <div data-reveal="up" style="--reveal-delay: 80ms"
            class="relative rounded-2xl overflow-hidden border border-slate-200 bg-slate-900 h-[320px] sm:h-[420px] lg:h-[480px]"
            x-data="{
                active: 0,
                total: {{ $galeris->count() }},
                paused: false,
                touchStartX: 0,
                timer: null,
                init() {
                    if (this.total > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        this.timer = setInterval(() => {
                            if (!this.paused) this.next();
                        }, 6000);
                    }
                },
                next() { if (this.total > 0) this.active = (this.active + 1) % this.total; },
                prev() { if (this.total > 0) this.active = (this.active - 1 + this.total) % this.total; },
                onTouchStart(e) { this.touchStartX = e.changedTouches[0].screenX; },
                onTouchEnd(e) {
                    const delta = e.changedTouches[0].screenX - this.touchStartX;
                    if (Math.abs(delta) > 45) delta < 0 ? this.next() : this.prev();
                }
            }"
            @mouseenter="paused = true"
            @mouseleave="paused = false"
            @focusin="paused = true"
            @focusout="paused = false"
            @touchstart.passive="onTouchStart($event)"
            @touchend.passive="onTouchEnd($event)">

            @if($galeris->isNotEmpty())
                <div class="flex h-full transition-transform duration-600 ease-[cubic-bezier(0.22,1,0.36,1)] will-change-transform"
                    :style="`transform: translate3d(-${active * 100}%, 0, 0)`">
                    @foreach($galeris as $index => $galeri)
                        @php
                            $fotoPath = str_starts_with($galeri->foto, 'galeri/') ? asset('storage/' . $galeri->foto) : asset('storage/galeri/' . $galeri->foto);
                        @endphp
                        <div class="relative w-full h-full shrink-0">
                            <img src="{{ $fotoPath }}"
                                width="1280" height="720"
                                loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                decoding="async"
                                class="w-full h-full object-cover"
                                alt="{{ $galeri->judul }}">

                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/35 to-transparent" aria-hidden="true"></div>

                            <div class="absolute inset-x-0 bottom-0 p-6 sm:p-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                                <div class="max-w-2xl">
                                    <p class="text-xs font-medium text-amber-400 mb-1.5">
                                        {{ $galeri->created_at ? $galeri->created_at->translatedFormat('d M Y') : 'Dokumentasi Desa' }}
                                    </p>
                                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold text-white leading-snug">
                                        {{ $galeri->judul }}
                                    </h3>
                                </div>

                                <a href="{{ route('galeri.show', $galeri->id) }}"
                                    class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-semibold text-slate-900 hover:bg-amber-500 hover:text-white transition-colors shrink-0 self-start sm:self-auto">
                                    <span>Lihat Detail</span>
                                    <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 p-8 text-center">
                    <i class="fas fa-images text-4xl mb-3" aria-hidden="true"></i>
                    <p class="text-sm font-medium text-slate-300">Belum ada dokumentasi kegiatan desa.</p>
                </div>
            @endif

            @if($galeris->count() > 1)
                <div class="absolute top-4 right-4 flex items-center gap-2 z-20">
                    <button type="button" @click="prev()" aria-label="Slide galeri sebelumnya"
                        class="w-10 h-10 rounded-xl bg-slate-900/75 border border-white/15 text-white hover:bg-slate-900 flex items-center justify-center transition-colors">
                        <i class="fas fa-chevron-left text-xs" aria-hidden="true"></i>
                    </button>
                    <button type="button" @click="next()" aria-label="Slide galeri berikutnya"
                        class="w-10 h-10 rounded-xl bg-slate-900/75 border border-white/15 text-white hover:bg-slate-900 flex items-center justify-center transition-colors">
                        <i class="fas fa-chevron-right text-xs" aria-hidden="true"></i>
                    </button>
                </div>

                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 hidden sm:flex items-center gap-1.5 z-20">
                    @foreach($galeris as $index => $galeri)
                        <button type="button" @click="active = {{ $index }}"
                            aria-label="Pilih slide {{ $index + 1 }}"
                            class="h-1.5 rounded-full transition-all duration-300"
                            :class="active === {{ $index }} ? 'w-6 bg-amber-400' : 'w-2 bg-white/40 hover:bg-white/70'">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
