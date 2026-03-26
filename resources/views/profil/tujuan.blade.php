@extends('profil.layout')

@section('profil_content')
<div class="animate-slide-in">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-blue-900 uppercase tracking-tighter">
            Tujuan & <span class="text-orange-500">Sasaran</span>
        </h2>
        <p class="text-gray-500 mt-2 font-medium">Arah kebijakan strategis dan target pencapaian kinerja BPAD Provinsi NTT.</p>
        <div class="w-20 h-1.5 bg-blue-900 mt-4 rounded-full"></div>
    </div>

    <div class="mb-16">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-10 h-10 bg-blue-900 text-white rounded-lg flex items-center justify-center shadow-lg">
                <i class="fas fa-bullseye"></i>
            </div>
            <h3 class="text-xl font-extrabold text-blue-900 uppercase tracking-tight">Tujuan Strategis</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="relative p-8 bg-white border border-gray-100 rounded-3xl shadow-sm hover:shadow-xl transition-all group overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-50 rounded-full group-hover:bg-blue-900 transition-colors duration-500 opacity-50 group-hover:opacity-10"></div>
                <span class="text-4xl font-black text-blue-100 group-hover:text-blue-900/10 transition-colors mb-4 block leading-none">01</span>
                <h4 class="text-blue-900 font-black text-sm uppercase mb-3 relative z-10">Optimalisasi Pendapatan</h4>
                <p class="text-gray-500 text-sm leading-relaxed relative z-10">Meningkatkan kemandirian keuangan daerah melalui intensifikasi dan ekstensifikasi sumber-sumber Pendapatan Asli Daerah (PAD).</p>
            </div>

            <div class="relative p-8 bg-white border border-gray-100 rounded-3xl shadow-sm hover:shadow-xl transition-all group overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-50 rounded-full group-hover:bg-orange-500 transition-colors duration-500 opacity-50 group-hover:opacity-10"></div>
                <span class="text-4xl font-black text-orange-100 group-hover:text-orange-500/10 transition-colors mb-4 block leading-none">02</span>
                <h4 class="text-blue-900 font-black text-sm uppercase mb-3 relative z-10">Akuntabilitas Aset</h4>
                <p class="text-gray-500 text-sm leading-relaxed relative z-10">Mewujudkan tata kelola Barang Milik Daerah (BMD) yang profesional, transparan, akuntabel, dan berdaya guna.</p>
            </div>
        </div>
    </div>

    <div class="bg-gray-900 rounded-[2.5rem] p-8 md:p-12 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-blue-600/10 rounded-full blur-3xl"></div>
        
        <div class="flex items-center gap-4 mb-10 relative z-10">
            <div class="w-10 h-10 bg-orange-500 text-white rounded-lg flex items-center justify-center shadow-lg">
                <i class="fas fa-check-double"></i>
            </div>
            <h3 class="text-xl font-extrabold text-white uppercase tracking-tight">Sasaran Kinerja</h3>
        </div>

        <div class="space-y-4 relative z-10">
            <div class="flex items-start gap-5 p-5 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 transition-all group">
                <div class="mt-1 flex-shrink-0 w-5 h-5 bg-orange-500 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fas fa-arrow-right text-[10px] text-white"></i>
                </div>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Meningkatnya prosentase <span class="text-white font-bold underline decoration-orange-500 underline-offset-4">Realisasi Penerimaan Pajak Daerah</span> sesuai target yang ditetapkan setiap tahun anggaran.
                </p>
            </div>

            <div class="flex items-start gap-5 p-5 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 transition-all group">
                <div class="mt-1 flex-shrink-0 w-5 h-5 bg-orange-500 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fas fa-arrow-right text-[10px] text-white"></i>
                </div>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Terwujudnya opini <span class="text-white font-bold underline decoration-orange-500 underline-offset-4">Wajar Tanpa Pengecualian (WTP)</span> dalam laporan keuangan pemerintah daerah khususnya pada sektor aset.
                </p>
            </div>

            <div class="flex items-start gap-5 p-5 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 transition-all group">
                <div class="mt-1 flex-shrink-0 w-5 h-5 bg-orange-500 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fas fa-arrow-right text-[10px] text-white"></i>
                </div>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Peningkatan jumlah <span class="text-white font-bold underline decoration-orange-500 underline-offset-4">Tanah Milik Pemprov yang Bersertifikat</span> untuk menjamin kepastian hukum kekayaan daerah.
                </p>
            </div>

            <div class="flex items-start gap-5 p-5 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 transition-all group">
                <div class="mt-1 flex-shrink-0 w-5 h-5 bg-orange-500 rounded-full flex items-center justify-center group-hover:scale-110 transition-transform">
                    <i class="fas fa-arrow-right text-[10px] text-white"></i>
                </div>
                <p class="text-gray-300 text-sm leading-relaxed">
                    Implementasi <span class="text-white font-bold underline decoration-orange-500 underline-offset-4">Digitalisasi Sistem Informasi Aset</span> yang terintegrasi di seluruh OPD Provinsi NTT.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection