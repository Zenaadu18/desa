@php
    $announcementItems = ($infos ?? collect())->pluck('content')->filter()->values();
    if ($announcementItems->isEmpty()) {
        $announcementItems = collect(['Selamat datang di Portal Resmi Pemerintah Desa Camplong II, Kec. Fatuleu, Kab. Kupang.']);
    }
@endphp

<section aria-label="Pengumuman Desa" class="py-3 bg-white border-b border-slate-200"
    x-data="{
        items: @js($announcementItems),
        index: 0,
        paused: false,
        timer: null,
        init() {
            if (this.items.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                this.timer = setInterval(() => {
                    if (!this.paused) this.next();
                }, 6000);
            }
        },
        next() { this.index = (this.index + 1) % this.items.length; },
        prev() { this.index = (this.index - 1 + this.items.length) % this.items.length; }
    }"
    @mouseenter="paused = true"
    @mouseleave="paused = false">
    <div class="civic-container">
        <div class="flex items-center justify-between gap-3 rounded-xl bg-slate-50 border border-slate-200 px-3 py-2">
            <div class="flex items-center gap-3 min-w-0 flex-1">
                <span class="inline-flex items-center gap-1.5 rounded-lg bg-civic-navy px-2.5 py-1 text-[11px] font-semibold text-white shrink-0">
                    <i class="fas fa-bullhorn text-amber-400 text-[10px]" aria-hidden="true"></i>
                    <span>Info</span>
                </span>
                <p class="text-xs sm:text-sm font-medium text-slate-700 truncate" x-text="items[index]"></p>
            </div>

            @if($announcementItems->count() > 1)
                <div class="flex items-center gap-1 shrink-0">
                    <button type="button" @click="prev()" aria-label="Pengumuman sebelumnya"
                        class="w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-200 hover:text-slate-900 flex items-center justify-center transition-colors">
                        <i class="fas fa-chevron-left text-[10px]" aria-hidden="true"></i>
                    </button>
                    <button type="button" @click="paused = !paused" :aria-label="paused ? 'Lanjutkan putar info' : 'Jeda putar info'"
                        class="w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-200 hover:text-slate-900 flex items-center justify-center transition-colors">
                        <i class="fas text-[10px]" :class="paused ? 'fa-play' : 'fa-pause'" aria-hidden="true"></i>
                    </button>
                    <button type="button" @click="next()" aria-label="Pengumuman berikutnya"
                        class="w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-200 hover:text-slate-900 flex items-center justify-center transition-colors">
                        <i class="fas fa-chevron-right text-[10px]" aria-hidden="true"></i>
                    </button>
                </div>
            @endif
        </div>
    </div>
</section>
