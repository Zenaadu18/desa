/**
 * Website BPAD NTT - Final Frontend Logic (REVISED)
 */

document.addEventListener('DOMContentLoaded', function () {
    // === 1. INISIALISASI ELEMEN NAVIGASI ===
    const hamburgerBtn = document.getElementById('hamburger');
    const mobileMenu = document.getElementById('mobile-menu');

    // === 2. LOGIKA HAMBURGER MENU (OPEN/CLOSE) ===
    if (hamburgerBtn && mobileMenu) {
        // Pastikan saat load pertama kali, menu benar-benar hidden
        mobileMenu.classList.add('hidden');

        hamburgerBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            
            // Toggle class hidden (Tailwind) dan active (Custom)
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenu.classList.toggle('active');
            
            const icon = hamburgerBtn.querySelector('i');
            if (!isHidden) {
                icon.classList.replace('fa-bars', 'fa-times');
            } else {
                icon.classList.replace('fa-times', 'fa-bars');
            }
        });
    }

    // Menutup Menu jika Klik di Luar
    window.addEventListener('click', function (e) {
        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
            if (!mobileMenu.contains(e.target) && !hamburgerBtn.contains(e.target)) {
                mobileMenu.classList.add('hidden');
                mobileMenu.classList.remove('active');
                hamburgerBtn.querySelector('i').classList.replace('fa-times', 'fa-bars');
            }
        }
    });

    // Reset Menu saat Layar Resize ke Desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 1024 && mobileMenu) {
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('active');
            if(hamburgerBtn) hamburgerBtn.querySelector('i').classList.replace('fa-times', 'fa-bars');
        }
    });

    // Jalankan gallery & news
    if (document.querySelectorAll('.my-slide').length > 0) updateGallery(0);
    renderNews();
});

// === 3. LOGIKA GALERI HERO ===
let currentIdx = 0;
let slideTimer;

function updateGallery(n) {
    const allSlides = document.querySelectorAll('.my-slide');
    const allDots = document.querySelectorAll('.nav-dot');
    if (allSlides.length === 0) return;

    if (n >= allSlides.length) currentIdx = 0;
    else if (n < 0) currentIdx = allSlides.length - 1;
    else currentIdx = n;

    allSlides.forEach((slide, i) => {
        slide.classList.remove('opacity-100');
        slide.classList.add('opacity-0');
        if (allDots[i]) {
            allDots[i].classList.remove('bg-white');
            allDots[i].classList.add('bg-white/40');
        }
    });

    allSlides[currentIdx].classList.replace('opacity-0', 'opacity-100');
    if (allDots[currentIdx]) allDots[currentIdx].classList.replace('bg-white/40', 'bg-white');

    clearTimeout(slideTimer);
    slideTimer = setTimeout(() => updateGallery(currentIdx + 1), 5000);
}

window.setSlide = function(n) { updateGallery(n); };

// === 4. FUNGSI DROPDOWN MOBILE (FIXED NESTED) ===
window.toggleSub = function(id) {
    const subMenu = document.getElementById(id);
    if (!subMenu) return;

    // Ambil container terdekat untuk mendeteksi sibling (menu sejajar)
    const parentContainer = subMenu.closest('ul, div'); 
    const siblingMenus = parentContainer.querySelectorAll(':scope > li > .mobile-dropdown-content, :scope > div > .mobile-dropdown-content');

    // Tutup menu lain yang sejajar
    siblingMenus.forEach(menu => {
        if (menu.id !== id) {
            menu.classList.add('hidden');
            const btn = menu.previousElementSibling;
            const icon = btn ? btn.querySelector('i') : null;
            if (icon) icon.classList.remove('rotate-180', 'rotate-45');
        }
    });

    // Toggle menu yang diklik
    const isNowHidden = subMenu.classList.toggle('hidden');

    // Animasi Ikon
    const btn = subMenu.previousElementSibling;
    const icon = btn ? btn.querySelector('i') : null;
    if (icon) {
        if (icon.classList.contains('fa-plus')) {
            isNowHidden ? icon.classList.remove('rotate-45') : icon.classList.add('rotate-45');
        } else {
            isNowHidden ? icon.classList.remove('rotate-180') : icon.classList.add('rotate-180');
        }
    }
};

// === LOGIKA BERITA DINAMIS ===

// Gunakan data dari window jika ada, jika tidak gunakan array kosong
let newsItems = window.newsItems || [];
let isAnimating = false;

function renderNews() {
    const wrapper = document.getElementById('news-wrapper');
    if (!wrapper || newsItems.length === 0) return;
    
    wrapper.innerHTML = '';
    
    // Slider ini butuh minimal 3 item untuk efek center-focus yang bagus
    // Jika berita < 3, kita ambil saja yang tersedia
    const displayItems = newsItems.length >= 3 ? newsItems.slice(0, 3) : newsItems;

    displayItems.forEach((item, index) => {
        // Jika data ada 3, maka index 1 adalah tengah. Jika cuma 1, index 0 adalah tengah.
        const isCenter = newsItems.length >= 3 ? index === 1 : index === 0; 
        
        const card = document.createElement('div');
        card.className = `relative shrink-0 overflow-hidden news-card-transition rounded-2xl ${
            isCenter 
            ? 'w-[320px] md:w-[550px] z-10 scale-105 opacity-100 shadow-2xl' 
            : 'w-[200px] md:w-[350px] scale-90 opacity-30 blur-[3px]'
        }`;
        
        card.innerHTML = `
            <div class="relative aspect-video">
                <img src="${item.img}" class="w-full h-full object-cover" alt="${item.title}">
                <div class="absolute inset-0 bg-gradient-to-t from-blue-950 via-transparent to-transparent flex flex-col justify-end p-8 text-left">
                    <div class="${isCenter ? 'animate-slide-in' : 'opacity-0'}">
                        <p class="text-white text-sm md:text-lg font-bold mb-4 leading-tight">${item.title}</p>
                        <a href="/berita/${item.id}" class="inline-block bg-blue-600 hover:bg-white hover:text-blue-900 text-white text-[10px] font-bold py-2 px-5 rounded uppercase transition-all duration-500">Selengkapnya</a>
                    </div>
                </div>
            </div>`;
        wrapper.appendChild(card);
    });
}

// Inisialisasi awal
document.addEventListener('DOMContentLoaded', renderNews);

window.moveNews = function(direction) {
    if (isAnimating || newsItems.length < 2) return;
    isAnimating = true;
    
    direction === 'next' ? newsItems.push(newsItems.shift()) : newsItems.unshift(newsItems.pop());
    
    renderNews();
    setTimeout(() => { isAnimating = false; }, 800);
};

// === LOGIKA TAB (Tetap Sama) ===
window.switchTab = function(tab) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('button[id^="btn-"]').forEach(btn => {
        btn.classList.remove('bg-blue-900', 'text-white', 'shadow-sm');
        btn.classList.add('text-gray-500');
    });
    document.getElementById('content-' + tab).classList.remove('hidden');
    const activeBtn = document.getElementById('btn-' + tab);
    activeBtn.classList.add('bg-blue-900', 'text-white', 'shadow-sm');
    activeBtn.classList.remove('text-gray-500');
};