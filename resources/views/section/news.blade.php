{{-- 2. BERITA TERKINI - Modern Card Slider (Balanced Version) --}}
<section class="py-10 px-4 md:px-5 ">
    <div class="container mx-auto ">

        <div class="relative mb-10">

            {{-- TITLE CENTER --}}
            <div class="text-center">
                <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase italic">
                    Berita <span class="text-blue-600">Terkini</span>
                </h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mt-2 rounded-full"></div>
                
            </div>

            {{-- BUTTON KANAN --}}
            <a href="{{ route('berita.index') }}"
                class="absolute right-0 top-1/2 -translate-y-1/2 
        hidden md:flex group text-xs font-bold text-blue-600 hover:text-blue-800 transition-all uppercase tracking-widest items-center bg-blue-50 px-4 py-2 rounded-lg">
                Lihat Semua
                <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition-transform"></i>
            </a>

        </div>

        {{-- Container Slider --}}
        <div class="relative max-w-full mx-auto">

            {{-- Tombol Navigasi (Dibuat lebih modern & clean) --}}
            <button onclick="moveNews('prev')"
                class="absolute -left-2 md:-left-6 top-1/2 -translate-y-1/2 z-30 bg-white/90 backdrop-blur-sm shadow-xl rounded-xl w-11 h-11 text-slate-600 hover:bg-blue-600 hover:text-white transition-all transform active:scale-90 border border-slate-100 flex items-center justify-center">
                <i class="fas fa-chevron-left text-sm"></i>
            </button>

            <button onclick="moveNews('next')"
                class="absolute -right-2 md:-right-6 top-1/2 -translate-y-1/2 z-30 bg-white/90 backdrop-blur-sm shadow-xl rounded-xl w-11 h-11 text-slate-600 hover:bg-blue-600 hover:text-white transition-all transform active:scale-90 border border-slate-100 flex items-center justify-center">
                <i class="fas fa-chevron-right text-sm"></i>
            </button>

            {{-- Wrapper Slider --}}
            <div class="w-full overflow-hidden">
                {{-- gap-4 (16px) agar tidak terlalu lebar antar kartu --}}
                <div id="news-wrapper" class="flex transition-transform duration-500 ease-in-out gap-4 py-4">
                    @foreach($beritas as $item)
                    {{-- md:w-[calc(20%-13px)] adalah rumus agar pas 5 kolom (100%/5) dikurangi kalkulasi gap --}}
                    <div
                        class="news-card w-[280px] md:w-[calc(20%-13px)] bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl hover:shadow-blue-500/10 transition-all duration-300 flex-shrink-0 flex flex-col group overflow-hidden">

                        {{-- Foto --}}
                        <div class="relative h-40 overflow-hidden">
                            @if($item->gambar)
                            <img src="{{ asset('storage/berita/' . $item->gambar) }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                            <div class="w-full h-full bg-slate-100 flex items-center justify-center"><i
                                    class="fas fa-image text-slate-300 text-2xl"></i></div>
                            @endif
                            <div
                                class="absolute top-3 left-3 bg-blue-600 text-white text-[9px] font-bold px-2 py-1 rounded shadow-lg">
                                {{ $item->created_at->format('d M') }}
                            </div>
                        </div>

                        {{-- Konten --}}
                        <div class="p-4 flex flex-col flex-grow">
                            <h3 class="font-bold text-slate-800 text-sm mb-2 line-clamp-2 leading-snug group-hover:text-blue-600 transition-colors"
                                style="min-height: 2.5rem;">
                                {{ $item->judul }}
                            </h3>
                            <p class="text-slate-500 text-[11px] mb-4 line-clamp-2 leading-relaxed flex-grow">
                                {{ Str::limit(strip_tags($item->konten), 60) }}
                            </p>
                            <div class="pt-3 border-t border-slate-50">
                                <a href="{{ route('berita.show', $item->slug) }}"
                                    class="text-blue-600 font-black text-[9px] uppercase tracking-tighter flex items-center justify-between group/btn">
                                    Selengkapnya
                                    <i
                                        class="fas fa-arrow-right group-hover/btn:translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let scrollPos = 0;
        const wrapper = document.getElementById('news-wrapper');

        window.moveNews = function(direction) {
            if (!wrapper) return;

            const cards = wrapper.querySelectorAll('.news-card');
            if (cards.length === 0) return;

            // 1. Kalkulasi Lebar
            const firstCard = cards[0];
            const gap = 16; // sesuai gap-4 tailwind
            const cardFullWidth = firstCard.offsetWidth + gap;
            
            const containerVisibleWidth = wrapper.parentElement.offsetWidth;
            const totalContentWidth = wrapper.scrollWidth;
            
            // maxScroll adalah batas mentok kanan secara fisik
            const maxScroll = totalContentWidth - containerVisibleWidth;

            // 2. Logika Navigasi
            if (direction === 'next') {
                // Jika sudah di ujung atau sisa sedikit, balik ke nol
                if (scrollPos >= maxScroll - 10) { 
                    scrollPos = 0;
                } else {
                    // Geser 1 kartu
                    scrollPos = Math.min(scrollPos + cardFullWidth, maxScroll);
                }
            } else {
                // Jika di awal, langsung lompat ke paling ujung
                if (scrollPos <= 10) {
                    scrollPos = maxScroll;
                } else {
                    scrollPos = Math.max(scrollPos - cardFullWidth, 0);
                }
            }
            
            // 3. Eksekusi Gerak
            wrapper.style.transform = `translateX(-${scrollPos}px)`;
        };

        // Otomatis reset jika ukuran layar berubah (biar tidak berantakan)
        window.addEventListener('resize', () => {
            scrollPos = 0;
            wrapper.style.transform = `translateX(0px)`;
        });
    });
</script>
@endpush