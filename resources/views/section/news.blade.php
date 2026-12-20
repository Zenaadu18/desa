@php
    $feedItems = collect();

    foreach ($beritas ?? [] as $item) {
        $gambarPath = $item->gambar
            ? (str_starts_with($item->gambar, 'berita/') ? asset('storage/' . $item->gambar) : asset('storage/berita/' . $item->gambar))
            : null;
        $feedItems->push([
            'type' => 'berita',
            'kind' => 'Berita',
            'day' => $item->created_at ? $item->created_at->format('d') : '01',
            'month' => $item->created_at ? $item->created_at->translatedFormat('M') : 'Des',
            'title' => $item->judul,
            'desc' => \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($item->konten ?? ''))), 90),
            'loc' => $item->kategori ?? 'Warta Desa',
            'img' => $gambarPath,
            'url' => route('berita.show', $item->slug),
        ]);
    }

    foreach ($galeris ?? [] as $g) {
        $fotoPath = $g->foto
            ? (str_starts_with($g->foto, 'galeri/') ? asset('storage/' . $g->foto) : asset('storage/galeri/' . $g->foto))
            : null;
        $feedItems->push([
            'type' => 'galeri',
            'kind' => 'Galeri',
            'day' => $g->created_at ? $g->created_at->format('d') : '01',
            'month' => $g->created_at ? $g->created_at->translatedFormat('M') : 'Des',
            'title' => $g->judul,
            'desc' => 'Dokumentasi kegiatan Pemerintah Desa Camplong II.',
            'loc' => 'Galeri Desa',
            'img' => $fotoPath,
            'url' => route('galeri.show', $g->id),
        ]);
    }
@endphp

<section id="berita-galeri" class="bg-white py-14 sm:py-16 cv-auto" x-data="{ filter: 'all' }">
    <div class="civic-container">
        <div data-reveal="up">
            <x-section-header
                eyebrow="Warta & Dokumentasi"
                title="Berita & Galeri Terkini"
                subtitle="Kabar resmi kegiatan, pengumuman, dan dokumentasi Pemerintah Desa Camplong II."
                :actionHref="route('berita.index')"
                actionLabel="Semua Berita"
            />
        </div>

        <div class="flex flex-wrap items-center gap-2 mb-5">
            <button type="button" @click="filter = 'all'" :aria-pressed="(filter === 'all').toString()"
                class="min-h-[38px] rounded-full px-4 border font-display text-xs font-bold transition-colors"
                :class="filter === 'all' ? 'bg-desa-800 border-desa-800 text-white' : 'bg-white border-desa-line text-desa-body hover:border-desa-700'">
                Semua ({{ $feedItems->count() }})
            </button>
            <button type="button" @click="filter = 'berita'" :aria-pressed="(filter === 'berita').toString()"
                class="min-h-[38px] rounded-full px-4 border font-display text-xs font-bold transition-colors"
                :class="filter === 'berita' ? 'bg-desa-800 border-desa-800 text-white' : 'bg-white border-desa-line text-desa-body hover:border-desa-700'">
                Berita ({{ $feedItems->where('type', 'berita')->count() }})
            </button>
            <button type="button" @click="filter = 'galeri'" :aria-pressed="(filter === 'galeri').toString()"
                class="min-h-[38px] rounded-full px-4 border font-display text-xs font-bold transition-colors"
                :class="filter === 'galeri' ? 'bg-desa-800 border-desa-800 text-white' : 'bg-white border-desa-line text-desa-body hover:border-desa-700'">
                Galeri ({{ $feedItems->where('type', 'galeri')->count() }})
            </button>
        </div>

        @if($feedItems->isNotEmpty())
            <div class="relative" data-reveal="up" style="--reveal-delay: 80ms">
                <button type="button" onclick="document.getElementById('news-track').scrollBy({ left: -300, behavior: 'smooth' })"
                    aria-label="Geser kartu ke kiri"
                    class="hidden sm:flex absolute -left-3 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full bg-desa-700 text-white border-2 border-white shadow-lg items-center justify-center hover:bg-desa-800 transition-colors">
                    <i class="fas fa-chevron-left text-xs" aria-hidden="true"></i>
                </button>

                <div id="news-track" class="civic-snap-track pb-2">
                    @foreach($feedItems as $card)
                        <a href="{{ $card['url'] }}"
                            x-show="filter === 'all' || filter === '{{ $card['type'] }}'"
                            class="civic-snap-item group relative w-[250px] sm:w-[272px] aspect-[4/5] rounded-2xl overflow-hidden bg-desa-900 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 block">
                            @if($card['img'])
                                <img src="{{ $card['img'] }}" width="400" height="500" loading="lazy" decoding="async"
                                    alt="{{ $card['title'] }}"
                                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-b from-desa-950/25 via-desa-950/15 to-desa-950/92" aria-hidden="true"></div>

                            {{-- Circular date badge --}}
                            <span class="absolute top-3.5 left-3.5 w-13 h-13 rounded-full bg-desa-800/90 border border-white/35 text-white flex flex-col items-center justify-center leading-none font-display tabular-nums">
                                <strong class="text-base font-extrabold">{{ $card['day'] }}</strong>
                                <span class="text-[9.5px] font-semibold uppercase tracking-wider mt-0.5">{{ $card['month'] }}</span>
                            </span>

                            <span class="absolute top-4 right-3.5 rounded-full bg-desa-950/70 px-2.5 py-1 font-display text-[10px] font-bold uppercase tracking-wider text-white">
                                {{ $card['kind'] }}
                            </span>

                            <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                                <h3 class="font-display text-[15px] font-bold leading-snug line-clamp-2">
                                    {{ $card['title'] }}
                                </h3>
                                <p class="mt-1.5 text-xs text-white/85 line-clamp-2 leading-relaxed">
                                    {{ $card['desc'] }}
                                </p>
                                <span class="mt-2.5 inline-flex items-center gap-1.5 text-[11px] font-semibold text-desa-200">
                                    <i class="fas fa-map-pin text-[10px]" aria-hidden="true"></i>
                                    <span>{{ $card['loc'] }}</span>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>

                <button type="button" onclick="document.getElementById('news-track').scrollBy({ left: 300, behavior: 'smooth' })"
                    aria-label="Geser kartu ke kanan"
                    class="hidden sm:flex absolute -right-3 top-1/2 -translate-y-1/2 z-10 w-11 h-11 rounded-full bg-desa-700 text-white border-2 border-white shadow-lg items-center justify-center hover:bg-desa-800 transition-colors">
                    <i class="fas fa-chevron-right text-xs" aria-hidden="true"></i>
                </button>
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-desa-line bg-desa-50 p-10 text-center">
                <p class="text-sm font-medium text-desa-muted">Belum ada berita atau galeri yang diterbitkan.</p>
            </div>
        @endif
    </div>
</section>
