{{-- Info --}}

<div class="py-3 overflow-hidden">
    <div class="container mx-auto px-4 md:px-12">
        <div class="relative flex items-center bg-slate-50 rounded-xl border border-slate-200 overflow-hidden shadow-sm">

            <div class="z-10 bg-blue-600 text-white px-4 py-2 flex items-center gap-2 shadow-lg">
                <i class="fas fa-bullhorn animate-pulse"></i>
                <span class="font-bold text-xs uppercase tracking-wider">Info</span>
                <div class="absolute -right-2 top-0 bottom-0 w-4 bg-blue-600 clip-path-arrow"></div>
            </div>

            <div class="flex-1 overflow-hidden relative py-1">
                <div class="animate-marquee whitespace-nowrap">
                    @forelse($infos as $info)
                        <span class="text-slate-700 text-sm font-medium mx-4">
                            *** {{ $info->content }} ***
                        </span>
                    @empty
                        {{-- Pesan default jika database kosong --}}
                        <span class="text-slate-700 text-sm font-medium mx-4">
                            *** Selamat Datang di Website Resmi Desa Camplong II ***
                        </span>
                    @endforelse
                </div>
            </div>

            <div class="hidden md:flex items-center gap-2 px-4 text-slate-400 border-l border-slate-200">
                <button class="hover:text-blue-600 transition-colors"><i class="fas fa-user-circle"></i></button>
                <button class="hover:text-blue-600 transition-colors"><i class="fas fa-list-ul"></i></button>
                <button class="hover:text-red-500 transition-colors"><i class="fas fa-lock"></i></button>
            </div>

        </div>
    </div>
</div>

    <style>
        [x-cloak] { display: none !important; }
        
        /* Tip: Tambahkan smooth scroll agar UX lebih futuristik */
        html { scroll-behavior: smooth; }
        .no-scroll { overflow: hidden; }
        html, body {
    max-width: 100%;
    overflow-x: hidden;
    margin: 0;
    padding: 0;
}
@keyframes marquee {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
}

.animate-marquee {
    display: inline-block;
    white-space: nowrap;
    animation: marquee 30s linear infinite;
}

/* Pause saat kursor diarahkan ke teks */
.animate-marquee:hover {
    animation-play-state: paused;
}
.clip-path-arrow {
    clip-path: polygon(0 0, 0% 100%, 100% 50%);
}
    </style>