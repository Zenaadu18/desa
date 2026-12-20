@php
    $announcementItems = ($infos ?? collect())->pluck('content')->filter()->values();
    if ($announcementItems->isEmpty()) {
        $announcementItems = collect(['Selamat Datang di Website Resmi Pemerintah Desa Camplong II']);
    }
@endphp

<div id="info-ticker-section" class="mt-6" aria-label="Pengumuman Desa"
    data-info-items="{{ json_encode($announcementItems) }}">
    <div class="flex flex-wrap sm:flex-nowrap items-center justify-between gap-3 rounded-2xl sm:rounded-full bg-desa-50 border border-desa-line px-3 py-1.5">
        <div class="flex items-center gap-3 min-w-0 flex-1 overflow-hidden">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-desa-800 px-3 py-1 font-display text-[11px] font-bold uppercase tracking-wide text-white shrink-0">
                <i class="fas fa-bullhorn text-desa-200 text-[10px]" aria-hidden="true"></i>
                <span>Info</span>
                @if($announcementItems->count() > 1)
                    <span id="info-ticker-counter" class="text-[10px] text-desa-200 font-mono tabular-nums">1/{{ $announcementItems->count() }}</span>
                @endif
            </span>

            <div class="relative flex-1 min-w-0 overflow-hidden h-6 flex items-center">
                <p id="info-ticker-text"
                    class="text-xs sm:text-[13px] font-medium text-desa-body truncate transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]">
                    {{ $announcementItems->first() }}
                </p>
            </div>
        </div>

        @if($announcementItems->count() > 1)
            <div class="flex items-center gap-1 shrink-0 ml-auto">
                <button type="button" id="info-ticker-prev" aria-label="Pengumuman sebelumnya"
                    class="w-9 h-9 rounded-full text-desa-800 hover:bg-desa-100 flex items-center justify-center transition-colors">
                    <i class="fas fa-chevron-left text-[10px]" aria-hidden="true"></i>
                </button>
                <button type="button" id="info-ticker-toggle" aria-label="Jeda putar info" aria-pressed="false"
                    class="w-9 h-9 rounded-full text-desa-800 hover:bg-desa-100 flex items-center justify-center transition-colors">
                    <i id="info-ticker-toggle-icon" class="fas fa-pause text-[10px]" aria-hidden="true"></i>
                </button>
                <button type="button" id="info-ticker-next" aria-label="Pengumuman berikutnya"
                    class="w-9 h-9 rounded-full text-desa-800 hover:bg-desa-100 flex items-center justify-center transition-colors">
                    <i class="fas fa-chevron-right text-[10px]" aria-hidden="true"></i>
                </button>
            </div>
        @endif
    </div>
</div>
