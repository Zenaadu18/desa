@extends('profil.layout') @section('profil_content')
<div class="animate-slide-in">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-blue-900 uppercase tracking-tighter">
            Visi & <span class="text-orange-500">Misi</span>
        </h2>
        <p class="text-gray-500 mt-2 font-medium">Visi dan Misi Pemerintah Provinsi Nusa Tenggara Timur</p>
        <div class="w-20 h-1.5 bg-blue-900 mt-4 rounded-full"></div>
    </div>

    <div class="bg-blue-900 p-8 md:p-12 rounded-3xl shadow-xl relative overflow-hidden mb-12">
        <i class="fas fa-quote-right absolute top-6 right-8 text-white/10 text-8xl"></i>
        
        <span class="text-orange-400 font-bold tracking-[0.3em] uppercase text-xs mb-4 block">Visi Utama</span>
        <h3 class="text-white text-2xl md:text-3xl font-extrabold italic leading-relaxed relative z-10">
            "Nusa Tenggara Timur Bangkit Menuju Masyarakat Sejahtera dalam Bingkai Negara Kesatuan Republik Indonesia."
        </h3>
    </div>

    <div class="mb-6">
        <span class="text-blue-900 font-bold tracking-[0.3em] uppercase text-xs mb-8 block">Misi Pembangunan</span>
        
        <div class="grid grid-cols-1 gap-6">
            <div class="group flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-orange-200 transition-all">
                <div class="shrink-0 w-14 h-14 bg-blue-50 text-blue-900 rounded-xl flex items-center justify-center text-xl font-black group-hover:bg-blue-900 group-hover:text-white transition-all">
                    01
                </div>
                <div>
                    <h4 class="text-blue-900 font-extrabold uppercase text-sm mb-2">Peningkatan SDM</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Meningkatkan kualitas sumber daya manusia yang berdaya saing melalui penguatan layanan pendidikan dan kesehatan.</p>
                </div>
            </div>

            <div class="group flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-orange-200 transition-all">
                <div class="shrink-0 w-14 h-14 bg-blue-50 text-blue-900 rounded-xl flex items-center justify-center text-xl font-black group-hover:bg-blue-900 group-hover:text-white transition-all">
                    02
                </div>
                <div>
                    <h4 class="text-blue-900 font-extrabold uppercase text-sm mb-2">Ekonomi Inklusif</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Mewujudkan pertumbuhan ekonomi yang inklusif dan berkelanjutan berbasis potensi lokal (Pertanian, Peternakan, Pariwisata).</p>
                </div>
            </div>

            <div class="group flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-orange-200 transition-all">
                <div class="shrink-0 w-14 h-14 bg-blue-50 text-blue-900 rounded-xl flex items-center justify-center text-xl font-black group-hover:bg-blue-900 group-hover:text-white transition-all">
                    03
                </div>
                <div>
                    <h4 class="text-blue-900 font-extrabold uppercase text-sm mb-2">Infrastruktur Strategis</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Mempercepat pembangunan infrastruktur strategis dan konektivitas antar wilayah di Kepulauan NTT.</p>
                </div>
            </div>

            <div class="group flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-orange-200 transition-all">
                <div class="shrink-0 w-14 h-14 bg-blue-50 text-blue-900 rounded-xl flex items-center justify-center text-xl font-black group-hover:bg-blue-900 group-hover:text-white transition-all">
                    04
                </div>
                <div>
                    <h4 class="text-blue-900 font-extrabold uppercase text-sm mb-2">Tata Kelola Pemerintahan</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Meningkatkan tata kelola pemerintahan yang bersih, transparan, dan inovatif (Clean & Good Governance).</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection