<footer class="bg-civic-navy text-slate-300 border-t border-slate-800 mt-16">
    <div class="civic-container py-12 lg:py-14">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            {{-- Identitas & Alamat --}}
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('img/logo/logo.png') }}" width="36" height="42" class="h-10 w-auto object-contain" alt="Logo Desa Camplong II">
                    <div>
                        <h3 class="text-base font-bold text-white">Pemerintah Desa Camplong II</h3>
                        <p class="text-xs text-slate-400">Kec. Fatuleu, Kab. Kupang, NTT</p>
                    </div>
                </div>
                <div class="space-y-2.5 text-sm text-slate-300">
                    <p class="flex items-start gap-2.5">
                        <i class="fas fa-map-marker-alt text-amber-400 mt-1 shrink-0" aria-hidden="true"></i>
                        <span>Kantor Desa Camplong II, Kec. Fatuleu, Kabupaten Kupang, Nusa Tenggara Timur</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i class="fas fa-envelope text-amber-400 shrink-0" aria-hidden="true"></i>
                        <a href="mailto:desacamplong2@gmail.com" class="hover:text-white transition-colors">
                            desacamplong2@gmail.com
                        </a>
                    </p>
                </div>
            </div>

            {{-- Tautan Layanan Publik --}}
            <div>
                <h3 class="text-sm font-bold text-white mb-4">Layanan & Informasi</h3>
                <ul class="space-y-2.5 text-sm">
                    <li>
                        <a href="{{ route('pemdes') }}" class="hover:text-white transition-colors">Pemerintah Desa</a>
                    </li>
                    <li>
                        <a href="{{ route('layanan.daftar') }}" class="hover:text-white transition-colors">Layanan Surat Online</a>
                    </li>
                    <li>
                        <a href="{{ route('layanan.lapor') }}" class="hover:text-white transition-colors">Pengaduan Masyarakat</a>
                    </li>
                    <li>
                        <a href="{{ route('apbdesa.pendapatan') }}" class="hover:text-white transition-colors">Transparansi APBDesa</a>
                    </li>
                    <li>
                        <a href="{{ route('peraturan.index') }}" class="hover:text-white transition-colors">Produk Hukum Desa</a>
                    </li>
                </ul>
            </div>

            {{-- Jam Layanan Kantor --}}
            <div>
                <h3 class="text-sm font-bold text-white mb-4">Jam Operasional Kantor</h3>
                <div class="rounded-xl border border-slate-800 bg-slate-900/50 p-4 space-y-2 text-sm">
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-400">Senin - Kamis</span>
                        <span class="font-medium text-white tabular-nums">08.00 - 14.30 WITA</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-400">Jumat</span>
                        <span class="font-medium text-white tabular-nums">08.00 - 11.30 WITA</span>
                    </div>
                    <p class="pt-2 border-t border-slate-800 text-xs text-slate-400">
                        Pengajuan daring melalui Layanan Mandiri dapat diakses setiap saat.
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
            <p>&copy; {{ date('Y') }} Pemerintah Desa Camplong II. Seluruh hak cipta dilindungi.</p>
            <p>Portal Informasi & Pelayanan Publik Desa</p>
        </div>
    </div>
</footer>
