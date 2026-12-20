@php
    $heroSearchItems = collect();

    foreach ($public_menus ?? [] as $m) {
        foreach ($m->children ?? [] as $c) {
            if ($c->url && $c->url !== '#') {
                $heroSearchItems->push([
                    'title' => $c->name,
                    'meta' => 'Menu ' . $m->name,
                    'tag' => 'Menu',
                    'url' => $c->url,
                ]);
            }
        }
    }

    foreach ($beritas ?? [] as $b) {
        $heroSearchItems->push([
            'title' => $b->judul,
            'meta' => ($b->kategori ?? 'Berita') . ' | ' . ($b->created_at ? $b->created_at->translatedFormat('d M Y') : ''),
            'tag' => 'Berita',
            'url' => route('berita.show', $b->slug),
        ]);
    }

    foreach ($galeris ?? [] as $g) {
        $heroSearchItems->push([
            'title' => $g->judul,
            'meta' => 'Dokumentasi Desa',
            'tag' => 'Galeri',
            'url' => route('galeri.show', $g->id),
        ]);
    }

    $heroSearchItems = $heroSearchItems->concat([
        ['title' => 'Layanan Surat Online', 'meta' => 'Ajukan SKCK, SKTM, SKU, KTP/KK & Akta', 'tag' => 'Layanan', 'url' => route('layanan.daftar')],
        ['title' => 'Pengaduan Warga (Lapor!)', 'meta' => 'Sampaikan aspirasi & laporan desa', 'tag' => 'Layanan', 'url' => route('layanan.lapor')],
        ['title' => 'Transparansi APBDesa', 'meta' => 'Realisasi pendapatan & belanja desa', 'tag' => 'Anggaran', 'url' => route('apbdesa.infografis')],
        ['title' => 'Statistik Penduduk', 'meta' => number_format($totalPenduduk ?? 0, 0, ',', '.') . ' jiwa terdata', 'tag' => 'Data', 'url' => route('statistik.kependudukan')],
    ])->values();

    $heroSlides = collect($heroBanners ?? [])->map(fn ($banner) => [
        'src' => asset('storage/' . $banner->image),
        'alt' => $banner->title ?: 'Lanskap Desa Camplong II, Kabupaten Kupang',
    ])->values();

    if ($heroSlides->isEmpty()) {
        $heroSlides = collect([[
            'src' => asset('img/cover/gunung.webp'),
            'alt' => 'Lanskap perbukitan wilayah Desa Camplong II, Kabupaten Kupang',
        ]]);
    }
@endphp

<section
    class="relative bg-desa-900 text-white overflow-hidden min-h-[440px] sm:min-h-[500px] lg:min-h-[540px] flex flex-col justify-center items-center pt-28 pb-24 sm:pt-32 sm:pb-28"
    x-data="{
        active: 0,
        total: {{ $heroSlides->count() }},
        init() {
            if (this.total > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                setInterval(() => {
                    this.active = (this.active + 1) % this.total;
                }, 5000);
            }
        }
    }">
    {{-- Full-bleed scenic background slider with parallax --}}
    <div class="desa-hero-bg absolute inset-0 w-full h-full will-change-transform" aria-hidden="true">
        @foreach($heroSlides as $idx => $slide)
            <img src="{{ $slide['src'] }}"
                width="1920" height="1080"
                fetchpriority="{{ $idx === 0 ? 'high' : 'low' }}"
                loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                decoding="async"
                alt="{{ $slide['alt'] }}"
                :class="active === {{ $idx }} ? 'opacity-100 scale-100' : 'opacity-0 scale-[1.02]'"
                class="absolute inset-0 w-full h-full object-cover object-center transition-all duration-1000 ease-in-out {{ $idx === 0 ? 'opacity-100' : 'opacity-0' }}">
        @endforeach
    </div>

    <div class="absolute inset-0 bg-gradient-to-b from-desa-900/75 via-desa-800/45 to-desa-950/65 pointer-events-none" aria-hidden="true"></div>

    @if($heroSlides->count() > 1)
        <div class="absolute bottom-7 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5" aria-label="Indikator slide hero">
            @foreach($heroSlides as $idx => $slide)
                <button type="button" @click="active = {{ $idx }}"
                    aria-label="Tampilkan gambar hero {{ $idx + 1 }}"
                    :class="active === {{ $idx }} ? 'w-6 bg-white' : 'w-2 bg-white/45 hover:bg-white/75'"
                    class="h-1.5 rounded-full transition-all duration-300"></button>
            @endforeach
        </div>
    @endif

    <div class="desa-hero-content relative z-10 w-full max-w-3xl mx-auto px-4 text-center"
        x-data="{
            query: '',
            open: false,
            items: {{ \Illuminate\Support\Js::from($heroSearchItems) }},
            get results() {
                const q = this.query.trim().toLowerCase();
                if (!q) return [];
                return this.items.filter(i =>
                    i.title.toLowerCase().includes(q) ||
                    i.meta.toLowerCase().includes(q) ||
                    i.tag.toLowerCase().includes(q)
                ).slice(0, 6);
            }
        }"
        @click.outside="open = false"
        @keydown.escape.window="open = false">

        <p class="desa-hero-mount font-display text-sm sm:text-lg font-semibold text-white/95 drop-shadow" style="--delay: 40ms;">
            Pemerintah Kabupaten Kupang
        </p>
        <h1 class="desa-hero-mount mt-1.5 font-display text-3xl sm:text-5xl lg:text-[54px] font-extrabold tracking-tight text-white leading-[1.1] drop-shadow-md" style="--delay: 120ms;">
            Desa Camplong II
        </h1>
        <p class="desa-hero-mount mt-2 text-xs sm:text-sm font-medium text-white/90 drop-shadow" style="--delay: 190ms;">
            Kecamatan Fatuleu, Nusa Tenggara Timur
        </p>

        {{-- Pill Search Bar --}}
        <form class="desa-hero-mount relative max-w-lg mx-auto mt-6" style="--delay: 260ms;" role="search" @submit.prevent="open = true">
            <label for="desa-hero-search" class="sr-only">Cari layanan surat, berita, atau menu desa</label>
            <div class="flex items-center rounded-full bg-white/95 border border-white/70 pl-5 pr-1.5 py-1 shadow-xl focus-within:bg-white focus-within:border-desa-400">
                <input
                    id="desa-hero-search"
                    type="search"
                    x-model="query"
                    @focus="if (query.trim()) open = true"
                    @input="open = query.trim().length > 0"
                    placeholder="Cari layanan surat, berita, atau profil desa..."
                    class="flex-1 min-w-0 bg-transparent text-sm text-desa-ink placeholder:text-desa-muted py-2 pr-2 focus:outline-none">
                <button type="submit" aria-label="Cari informasi desa"
                    class="w-10 h-10 rounded-full flex items-center justify-center text-desa-800 hover:bg-desa-100 transition-colors shrink-0">
                    <i class="fas fa-search text-sm" aria-hidden="true"></i>
                </button>
            </div>

            <div x-show="open && query.trim().length > 0" x-cloak
                class="absolute left-0 right-0 mt-2 rounded-2xl border border-desa-line bg-white p-1.5 shadow-2xl text-left max-h-72 overflow-y-auto z-30">
                <template x-if="results.length === 0">
                    <p class="px-4 py-4 text-center text-xs text-desa-muted">
                        Tidak ada hasil untuk "<span x-text="query.trim()"></span>".
                    </p>
                </template>
                <template x-for="(item, idx) in results" :key="idx">
                    <a :href="item.url"
                        class="flex items-start justify-between gap-3 rounded-xl px-3.5 py-2.5 hover:bg-desa-50 transition-colors">
                        <div class="min-w-0">
                            <p class="text-xs sm:text-sm font-bold text-desa-900 truncate" x-text="item.title"></p>
                            <p class="text-[11px] text-desa-muted truncate" x-text="item.meta"></p>
                        </div>
                        <span class="shrink-0 rounded-full bg-desa-100 px-2 py-0.5 font-display text-[10px] font-bold uppercase tracking-wide text-desa-800" x-text="item.tag"></span>
                    </a>
                </template>
            </div>
        </form>
    </div>

    {{-- Organic curved wave divider --}}
    <svg class="absolute left-0 right-0 -bottom-px w-full h-12 sm:h-[72px] pointer-events-none z-[2]" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
        <path fill="none" stroke="rgba(255,255,255,0.52)" stroke-width="1.5" d="M0,44 C190,108 380,8 610,64 C840,118 1090,18 1440,56" />
        <path fill="#ffffff" d="M0,66 C180,118 390,20 650,74 C920,126 1180,26 1440,68 L1440,120 L0,120 Z" />
    </svg>
</section>
