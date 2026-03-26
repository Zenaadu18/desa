@extends('profil.layout')

@section('profil_content')
<div class="animate-slide-in">
    <div class="mb-12 text-center md:text-left">
        <h2 class="text-3xl font-black text-blue-900 uppercase tracking-tighter italic">
            Jenis-Jenis <span class="text-orange-500">Penerimaan Daerah</span>
        </h2>
    </div>

    <div class="mb-16">
        <div class="flex items-center gap-4 mb-8">
            <div class="w-10 h-10 bg-blue-900 text-white rounded-lg flex items-center justify-center shadow-lg">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <h3 class="text-xl font-extrabold text-blue-900 uppercase tracking-tight">Pajak Provinsi</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-8 bg-white border border-gray-100 rounded-3xl shadow-sm hover:shadow-xl transition-all group">
                <div class="flex justify-between items-start mb-4">
                    <i class="fas fa-car-side text-3xl text-blue-900/20 group-hover:text-blue-900 transition-colors"></i>
                    <span class="text-[10px] font-black bg-blue-50 text-blue-900 px-3 py-1 rounded-full uppercase italic">PKB</span>
                </div>
                <h4 class="text-blue-900 font-black text-sm uppercase mb-2">Pajak Kendaraan Bermotor</h4>
                <p class="text-gray-500 text-xs leading-relaxed">Pajak atas kepemilikan dan/atau penguasaan kendaraan bermotor yang terdaftar di wilayah NTT.</p>
            </div>

            <div class="p-8 bg-white border border-gray-100 rounded-3xl shadow-sm hover:shadow-xl transition-all group">
                <div class="flex justify-between items-start mb-4">
                    <i class="fas fa-exchange-alt text-3xl text-blue-900/20 group-hover:text-blue-900 transition-colors"></i>
                    <span class="text-[10px] font-black bg-blue-50 text-blue-900 px-3 py-1 rounded-full uppercase italic">BBNKB</span>
                </div>
                <h4 class="text-blue-900 font-black text-sm uppercase mb-2">Bea Balik Nama Kendaraan Bermotor</h4>
                <p class="text-gray-500 text-xs leading-relaxed">Pajak atas penyerahan hak milik kendaraan bermotor sebagai akibat perjanjian dua pihak atau perbuatan sepihak.</p>
            </div>

            <div class="p-8 bg-white border border-gray-100 rounded-3xl shadow-sm hover:shadow-xl transition-all group">
                <div class="flex justify-between items-start mb-4">
                    <i class="fas fa-water text-3xl text-blue-900/20 group-hover:text-blue-900 transition-colors"></i>
                    <span class="text-[10px] font-black bg-blue-50 text-blue-900 px-3 py-1 rounded-full uppercase italic">PAP</span>
                </div>
                <h4 class="text-blue-900 font-black text-sm uppercase mb-2">Pajak Air Permukaan</h4>
                <p class="text-gray-500 text-xs leading-relaxed">Pajak atas pengambilan dan/atau pemanfaatan air permukaan untuk kepentingan industri atau komersial.</p>
            </div>

            <div class="p-8 bg-white border border-gray-100 rounded-3xl shadow-sm hover:shadow-xl transition-all group">
                <div class="flex justify-between items-start mb-4">
                    <i class="fas fa-shovels text-3xl text-blue-900/20 group-hover:text-blue-900 transition-colors"></i>
                    <span class="text-[10px] font-black bg-blue-50 text-blue-900 px-3 py-1 rounded-full uppercase italic">PAB</span>
                </div>
                <h4 class="text-blue-900 font-black text-sm uppercase mb-2">Pajak Alat Berat</h4>
                <p class="text-gray-500 text-xs leading-relaxed">Pajak atas kepemilikan dan/atau penguasaan alat berat yang digunakan di wilayah Provinsi NTT.</p>
            </div>

            <div class="p-8 bg-orange-50 border border-orange-100 rounded-3xl shadow-sm hover:shadow-xl transition-all group md:col-span-2">
                <div class="flex justify-between items-start mb-4">
                    <i class="fas fa-mountain text-3xl text-orange-500/20 group-hover:text-orange-500 transition-colors"></i>
                    <span class="text-[10px] font-black bg-orange-500 text-white px-3 py-1 rounded-full uppercase italic">Regulasi Baru</span>
                </div>
                <h4 class="text-blue-900 font-black text-sm uppercase mb-2">Opsen Pajak MBLB (Mineral Bukan Logam & Batuan)</h4>
                <p class="text-gray-600 text-xs leading-relaxed italic">Sesuai UU No. 1 Tahun 2022, Provinsi mendapatkan Opsen (tambahan pajak dengan persentase tertentu) atas Pajak MBLB yang dipungut oleh Kabupaten/Kota guna penguatan fungsi pengawasan lingkungan.</p>
            </div>
        </div>
    </div>

    <div class="bg-blue-950 rounded-[3rem] p-8 md:p-12 relative overflow-hidden">
        <div class="flex items-center gap-4 mb-10 relative z-10">
            <div class="w-10 h-10 bg-orange-500 text-white rounded-lg flex items-center justify-center shadow-lg">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
            <h3 class="text-xl font-extrabold text-white uppercase tracking-tight">Retribusi Daerah (Penyederhanaan)</h3>
        </div>

        <div class="grid grid-cols-1 gap-4 relative z-10">
            <div class="flex items-center gap-6 p-6 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 transition-all">
                <div class="shrink-0 w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-white">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h5 class="text-orange-400 font-bold text-xs uppercase mb-1">Retribusi Jasa Umum</h5>
                    <p class="text-gray-300 text-xs leading-relaxed">Pelayanan kesehatan, pemakaian kekayaan daerah, dan jasa umum lainnya yang disediakan Pemprov NTT.</p>
                </div>
            </div>

            <div class="flex items-center gap-6 p-6 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 transition-all">
                <div class="shrink-0 w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-white">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <h5 class="text-orange-400 font-bold text-xs uppercase mb-1">Retribusi Jasa Usaha</h5>
                    <p class="text-gray-300 text-xs leading-relaxed">Pemanfaatan aset daerah (tanah/bangunan) oleh pihak ketiga, penjualan produksi usaha daerah, dan pemakaian laboratorium.</p>
                </div>
            </div>

            <div class="flex items-center gap-6 p-6 bg-white/5 border border-white/10 rounded-2xl hover:bg-white/10 transition-all">
                <div class="shrink-0 w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-white">
                    <i class="fas fa-file-signature"></i>
                </div>
                <div>
                    <h5 class="text-orange-400 font-bold text-xs uppercase mb-1">Retribusi Perizinan Tertentu</h5>
                    <p class="text-gray-300 text-xs leading-relaxed">Pemberian izin tertentu oleh Pemerintah Daerah kepada orang pribadi atau Badan yang ditujukan untuk pembinaan dan pengawasan.</p>
                </div>
            </div>
        </div>
        
        <i class="fas fa-coins absolute -right-10 -bottom-10 text-[15rem] text-white/5 rotate-12"></i>
    </div>
</div>
@endsection