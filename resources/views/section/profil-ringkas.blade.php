<section id="profil-wilayah" class="relative bg-desa-50 border-y border-desa-100 py-14 sm:py-16 overflow-hidden">
    <div class="desa-dot-wash absolute -right-12 -top-10 w-72 h-72 rounded-full opacity-70 pointer-events-none" aria-hidden="true"></div>
    <div class="desa-dot-wash absolute left-[38%] -bottom-24 w-64 h-64 rounded-full opacity-60 pointer-events-none" aria-hidden="true"></div>

    <div class="civic-container relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center"
        x-data="{ tab: 'sejarah' }">
        {{-- Left Column: Heading, Tabs & Metrics --}}
        <div class="lg:col-span-5" data-reveal="right">
            <h2 class="font-display text-2xl sm:text-4xl font-extrabold tracking-tight text-desa-950 leading-[1.12]">
                Kenali Wilayah<br>Camplong II
            </h2>
            <div class="w-14 h-1 rounded-full bg-desa-700 my-4" aria-hidden="true"></div>
            <p class="text-sm leading-relaxed text-desa-body max-w-md">
                Desa Camplong II terletak di Kecamatan Fatuleu, Kabupaten Kupang, Nusa Tenggara Timur. Nama desa berasal dari pohon <strong class="text-desa-950">Sanaplog</strong> dan berkembang menjadi wilayah dengan <strong class="text-desa-950">6 Dusun, 11 RW, dan 22 RT</strong>.
            </p>

            <div class="flex flex-wrap gap-2 mt-5" role="tablist" aria-label="Ringkasan Profil Desa">
                <button type="button" role="tab" :aria-selected="(tab === 'sejarah').toString()" @click="tab = 'sejarah'"
                    class="min-h-[38px] rounded-full px-4 font-display text-xs font-bold border transition-colors"
                    :class="tab === 'sejarah' ? 'bg-desa-800 border-desa-800 text-white' : 'bg-white border-desa-line text-desa-body hover:border-desa-700'">
                    Sejarah
                </button>
                <button type="button" role="tab" :aria-selected="(tab === 'visi').toString()" @click="tab = 'visi'"
                    class="min-h-[38px] rounded-full px-4 font-display text-xs font-bold border transition-colors"
                    :class="tab === 'visi' ? 'bg-desa-800 border-desa-800 text-white' : 'bg-white border-desa-line text-desa-body hover:border-desa-700'">
                    Visi &amp; Misi
                </button>
                <button type="button" role="tab" :aria-selected="(tab === 'geografis').toString()" @click="tab = 'geografis'"
                    class="min-h-[38px] rounded-full px-4 font-display text-xs font-bold border transition-colors"
                    :class="tab === 'geografis' ? 'bg-desa-800 border-desa-800 text-white' : 'bg-white border-desa-line text-desa-body hover:border-desa-700'">
                    Geografis
                </button>
                <button type="button" role="tab" :aria-selected="(tab === 'potensi').toString()" @click="tab = 'potensi'"
                    class="min-h-[38px] rounded-full px-4 font-display text-xs font-bold border transition-colors"
                    :class="tab === 'potensi' ? 'bg-desa-800 border-desa-800 text-white' : 'bg-white border-desa-line text-desa-body hover:border-desa-700'">
                    Potensi
                </button>
            </div>

            <div class="mt-6 pt-5 border-t border-desa-line flex flex-wrap gap-6 text-xs text-desa-muted">
                <div>
                    <strong class="block font-display text-base font-extrabold text-desa-900 tabular-nums">11.625 Km&sup2;</strong>
                    <span>Luas Wilayah</span>
                </div>
                <div>
                    <strong class="block font-display text-base font-extrabold text-desa-900 tabular-nums">6 Dusun</strong>
                    <span>11 RW &middot; 22 RT</span>
                </div>
                <div>
                    <strong class="block font-display text-base font-extrabold text-desa-900 tabular-nums">921 KK</strong>
                    <span>Kepala Keluarga</span>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-2.5">
                <a href="#map-section" class="civic-btn-primary text-xs uppercase tracking-wide">
                    Lihat Peta &amp; Lokasi
                </a>
                <a href="{{ route('profil.sejarah') }}" class="civic-btn-secondary text-xs">
                    Profil Lengkap
                </a>
            </div>
        </div>

        {{-- Right Column: Tabbed Editorial Card --}}
        <div class="lg:col-span-7" data-reveal="left" style="--reveal-delay: 80ms">
            <div class="rounded-2xl border border-desa-line bg-white p-6 sm:p-7 shadow-md min-h-[330px] flex flex-col justify-between">
                {{-- Tab: Sejarah --}}
                <div x-show="tab === 'sejarah'" x-cloak>
                    <h3 class="font-display text-lg font-extrabold text-desa-950 mb-3">Jejak Sejarah Desa Camplong II</h3>
                    <p class="text-sm text-desa-body leading-relaxed mb-3">
                        Nama <strong class="text-desa-950">Desa Camplong II</strong> berasal dari nama pohon dalam bahasa daerah <strong class="text-desa-950">"Sanaplog"</strong>. Tradisi lisan tokoh adat menyapa sesama dengan panggilan <em>"Sanaploba muhe o"</em>, yang seiring waktu dikenal luas menjadi <strong class="text-desa-950">Camplong</strong>.
                    </p>
                    <p class="text-sm text-desa-body leading-relaxed">
                        Pada 1947 wilayah ini berada di bawah <strong class="text-desa-950">Kefetoran Manbait</strong>, lalu resmi ditetapkan sebagai Desa Gaya Baru melalui Keputusan Gubernur KDH Swatantra Tingkat I NTT tanggal 4 November 1967. Saat ini dipimpin oleh <strong class="text-desa-950">Melianus I. Faot</strong> (periode 2023-2028).
                    </p>
                    <ul class="mt-5 pt-4 border-t border-desa-100 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        <li>
                            <strong class="block font-mono text-sm font-bold text-desa-700 tabular-nums">1947</strong>
                            <span class="text-desa-muted">Masa Kefetoran Manbait &amp; pemekaran awal.</span>
                        </li>
                        <li>
                            <strong class="block font-mono text-sm font-bold text-desa-700 tabular-nums">1962</strong>
                            <span class="text-desa-muted">Pembentukan Kec. Fatuleu (SK Gub. NTT Pem. 66/1/2).</span>
                        </li>
                        <li>
                            <strong class="block font-mono text-sm font-bold text-desa-700 tabular-nums">1967</strong>
                            <span class="text-desa-muted">Penetapan resmi Desa Gaya Baru (4 Nov 1967).</span>
                        </li>
                    </ul>
                </div>

                {{-- Tab: Visi & Misi --}}
                <div x-show="tab === 'visi'" x-cloak>
                    <blockquote class="rounded-xl bg-desa-900 text-white p-4 sm:p-5 font-display text-sm sm:text-base font-bold leading-snug mb-4">
                        "Mewujudkan Masyarakat Desa Camplong II secara menyeluruh yang Maju, Mandiri, di Bidang Pertanian, Perkebunan, Peternakan, serta Sehat dan Sejahtera."
                    </blockquote>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                        <div class="rounded-lg bg-desa-50 border border-desa-100 p-3">
                            <strong class="text-desa-900 block">01. Reformasi Tata Kelola</strong>
                            <span class="text-desa-muted">Kinerja perangkat cepat &amp; akuntabel.</span>
                        </div>
                        <div class="rounded-lg bg-desa-50 border border-desa-100 p-3">
                            <strong class="text-desa-900 block">02. Ekonomi &amp; Kemandirian</strong>
                            <span class="text-desa-muted">Areal HMT, jambu mente &amp; lahan kering.</span>
                        </div>
                        <div class="rounded-lg bg-desa-50 border border-desa-100 p-3">
                            <strong class="text-desa-900 block">03. Konservasi &amp; Alam</strong>
                            <span class="text-desa-muted">Potensi alam &amp; destinasi unggulan desa.</span>
                        </div>
                        <div class="rounded-lg bg-desa-50 border border-desa-100 p-3">
                            <strong class="text-desa-900 block">04. Perlindungan Sosial</strong>
                            <span class="text-desa-muted">Akses kesehatan &amp; pendidikan merata.</span>
                        </div>
                        <div class="rounded-lg bg-desa-50 border border-desa-100 p-3">
                            <strong class="text-desa-900 block">05. Partisipatif</strong>
                            <span class="text-desa-muted">Melibatkan seluruh komponen warga.</span>
                        </div>
                        <div class="rounded-lg bg-desa-50 border border-desa-100 p-3">
                            <strong class="text-desa-900 block">06. Transparansi Anggaran</strong>
                            <span class="text-desa-muted">Jujur, adil, transparan &amp; akuntabel.</span>
                        </div>
                    </div>
                </div>

                {{-- Tab: Geografis --}}
                <div x-show="tab === 'geografis'" x-cloak>
                    <h3 class="font-display text-lg font-extrabold text-desa-950 mb-3">Batas Administrasi &amp; Topografi</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs mb-4">
                        <div class="rounded-lg bg-desa-50 border border-desa-100 p-3">
                            <strong class="block font-display text-[11px] uppercase text-desa-700">Utara</strong>
                            <span class="text-desa-body">Desa Ekateta (Kec. Fatuleu)</span>
                        </div>
                        <div class="rounded-lg bg-desa-50 border border-desa-100 p-3">
                            <strong class="block font-display text-[11px] uppercase text-desa-700">Selatan</strong>
                            <span class="text-desa-body">Kel. Camplong I dan Desa Kuimasi</span>
                        </div>
                        <div class="rounded-lg bg-desa-50 border border-desa-100 p-3">
                            <strong class="block font-display text-[11px] uppercase text-desa-700">Timur</strong>
                            <span class="text-desa-body">Desa Sillu dan Desa Oesusu</span>
                        </div>
                        <div class="rounded-lg bg-desa-50 border border-desa-100 p-3">
                            <strong class="block font-display text-[11px] uppercase text-desa-700">Barat</strong>
                            <span class="text-desa-body">Desa Tolnaku dan Kec. Kupang Timur</span>
                        </div>
                    </div>
                    <div class="space-y-2.5 pt-3 border-t border-desa-100 text-xs">
                        <div>
                            <div class="flex justify-between font-semibold text-desa-body mb-1">
                                <span>Tanah Datar sampai Berombak</span><span class="tabular-nums">30%</span>
                            </div>
                            <div class="h-2 rounded-full bg-desa-100 overflow-hidden"><div class="h-full bg-desa-warm rounded-full" style="width:30%"></div></div>
                        </div>
                        <div>
                            <div class="flex justify-between font-semibold text-desa-body mb-1">
                                <span>Berombak sampai Berbukit</span><span class="tabular-nums">45%</span>
                            </div>
                            <div class="h-2 rounded-full bg-desa-100 overflow-hidden"><div class="h-full bg-desa-700 rounded-full" style="width:45%"></div></div>
                        </div>
                        <div>
                            <div class="flex justify-between font-semibold text-desa-body mb-1">
                                <span>Berbukit sampai Bergunung</span><span class="tabular-nums">25%</span>
                            </div>
                            <div class="h-2 rounded-full bg-desa-100 overflow-hidden"><div class="h-full bg-desa-sage rounded-full" style="width:25%"></div></div>
                        </div>
                        <p class="text-[11px] text-desa-muted pt-1">Suhu harian: <strong>26&deg;C s.d. 31&deg;C</strong> &middot; Musim hujan: <strong>Juli s.d. Oktober</strong></p>
                    </div>
                </div>

                {{-- Tab: Potensi --}}
                <div x-show="tab === 'potensi'" x-cloak>
                    <h3 class="font-display text-lg font-extrabold text-desa-950 mb-3">Potensi Unggulan Desa</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div class="rounded-xl bg-desa-50 border border-desa-100 p-3.5">
                            <strong class="block font-display text-sm text-desa-900 mb-1">TWA Camplong</strong>
                            <p class="text-desa-muted leading-relaxed">Kawasan konservasi hutan, kolam pemandian alami, dan gua bersejarah di jalur Lintas Timor.</p>
                        </div>
                        <div class="rounded-xl bg-desa-50 border border-desa-100 p-3.5">
                            <strong class="block font-display text-sm text-desa-900 mb-1">Hortikultura &amp; Perkebunan</strong>
                            <p class="text-desa-muted leading-relaxed">Komoditas utama jagung, jambu mente, kelapa, dan aneka sayuran segar.</p>
                        </div>
                        <div class="rounded-xl bg-desa-50 border border-desa-100 p-3.5">
                            <strong class="block font-display text-sm text-desa-900 mb-1">Sentra Ternak Fatuleu</strong>
                            <p class="text-desa-muted leading-relaxed">Budidaya sapi Timor dan kambing didukung pengembangan Hijauan Makanan Ternak (HMT).</p>
                        </div>
                        <div class="rounded-xl bg-desa-50 border border-desa-100 p-3.5">
                            <strong class="block font-display text-sm text-desa-900 mb-1">BUMDes &amp; Pasar Desa</strong>
                            <p class="text-desa-muted leading-relaxed">Pengelolaan pasar desa, layanan simpan pinjam, dan pemasaran produk usaha lokal warga.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

