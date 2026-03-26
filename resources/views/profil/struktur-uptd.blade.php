@extends('profil.layout')

@section('profil_content')
<div class="animate-slide-in text-center">
    <div class="mb-12">
        <h2 class="text-3xl font-black text-blue-900 uppercase tracking-tighter">
            Struktur Organisasi <span class="text-orange-500">UPTD</span>
        </h2>
        <p class="text-gray-500 mt-2 font-medium italic underline underline-offset-4">Unit Pelaksana Teknis Daerah Pendapatan Wilayah Kab/Kota</p>
        <div class="w-20 h-1.5 bg-blue-900 mt-6 mx-auto rounded-full"></div>
    </div>

    <div class="relative max-w-5xl mx-auto py-10">
        
        <div class="flex justify-center mb-20 relative">
            <div class="p-6 bg-blue-900 text-white rounded-2xl shadow-xl w-72 border-4 border-white group hover:scale-105 transition-transform">
                <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-user-tie text-xl text-orange-400"></i>
                </div>
                <h4 class="font-black text-sm uppercase tracking-widest">Kepala UPTD</h4>
                <p class="text-[10px] text-blue-200 mt-1 uppercase italic font-bold">Pejabat Eselon III</p>
            </div>
            <div class="absolute top-full left-1/2 -translate-x-1/2 w-1 h-12 bg-gray-200"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative italic">
            <div class="absolute top-0 left-1/6 right-1/6 h-1 bg-gray-200 -translate-y-6 hidden md:block"></div>

            <div class="flex flex-col items-center gap-6">
                <div class="w-full p-5 bg-white border-2 border-blue-900 rounded-2xl shadow-sm hover:bg-blue-50 transition-colors">
                    <h4 class="font-black text-blue-900 text-[11px] uppercase leading-tight">Kepala Seksi<br>Tata Usaha</h4>
                </div>
                <div class="w-0.5 h-6 bg-gray-200"></div>
                <div class="w-full p-4 bg-gray-50 border border-dashed border-gray-300 rounded-xl space-y-2">
                    <div class="text-[10px] text-gray-500 font-bold uppercase"><i class="fas fa-users mr-2"></i>Staf / Pelaksana</div>
                    <p class="text-[9px] text-gray-400 leading-tight">Urusan Umum, Kepegawaian, Keuangan & Perlengkapan</p>
                </div>
            </div>

            <div class="flex flex-col items-center gap-6">
                <div class="w-full p-5 bg-white border-2 border-blue-900 rounded-2xl shadow-sm hover:bg-blue-50 transition-colors">
                    <h4 class="font-black text-blue-900 text-[11px] uppercase leading-tight">Kepala Seksi<br>Penetapan</h4>
                </div>
                <div class="w-0.5 h-6 bg-gray-200"></div>
                <div class="w-full p-4 bg-gray-50 border border-dashed border-gray-300 rounded-xl space-y-2">
                    <div class="text-[10px] text-gray-500 font-bold uppercase"><i class="fas fa-users mr-2"></i>Staf / Pelaksana</div>
                    <p class="text-[9px] text-gray-400 leading-tight">Penetapan Pajak Kendaraan, BBNKB, & Pendataan Objek</p>
                </div>
            </div>

            <div class="flex flex-col items-center gap-6">
                <div class="w-full p-5 bg-white border-2 border-blue-900 rounded-2xl shadow-sm hover:bg-blue-50 transition-colors">
                    <h4 class="font-black text-blue-900 text-[11px] uppercase leading-tight">Kepala Seksi<br>Verifikasi</h4>
                </div>
                <div class="w-0.5 h-6 bg-gray-200"></div>
                <div class="w-full p-4 bg-gray-50 border border-dashed border-gray-300 rounded-xl space-y-2">
                    <div class="text-[10px] text-gray-500 font-bold uppercase"><i class="fas fa-users mr-2"></i>Staf / Pelaksana</div>
                    <p class="text-[9px] text-gray-400 leading-tight">Verifikasi Berkas, Penagihan, & Dokumentasi Laporan</p>
                </div>
            </div>

        </div>

        <div class="mt-16 flex justify-center">
            <div class="px-8 py-3 bg-gray-900 text-white rounded-full text-[10px] font-bold uppercase tracking-[0.2em] shadow-lg">
                <i class="fas fa-user-check text-orange-400 mr-3"></i> Kelompok Jabatan Fungsional
            </div>
        </div>
    </div>

    <div class="mt-12 text-left bg-blue-50/50 p-6 rounded-3xl border border-blue-100 flex items-start gap-5">
        <div class="w-10 h-10 bg-blue-900 text-white rounded-full flex items-center justify-center shrink-0">
            <i class="fas fa-gavel text-xs"></i>
        </div>
        <p class="text-[11px] text-blue-900/70 leading-relaxed italic">
            Struktur ini berpedoman pada Tipologi UPTD Pendapatan Daerah di lingkungan Pemerintah Provinsi Nusa Tenggara Timur yang mengintegrasikan fungsi <strong>Administrasi (TU)</strong>, <strong>Perhitungan (Penetapan)</strong>, dan <strong>Validasi (Verifikasi)</strong> guna menjamin akuntabilitas penerimaan pajak daerah di setiap wilayah Samsat.
        </p>
    </div>
</div>
@endsection