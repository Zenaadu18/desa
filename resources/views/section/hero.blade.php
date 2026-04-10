{{-- 1. HERO SLIDER (GALERI) - Glassmorphism Style --}}
<section class="py-8 px-4 md:px-12 ">
    <div class="container mx-auto">
        <div class="relative h-[400px] md:h-[550px] 
                overflow-hidden group rounded-[2rem] shadow-2xl 
                shadow-blue-200/50 border-4 border-white">

            <div id="hero-slider" class="relative w-full h-full bg-blue-100">
                @forelse($galeris as $index => $galeri)
                <div
                    class="my-slide absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $index == 0 ? 'opacity-100' : 'opacity-0' }}">

                    {{-- Overlay Gradien Biru Muda Manis --}}
                    <div
                        class="absolute inset-0 bg-gradient-to-tr from-blue-600/60 via-blue-400/30 to-transparent z-10">
                    </div>

                    <img src="{{ asset('storage/galeri/' . $galeri->foto) }}"
                        loading="{{ $index == 0 ? 'eager' : 'lazy' }}"
                        fetchpriority="{{ $index == 0 ? 'high' : 'auto' }}"
                        class="w-full h-full object-cover transform scale-100 group-hover:scale-105 transition-transform duration-[7000ms]"
                        alt="{{ $galeri->judul }}">

                    {{-- Caption Glassmorphism --}}
                    <div class="absolute bottom-12 left-0 w-full z-20 px-6 md:px-16">
                        <div class="max-w-3xl">
                            <h1 class="text-white text-xl md:text-3xl font-black leading-tight drop-shadow-lg italic">
                                {{ $galeri->judul }}
                            </h1>

                            <div class="mt-6">
                                <a href="#"
                                    class="bg-white text-blue-600 px-6 py-3 rounded-xl font-bold text-sm hover:bg-orange-500 hover:text-white transition-all shadow-lg inline-flex items-center gap-2">
                                    Lihat di Galeri <i class="fas fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="w-full h-full bg-gradient-to-br from-blue-100 to-blue-300 flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-image text-blue-400 text-5xl mb-4"></i>
                        <p class="text-blue-600 font-bold">Belum ada dokumentasi desa</p>
                    </div>
                </div>
                @endforelse
            </div>

            {{-- Navigation Dots Bergaya Modern --}}
            <div class="absolute bottom-8 right-12 flex space-x-2 z-30">
                @foreach($galeris as $index => $galeri)
                <button type="button" onclick="setSlide({{ $index }})"
                    class="nav-dot h-2 rounded-full transition-all duration-500 {{ $index == 0 ? 'w-10 bg-white shadow-lg' : 'w-2 bg-white/40 hover:bg-white/60' }}">
                </button>
                @endforeach
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // --- Logic untuk Hero Slider (PERTАНANKAN ASLI ANDA) ---
    let currentSlide = 0;
    const slides = document.querySelectorAll('.my-slide');
    const dots = document.querySelectorAll('.nav-dot');

    if(slides.length > 0) {
        function setSlide(index) {
            slides[currentSlide].classList.replace('opacity-100', 'opacity-0');
            if(dots.length > 0) dots[currentSlide].classList.replace('bg-white', 'bg-white/30');
            
            currentSlide = index;
            
            slides[currentSlide].classList.replace('opacity-0', 'opacity-100');
            if(dots.length > 0) dots[currentSlide].classList.replace('bg-white/30', 'bg-white');
        }

        setInterval(() => {
            let next = (currentSlide + 1) % slides.length;
            setSlide(next);
        }, 5000);
    }

    // --- Logic untuk News Slider (DIPERBAIKI AGAR PAS 3 DI TENGAH) ---
    let scrollPos = 0;
    const wrapper = document.getElementById('news-wrapper');

    function moveNews(direction) {
        if (!wrapper) return;

        const firstCard = wrapper.querySelector('.news-card');
        if (!firstCard) return;

        // Gunakan getBoundingClientRect untuk presisi pixel
        const cardStyle = window.getComputedStyle(firstCard);
        const marginRight = parseFloat(cardStyle.marginRight) || 24; // ambil gap dari tailwind gap-6
        const cardFullWidth = firstCard.getBoundingClientRect().width + 24; 
        
        const containerVisibleWidth = wrapper.parentElement.offsetWidth;
        const totalContentWidth = wrapper.scrollWidth;
        const maxScroll = totalContentWidth - containerVisibleWidth;

        if (direction === 'next') {
            if (scrollPos >= maxScroll - 5) {
                scrollPos = 0;
            } else {
                scrollPos = Math.min(scrollPos + cardFullWidth, maxScroll);
            }
        } else {
            if (scrollPos <= 5) {
                scrollPos = maxScroll;
            } else {
                scrollPos = Math.max(scrollPos - cardFullWidth, 0);
            }
        }
        
        wrapper.style.transform = `translateX(-${scrollPos}px)`;
    }

    // Reset posisi saat resize layar
    window.addEventListener('resize', () => {
        scrollPos = 0;
        if(wrapper) wrapper.style.transform = `translateX(0px)`;
    });
</script>
@endpush