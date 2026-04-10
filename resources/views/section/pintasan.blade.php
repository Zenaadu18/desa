{{-- Pintasan Menu --}}
<section class="py-10 px-4 md:px-12 ">
    <div class="container mx-auto ">
        <div class="relative mb-10">

            {{-- TITLE CENTER --}}
            <div class="text-center">
                <h2 class="text-3xl font-black text-slate-800 tracking-tight uppercase italic">
                    Layanan Digital <span class="text-blue-600">Desa</span>
                </h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mt-2 rounded-full"></div>

            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

            <a href="{{ route('statistik.kependudukan') }}"
                class="group flex items-center bg-white border border-slate-200 p-2 rounded-2xl hover:border-blue-500 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-300">
                <div
                    class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-blue-50 rounded-xl group-hover:bg-blue-600 transition-colors duration-300">
                    <i class="fas fa-chart-pie text-2xl text-blue-600 group-hover:text-white"></i>
                </div>
                <div class="ml-4 overflow-hidden">
                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-blue-600 truncate">Data Wilayah</h4>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Populasi & Statistik
                    </p>
                </div>
            </a>

            <a href="{{ route('pengajuan.index') }}"
                class="group flex items-center bg-white border border-slate-200 p-2 rounded-2xl hover:border-orange-500 hover:shadow-2xl hover:shadow-orange-500/10 transition-all duration-300">
                <div
                    class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-orange-50 rounded-xl group-hover:bg-orange-500 transition-colors duration-300">
                    <i class="fas fa-laptop-code text-2xl text-orange-600 group-hover:text-white"></i>
                </div>
                <div class="ml-4">
                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-orange-600">Layanan Kependudukan</h4>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Pengajuan Online</p>
                </div>
            </a>

            <a href="{{ route('pemdes') }}"
                class="group flex items-center bg-white border border-slate-200 p-2 rounded-2xl hover:border-blue-600 hover:shadow-2xl hover:shadow-blue-600/10 transition-all duration-300">
                {{-- Ikon diganti ke Icon Orang-orang --}}
                <div
                    class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-blue-50 rounded-xl group-hover:bg-blue-600 transition-colors duration-300">
                    <i class="fas fa-users-cog text-2xl text-blue-600 group-hover:text-white"></i>
                </div>

                <div class="ml-4">
                    {{-- Judul dan Sub-teks yang relevan dengan Persons --}}
                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-blue-600 transition-colors">Perangkat
                        Desa</h4>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Profil & Jabatan</p>
                </div>
            </a>

            <a href="{{ route('profil.sejarah') }}"
                class="group flex items-center bg-white border border-slate-200 p-2 rounded-2xl hover:border-amber-500 hover:shadow-2xl hover:shadow-amber-500/10 transition-all duration-300">
                {{-- Ikon diganti ke History/Hourglass dengan nuansa Amber/Cokelat Klasik --}}
                <div
                    class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-amber-50 rounded-xl group-hover:bg-amber-500 transition-colors duration-300">
                    <i class="fas fa-history text-2xl text-amber-600 group-hover:text-white"></i>
                </div>
                <div class="ml-4">
                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-amber-600">Sejarah Desa</h4>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Asul-usul Camplong II
                    </p>
                </div>
            </a>

            <a href="{{ route('peraturan.index') }}"
                class="group flex items-center bg-white border border-slate-200 p-2 rounded-2xl hover:border-indigo-500 hover:shadow-2xl hover:shadow-indigo-500/10 transition-all duration-300">
                <div
                    class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-indigo-50 rounded-xl group-hover:bg-indigo-600 transition-colors duration-300">
                    <i class="fas fa-gavel text-2xl text-indigo-600 group-hover:text-white"></i>
                </div>
                <div class="ml-4">
                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-indigo-600">Produk Hukum</h4>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Peraturan Desa</p>
                </div>
            </a>


            <a href="{{ route('layanan.lapor') }}"
                class="group flex items-center bg-white border border-slate-200 p-2 rounded-2xl hover:border-pink-500 hover:shadow-2xl hover:shadow-pink-500/10 transition-all duration-300">
                <div
                    class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-pink-50 rounded-xl group-hover:bg-pink-500 transition-colors duration-300">
                    <i class="fas fa-bullhorn text-2xl text-pink-600 group-hover:text-white"></i>
                </div>
                <div class="ml-4">
                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-pink-600">Saran</h4>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Aduan Masyarakat</p>
                </div>
            </a>

            <a href="{{ route('galeri.index') }}"
                class="group flex items-center bg-white border border-slate-200 p-2 rounded-2xl hover:border-purple-500 hover:shadow-2xl hover:shadow-purple-500/10 transition-all duration-300">
                <div
                    class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-purple-50 rounded-xl group-hover:bg-purple-600 transition-colors duration-300">
                    <i class="fas fa-images text-2xl text-purple-600 group-hover:text-white"></i>
                </div>
                <div class="ml-4">
                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-purple-600">Galeri</h4>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Dokumentasi Desa</p>
                </div>
            </a>


            <a href="{{ route('profil.geografis') }}"
                class="group flex items-center bg-white border border-slate-200 p-2 rounded-2xl hover:border-sky-500 hover:shadow-2xl hover:shadow-sky-500/10 transition-all duration-300">
                <div
                    class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-sky-50 rounded-xl group-hover:bg-sky-600 transition-colors duration-300">
                    <i class="fas fa-map-marked-alt text-2xl text-sky-600 group-hover:text-white"></i>
                </div>
                <div class="ml-4">
                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-sky-600">Peta Desa</h4>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Wilayah Geografis</p>
                </div>
            </a>

            <a href="{{ route('statistik.bansos') }}"
                class="group flex items-center bg-white border border-slate-200 p-2 rounded-2xl hover:border-rose-500 hover:shadow-2xl hover:shadow-rose-500/10 transition-all duration-300">
                <div
                    class="w-16 h-16 flex-shrink-0 flex items-center justify-center bg-rose-50 rounded-xl group-hover:bg-rose-500 transition-colors duration-300">
                    <i class="fas fa-hand-holding-heart text-2xl text-rose-600 group-hover:text-white"></i>
                </div>
                <div class="ml-4">
                    <h4 class="text-sm font-bold text-slate-800 group-hover:text-rose-600">Bantuan</h4>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wider font-semibold">Penerima Manfaat</p>
                </div>
            </a>

        </div>
    </div>
</section>