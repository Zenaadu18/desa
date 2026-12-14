<section class="py-10 lg:py-12 cv-auto">
    <div class="civic-container">
        <x-section-header
            eyebrow="Warta Desa"
            title="Berita & Informasi Terkini"
            subtitle="Kabar resmi kegiatan, pengumuman, dan program kerja Pemerintah Desa Camplong II."
            :actionHref="route('berita.index')"
            actionLabel="Semua Berita"
        />

        @if($beritas->isNotEmpty())
            <div class="relative">
                <div id="news-track" class="civic-snap-track pb-2">
                    @foreach($beritas as $item)
                        @php
                            $gambarPath = $item->gambar
                                ? (str_starts_with($item->gambar, 'berita/') ? asset('storage/' . $item->gambar) : asset('storage/berita/' . $item->gambar))
                                : null;
                        @endphp
                        <article class="civic-snap-item w-[280px] sm:w-[320px] civic-card-interactive overflow-hidden flex flex-col">
                            <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                                @if($gambarPath)
                                    <img src="{{ $gambarPath }}" width="640" height="400" loading="lazy" decoding="async"
                                        alt="{{ $item->judul }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                        <i class="fas fa-newspaper text-3xl" aria-hidden="true"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="p-5 flex flex-col flex-1">
                                <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-2">
                                    <span class="font-semibold text-blue-700">{{ $item->kategori ?? 'Berita' }}</span>
                                    <time datetime="{{ $item->created_at->toDateString() }}" class="tabular-nums">
                                        {{ $item->created_at->translatedFormat('d M Y') }}
                                    </time>
                                </div>

                                <h3 class="text-base font-bold text-slate-900 leading-snug line-clamp-2 mb-2">
                                    <a href="{{ route('berita.show', $item->slug) }}" class="hover:text-blue-700 transition-colors">
                                        {{ $item->judul }}
                                    </a>
                                </h3>

                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed flex-1">
                                    {{ Str::limit(strip_tags($item->konten), 90) }}
                                </p>

                                <div class="mt-4 pt-3 border-t border-slate-100">
                                    <a href="{{ route('berita.show', $item->slug) }}"
                                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 hover:text-blue-900">
                                        <span>Baca selengkapnya</span>
                                        <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-4 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('news-track').scrollBy({ left: -340, behavior: 'smooth' })"
                        aria-label="Geser berita ke kiri"
                        class="civic-btn-secondary w-10 h-10 p-0">
                        <i class="fas fa-chevron-left text-xs" aria-hidden="true"></i>
                    </button>
                    <button type="button" onclick="document.getElementById('news-track').scrollBy({ left: 340, behavior: 'smooth' })"
                        aria-label="Geser berita ke kanan"
                        class="civic-btn-secondary w-10 h-10 p-0">
                        <i class="fas fa-chevron-right text-xs" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        @else
            <div class="civic-card p-10 text-center">
                <p class="text-sm font-medium text-slate-500">Belum ada berita yang diterbitkan.</p>
            </div>
        @endif
    </div>
</section>
