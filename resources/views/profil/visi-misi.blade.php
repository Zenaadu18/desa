@extends('profil.layout') 
@section('no-hero')
@endsection

@section('profil_content')
<div class="animate-slide-in">
    {{-- HEADER SECTION --}}
    <div class="mb-10" data-aos="fade-up">
        <h2 class="text-3xl font-black text-blue-900 uppercase tracking-tighter">
            Visi & <span class="text-orange-500">Misi</span>
        </h2>
        <p class="text-gray-500 mt-2 font-medium italic">Pemerintah Desa Camplong II, Kec. Fatuleu</p>
        <div class="w-20 h-1.5 bg-blue-900 mt-4 rounded-full"></div>
    </div>

    {{-- VISI SECTION --}}
    <div class="bg-blue-900 p-8 md:p-12 rounded-3xl shadow-xl relative overflow-hidden mb-12" data-aos="zoom-in">
        <i class="fas fa-quote-right absolute top-6 right-8 text-white/10 text-8xl"></i>
        
        <span class="text-orange-400 font-bold tracking-[0.3em] uppercase text-xs mb-4 block">Visi Desa</span>
        <h3 class="text-white text-2xl md:text-3xl font-extrabold italic leading-relaxed relative z-10">
            "Mewujudkan Masyarakat Desa Camplong II secara menyeluruh yang Maju,
                Mandiri, Di Bidang Pertanian, Perkebunan, Peternakan, serta Sehat dan
                Sejahtera."
        </h3>
    </div>

    {{-- MISI SECTION --}}
    <div class="mb-6">
        <span class="text-blue-900 font-bold tracking-[0.3em] uppercase text-[10px] mb-8 block border-l-4 border-orange-500 pl-3">Misi Pembangunan Desa</span>
        
        <div class="grid grid-cols-1 gap-6">
            {{-- Misi 01 --}}
            <div class="group flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-orange-200 transition-all" data-aos="fade-up">
                <div class="shrink-0 w-14 h-14 bg-blue-50 text-blue-900 rounded-xl flex items-center justify-center text-xl font-black group-hover:bg-blue-900 group-hover:text-white transition-all shadow-inner">
                    01
                </div>
                <div>
                    <h4 class="text-blue-900 font-extrabold uppercase text-sm mb-2 italic">Reformasi Tata Kelola</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Mengoptimalkan kinerja Perangkat Desa secara maksimal sesuai tugas
                        pokok dan fungsi demi tercapainya pelayanan yang baik dan optimal bagi
                        masyarakat.</p>
                </div>
            </div>

            {{-- Misi 02 --}}
            <div class="group flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-orange-200 transition-all" data-aos="fade-up" data-aos-delay="100">
                <div class="shrink-0 w-14 h-14 bg-blue-50 text-blue-900 rounded-xl flex items-center justify-center text-xl font-black group-hover:bg-blue-900 group-hover:text-white transition-all shadow-inner">
                    02
                </div>
                <div>
                    <h4 class="text-blue-900 font-extrabold uppercase text-sm mb-2 italic">Ekonomi & Kemandirian</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Meningkatkan jumlah areal HMT (Hijauan Makanan Ternak), Jambu
                            Mente, dan Pertanian lahan kering.</p>
                </div>
            </div>

            {{-- Misi 03 --}}
            <div class="group flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-orange-200 transition-all" data-aos="fade-up" data-aos-delay="200">
                <div class="shrink-0 w-14 h-14 bg-blue-50 text-blue-900 rounded-xl flex items-center justify-center text-xl font-black group-hover:bg-blue-900 group-hover:text-white transition-all shadow-inner">
                    03
                </div>
                <div>
                    <h4 class="text-blue-900 font-extrabold uppercase text-sm mb-2 italic">Konservasi & Wisata</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Meningkatkan Sumber Daya Manusia, Memanfaatkan Sumber Daya
                        Alam dan Potensi Unggulan yang ada untuk mencapai kesejahteraan
                        masyarakat.</p>
                </div>
            </div>

            {{-- Misi 04 --}}
            <div class="group flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-orange-200 transition-all" data-aos="fade-up" data-aos-delay="300">
                <div class="shrink-0 w-14 h-14 bg-blue-50 text-blue-900 rounded-xl flex items-center justify-center text-xl font-black group-hover:bg-blue-900 group-hover:text-white transition-all shadow-inner">
                    04
                </div>
                <div>
                    <h4 class="text-blue-900 font-extrabold uppercase text-sm mb-2 italic">Perlindungan Sosial</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Meningkatkan kualitas kesehatan dan pendidikan masyarakat.</p>
                </div>
            </div>

            {{-- Misi 05 --}}
            <div class="group flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-orange-200 transition-all" data-aos="fade-up" data-aos-delay="300">
                <div class="shrink-0 w-14 h-14 bg-blue-50 text-blue-900 rounded-xl flex items-center justify-center text-xl font-black group-hover:bg-blue-900 group-hover:text-white transition-all shadow-inner">
                    05
                </div>
                <div>
                    <h4 class="text-blue-900 font-extrabold uppercase text-sm mb-2 italic">Pembangunan dan Kesejahteraan</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Meningkatkan kesejahteraan masyarakat Desa Camplong II dengan
                            melibatkan secara langsung masyarakat Desa Camplong II dan semua
                            komponen bentuk kegiatan pembangunan.</p>
                </div>
            </div>
            {{-- Misi 06 --}}
            <div class="group flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-orange-200 transition-all" data-aos="fade-up" data-aos-delay="400">
                <div class="shrink-0 w-14 h-14 bg-blue-50 text-blue-900 rounded-xl flex items-center justify-center text-xl font-black group-hover:bg-blue-900 group-hover:text-white transition-all shadow-inner">
                    06
                </div>
                <div>
                    <h4 class="text-blue-900 font-extrabold uppercase text-sm mb-2 italic">Transparansi</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Melaksanakan kegiatan pembangunan yang Jujur, Adil, Transparan dan
                            dapat di pertanggungjawabkan.</p>
                </div>
            </div>

            
        </div>
    </div>
</div>
@endsection