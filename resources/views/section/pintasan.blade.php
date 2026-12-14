<section class="py-10 lg:py-12 bg-white border-y border-slate-200">
    <div class="civic-container">
        <x-section-header
            eyebrow="Akses Cepat"
            title="Layanan & Direktori Desa"
            subtitle="Pilih layanan administrasi atau informasi publik yang ingin Anda akses."
        />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- Highlight Layanan Utama (Asimetri untuk hierarki visual R-14) --}}
            <a href="{{ route('pengajuan.index') }}"
                class="lg:col-span-4 rounded-2xl bg-civic-navy text-white p-6 sm:p-7 flex flex-col justify-between border border-slate-800 hover:bg-civic-navy-soft transition-colors group">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-lg bg-amber-500/15 border border-amber-400/30 px-2.5 py-1 text-xs font-semibold text-amber-300">
                        Layanan Utama
                    </span>
                    <h3 class="mt-4 text-xl font-bold text-white">Layanan Surat Online</h3>
                    <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                        Ajukan SKCK, SKTM, SKU, KTP/KK, dan Akta secara daring tanpa harus mengantre lama di kantor desa.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-sm font-semibold text-amber-400">
                    <span>Buka Layanan Mandiri</span>
                    <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1" aria-hidden="true"></i>
                </div>
            </a>

            {{-- Grid Direktori Pendukung --}}
            @php
                $shortcuts = [
                    ['route' => 'statistik.kependudukan', 'icon' => 'fa-chart-pie', 'title' => 'Data Kependudukan', 'desc' => 'Populasi, pendidikan & profesi'],
                    ['route' => 'pemdes', 'icon' => 'fa-users-cog', 'title' => 'Perangkat Desa', 'desc' => 'Profil & struktur jabatan'],
                    ['route' => 'profil.sejarah', 'icon' => 'fa-landmark', 'title' => 'Sejarah Desa', 'desc' => 'Asal-usul Camplong II'],
                    ['route' => 'peraturan.index', 'icon' => 'fa-gavel', 'title' => 'Produk Hukum', 'desc' => 'Peraturan & keputusan desa'],
                    ['route' => 'layanan.lapor', 'icon' => 'fa-bullhorn', 'title' => 'Aduan Warga', 'desc' => 'Sampaikan aspirasi & laporan'],
                    ['route' => 'galeri.index', 'icon' => 'fa-images', 'title' => 'Galeri Kegiatan', 'desc' => 'Dokumentasi desa'],
                    ['route' => 'profil.geografis', 'icon' => 'fa-map-marked-alt', 'title' => 'Peta & Wilayah', 'desc' => 'Batas & kondisi geografis'],
                    ['route' => 'statistik.bansos', 'icon' => 'fa-hand-holding-heart', 'title' => 'Data Bantuan', 'desc' => 'Informasi penerima manfaat'],
                ];
            @endphp

            <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3.5">
                @foreach($shortcuts as $item)
                    <a href="{{ route($item['route']) }}"
                        class="civic-card-interactive p-4 flex flex-col justify-between gap-3 group">
                        <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 group-hover:bg-blue-700 group-hover:text-white flex items-center justify-center transition-colors">
                            <i class="fas {{ $item['icon'] }} text-base" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-blue-700 transition-colors">{{ $item['title'] }}</h3>
                            <p class="mt-0.5 text-xs text-slate-500 leading-snug">{{ $item['desc'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
