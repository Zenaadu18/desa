{{-- Scenic Parallax Hill Silhouette --}}
<div id="desa-footer-hills" class="bg-white leading-none overflow-hidden" aria-hidden="true">
    <svg class="w-full h-14 sm:h-[74px] block" viewBox="0 0 1440 120" preserveAspectRatio="none">
        <path data-parallax-hill="0.18" fill="#cbe1e4" d="M0,74 C210,34 420,96 680,48 C930,6 1180,84 1440,38 L1440,120 L0,120 Z"/>
        <path data-parallax-hill="0.10" fill="#4a8d96" d="M0,88 C240,56 490,104 780,62 C1060,22 1260,88 1440,60 L1440,120 L0,120 Z"/>
        <path fill="#0a333a" d="M0,98 C300,72 560,112 870,82 C1120,58 1310,94 1440,78 L1440,120 L0,120 Z"/>
    </svg>
</div>

<footer class="bg-desa-900 text-[#eaf4f5]">
    <div class="civic-container py-9 sm:py-11">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_190px] gap-8 items-center">
            {{-- Siap Melayani --}}
            <div class="flex items-start gap-3.5">
                <span class="w-10 h-10 rounded-xl bg-white/10 text-desa-200 flex items-center justify-center shrink-0">
                    <i class="fas fa-users text-base" aria-hidden="true"></i>
                </span>
                <div>
                    <h3 class="font-display text-sm font-bold text-white mb-1">Siap Melayani</h3>
                    <p class="text-xs leading-relaxed text-[#d6eaec]">Kantor Desa Camplong II, Kec. Fatuleu, Kab. Kupang, NTT.</p>
                    <a href="mailto:desacamplong2@gmail.com" class="mt-1 inline-block text-xs text-desa-200 hover:text-white hover:underline">
                        desacamplong2@gmail.com
                    </a>
                </div>
            </div>

            {{-- Jam Layanan Kantor (diselaraskan ke pengumuman DB) --}}
            <div class="flex items-start gap-3.5">
                <span class="w-10 h-10 rounded-xl bg-white/10 text-desa-200 flex items-center justify-center shrink-0">
                    <i class="far fa-clock text-base" aria-hidden="true"></i>
                </span>
                <div>
                    <h3 class="font-display text-sm font-bold text-white mb-1">Jam Layanan Kantor</h3>
                    <p class="text-xs text-[#d6eaec] tabular-nums">Senin - Jumat: 08.00 - 16.00 WITA</p>
                    <p class="text-[11px] text-[#b8d6da] mt-1">Pengajuan daring tersedia setiap saat.</p>
                </div>
            </div>

            {{-- Tetap Terhubung --}}
            <div class="flex items-start gap-3.5">
                <span class="w-10 h-10 rounded-xl bg-white/10 text-desa-200 flex items-center justify-center shrink-0">
                    <i class="fas fa-bullhorn text-base" aria-hidden="true"></i>
                </span>
                <div>
                    <h3 class="font-display text-sm font-bold text-white mb-1">Tetap Terhubung</h3>
                    <ul class="space-y-1 text-xs text-[#d6eaec]">
                        <li><a href="{{ route('berita.index') }}" class="hover:text-white hover:underline">Berita &amp; Informasi Desa</a></li>
                        <li><a href="{{ route('apbdesa.infografis') }}" class="hover:text-white hover:underline">Transparansi APBDesa</a></li>
                        <li><a href="{{ route('layanan.lapor') }}" class="hover:text-white hover:underline">Pengaduan Masyarakat</a></li>
                    </ul>
                </div>
            </div>

            {{-- Mini Map Card --}}
            <a href="https://www.google.com/maps/dir/?api=1&destination=-10.02238876624313,123.92368075533834"
                target="_blank" rel="noopener noreferrer"
                class="flex flex-col items-center justify-center gap-1 rounded-2xl bg-white px-4 py-4 text-center text-desa-900 shadow-lg hover:-translate-y-0.5 transition-transform">
                <i class="fas fa-map-marker-alt text-2xl text-desa-700" aria-hidden="true"></i>
                <strong class="font-display text-xs font-bold">Lokasi Kantor</strong>
                <span class="text-[11px] text-desa-muted">Buka Google Maps</span>
            </a>
        </div>

        <div class="mt-8 pt-5 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#c5dde0]">
            <p>&copy; {{ date('Y') }} Pemerintah Desa Camplong II. Seluruh hak cipta dilindungi.</p>
            <p>Portal Informasi &amp; Pelayanan Publik Desa</p>
        </div>
    </div>
</footer>
