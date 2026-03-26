@extends('profil.layout')

@section('profil_content')
<div class="animate-slide-in max-w-4xl mx-auto">
    {{-- HEADER SECTION --}}
    <div class="mb-12">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-12 h-1.5 bg-blue-900 rounded-full"></div>
            <div class="w-4 h-1.5 bg-orange-500 rounded-full"></div>
        </div>
        <h2 class="text-3xl md:text-4xl font-black text-blue-900 uppercase tracking-tighter">
            Perjalanan <span class="text-orange-500">Sejarah</span>
        </h2>
        <p class="text-gray-500 mt-3 font-medium text-sm md:text-base leading-relaxed">
            Rekam jejak dan evolusi pengelolaan aset serta pendapatan daerah Provinsi Nusa Tenggara Timur.
        </p>
    </div>

    {{-- INTRO QUOTE --}}
    <div class="prose max-w-none mb-16">
        <div class="relative p-8 bg-slate-50 border-l-8 border-blue-900 rounded-xl shadow-sm overflow-hidden">
            {{-- Decorative Background Icon --}}
            <i class="fas fa-quote-right absolute right-4 bottom-2 text-6xl text-gray-200/50"></i>
            
            <p class="relative z-10 italic text-gray-700 leading-relaxed text-lg font-medium">
                "Sejarah Badan Pendapatan dan Aset Daerah (BPAD) Provinsi Nusa Tenggara Timur adalah cermin dari semangat transformasi tata kelola pemerintahan yang transparan dan akuntabel di Bumi Flobamora."
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-10">
            <p class="text-gray-600 leading-relaxed text-justify text-sm md:text-base border-t border-gray-100 pt-4">
                Sejak berdirinya Provinsi Nusa Tenggara Timur pada tahun 1958, sistem pengelolaan keuangan dan barang daerah terus mengalami adaptasi seiring dengan perubahan regulasi nasional. Awalnya, fungsi pengelolaan aset dan pendapatan dikelola secara terpisah di bawah struktur Sekretariat Daerah dan Dinas Pendapatan Daerah.
            </p>
            <p class="text-gray-600 leading-relaxed text-justify text-sm md:text-base border-t border-gray-100 pt-4">
                Seiring dengan tuntutan otonomi daerah dan transparansi publik, pemerintah melakukan integrasi strategis untuk memastikan setiap aset yang dimiliki daerah dapat menjadi instrumen pendorong kesejahteraan masyarakat melalui optimalisasi pendapatan asli daerah yang terukur.
            </p>
        </div>
    </div>

    {{-- TIMELINE SECTION --}}
    <div class="relative pb-20">
        {{-- Central Line --}}
        <div class="absolute left-5 md:left-1/2 h-full w-0.5 bg-gradient-to-b from-blue-900 via-orange-500 to-gray-200 -translate-x-1/2 rounded-full opacity-30"></div>

        <div class="space-y-20">
            
            {{-- 1958 - 1970 --}}
            <div class="relative flex flex-col md:flex-row items-center group">
                <div class="flex flex-1 md:justify-end md:pr-16 order-2 md:order-1 w-full pl-14 md:pl-0">
                    <div class="bg-white p-7 rounded-2xl shadow-sm border border-gray-100 group-hover:shadow-xl group-hover:border-blue-100 transition-all duration-500 text-left md:text-right relative">
                        <span class="text-orange-500 font-black text-3xl tracking-tighter italic">1958 - 1970</span>
                        <h4 class="text-blue-900 font-extrabold uppercase text-sm mt-2 mb-3 tracking-widest">Era Pembentukan Wilayah</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Pasca pembentukan Provinsi NTT, pengelolaan barang daerah masih bersifat administratif di bawah kendali Biro Umum Sekretariat Daerah.</p>
                    </div>
                </div>
                <div class="absolute left-5 md:left-1/2 w-12 h-12 bg-blue-900 rounded-2xl border-4 border-white shadow-xl -translate-x-1/2 flex items-center justify-center z-20 order-1 md:order-2 group-hover:rotate-[15deg] transition-transform duration-500">
                    <i class="fas fa-landmark text-white text-sm"></i>
                </div>
                <div class="flex-1 hidden md:block order-3"></div>
            </div>

            {{-- 1974 - 2000 --}}
            <div class="relative flex flex-col md:flex-row items-center group">
                <div class="flex-1 hidden md:block"></div>
                <div class="absolute left-5 md:left-1/2 w-12 h-12 bg-orange-500 rounded-2xl border-4 border-white shadow-xl -translate-x-1/2 flex items-center justify-center z-20 group-hover:rotate-[-15deg] transition-transform duration-500">
                    <i class="fas fa-coins text-white text-sm"></i>
                </div>
                <div class="flex flex-1 md:justify-start md:pl-16 pl-14 w-full">
                    <div class="bg-white p-7 rounded-2xl shadow-sm border border-gray-100 group-hover:shadow-xl group-hover:border-orange-100 transition-all duration-500">
                        <span class="text-orange-500 font-black text-3xl tracking-tighter italic">1974 - 2000</span>
                        <h4 class="text-blue-900 font-extrabold uppercase text-sm mt-2 mb-3 tracking-widest">Lahirnya Dinas Pendapatan</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Pembentukan Dinas Pendapatan Daerah (Dipenda) untuk mengintensifkan sumber-sumber penerimaan daerah guna membiayai pembangunan provinsi.</p>
                    </div>
                </div>
            </div>

            {{-- 2001 - 2016 --}}
            <div class="relative flex flex-col md:flex-row items-center group">
                <div class="flex flex-1 md:justify-end md:pr-16 order-2 md:order-1 w-full pl-14 md:pl-0">
                    <div class="bg-white p-7 rounded-2xl shadow-sm border border-gray-100 group-hover:shadow-xl group-hover:border-blue-100 transition-all duration-500 text-left md:text-right relative">
                        <span class="text-orange-500 font-black text-3xl tracking-tighter italic">2001 - 2016</span>
                        <h4 class="text-blue-900 font-extrabold uppercase text-sm mt-2 mb-3 tracking-widest">Era Manajemen Aset Modern</h4>
                        <p class="text-gray-500 text-sm leading-relaxed">Pengelolaan aset mulai dikelola secara mandiri melalui Biro Perlengkapan/Aset, menyesuaikan dengan standar akuntansi pemerintah yang baru.</p>
                    </div>
                </div>
                <div class="absolute left-5 md:left-1/2 w-12 h-12 bg-blue-900 rounded-2xl border-4 border-white shadow-xl -translate-x-1/2 flex items-center justify-center z-20 order-1 md:order-2 group-hover:rotate-[15deg] transition-transform duration-500">
                    <i class="fas fa-file-contract text-white text-sm"></i>
                </div>
                <div class="flex-1 hidden md:block order-3"></div>
            </div>

            {{-- 2017 - Sekarang --}}
            <div class="relative flex flex-col md:flex-row items-center group">
                <div class="flex-1 hidden md:block"></div>
                <div class="absolute left-5 md:left-1/2 w-12 h-12 bg-orange-600 rounded-2xl border-4 border-white shadow-xl -translate-x-1/2 flex items-center justify-center z-20 group-hover:rotate-[-15deg] transition-transform duration-500">
                    <i class="fas fa-rocket text-white text-sm"></i>
                </div>
                <div class="flex flex-1 md:justify-start md:pl-16 pl-14 w-full">
                    <div class="bg-gradient-to-br from-blue-900 to-blue-950 p-8 rounded-2xl shadow-2xl border border-blue-800 transition-all scale-105 relative overflow-hidden group-hover:scale-110 duration-500">
                        {{-- Subtle background glow --}}
                        <div class="absolute top-0 right-0 w-32 h-32 bg-orange-500/10 blur-3xl rounded-full"></div>
                        
                        <span class="text-orange-400 font-black text-3xl tracking-tighter italic">2017 - Sekarang</span>
                        <h4 class="text-white font-extrabold uppercase text-sm mt-2 mb-3 tracking-widest">BPAD Provinsi NTT</h4>
                        <p class="text-blue-100 text-sm leading-relaxed opacity-90">Penggabungan fungsi Pendapatan dan Aset Daerah ke dalam satu wadah Badan, menciptakan sinergi maksimal dalam optimalisasi sumber daya daerah.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection