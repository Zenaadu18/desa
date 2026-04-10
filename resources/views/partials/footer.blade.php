<footer class="bg-gradient-to-br from-[#0a4588] to-[#063366] text-white pt-16 pb-8 mt-20 relative overflow-hidden">
    {{-- Aksen Dekoratif --}}
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-500 via-blue-400 to-orange-500 opacity-50"></div>
    
    <div class="container mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-3 gap-12 relative z-10">
        
        {{-- Kolom 1: Kontak --}}
        <div class="group">
            <h3 class="text-lg font-black uppercase tracking-tighter mb-6 flex items-center gap-2 italic">
                <span class="w-8 h-1 bg-orange-500 rounded-full"></span>
                Kontak Desa
            </h3>
            <div class="space-y-4">
                <div class="flex items-start gap-3 group/item">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center group-hover/item:bg-orange-500 transition-colors duration-300">
                        <i class="fas fa-map-marker-alt text-orange-400 group-hover/item:text-white text-sm"></i>
                    </div>
                    <p class="text-gray-300 text-sm leading-relaxed font-medium">
                        Kantor Desa Camplong II<br>
                        <span class="text-xs opacity-75">Kec. Fatuleu, Kab. Kupang, NTT</span>
                    </p>
                </div>
                
                <div class="flex items-center gap-3 group/item">
                    <div class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center group-hover/item:bg-orange-500 transition-colors duration-300">
                        <i class="fas fa-envelope text-orange-400 group-hover/item:text-white text-sm"></i>
                    </div>
                    <a href="mailto:desacamplong2@gmail.com" class="text-gray-300 text-sm font-medium hover:text-white transition-colors">
                        desacamplong2@gmail.com
                    </a>
                </div>
            </div>
        </div>

        {{-- Kolom 2: Layanan --}}
        <div>
            <h3 class="text-lg font-black uppercase tracking-tighter mb-6 flex items-center gap-2 italic">
                <span class="w-8 h-1 bg-orange-500 rounded-full"></span>
                Layanan Publik
            </h3>
            <ul class="space-y-3">
                @php
                    $links = [
                        'Pemerintah Desa' => route('pemdes'),
                        'Layanan Surat Online' => route('pengajuan.index'),
                        'Transparansi APBDes' => route('apbdesa.pendapatan')
                    ];
                @endphp
                @foreach($links as $label => $url)
                <li>
                    <a href="{{ $url }}" class="text-gray-400 hover:text-orange-400 text-sm font-bold flex items-center group transition-all duration-300">
                        <i class="fas fa-chevron-right text-[10px] mr-2 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                        {{ $label }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

        {{-- Kolom 3: Sosial Media --}}
        <div>
            <h3 class="text-lg font-black uppercase tracking-tighter mb-6 flex items-center gap-2 italic">
                <span class="w-8 h-1 bg-orange-500 rounded-full"></span>
                Media Sosial
            </h3>
            <p class="text-gray-400 text-xs mb-6 font-medium uppercase tracking-widest">Ikuti perkembangan desa kami:</p>
            <div class="flex gap-4">
                <a href="#" class="w-11 h-11 bg-white/5 border border-white/10 flex items-center justify-center rounded-2xl hover:bg-[#1877F2] hover:border-[#1877F2] hover:-translate-y-1 transition-all duration-300 shadow-lg group">
                    <i class="fab fa-facebook-f group-hover:scale-110 transition-transform"></i>
                </a>
                <a href="#" class="w-11 h-11 bg-white/5 border border-white/10 flex items-center justify-center rounded-2xl hover:bg-gradient-to-tr hover:from-[#f9ce34] hover:via-[#ee2a7b] hover:to-[#6228d7] hover:border-transparent hover:-translate-y-1 transition-all duration-300 shadow-lg group">
                    <i class="fab fa-instagram group-hover:scale-110 transition-transform"></i>
                </a>
                <a href="#" class="w-11 h-11 bg-white/5 border border-white/10 flex items-center justify-center rounded-2xl hover:bg-[#FF0000] hover:border-[#FF0000] hover:-translate-y-1 transition-all duration-300 shadow-lg group">
                    <i class="fab fa-youtube group-hover:scale-110 transition-transform"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Copyright --}}
    <div class="container mx-auto px-4 mt-16 pt-8 border-t border-white/5">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-center">
            <p class="text-gray-500 text-[10px] font-black uppercase tracking-widest">
                &copy; 2026 Pemerintah <span class="text-gray-400">Desa Camplong II</span>. All Rights Reserved.
            </p>

        </div>
    </div>
</footer>