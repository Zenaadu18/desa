@extends('profil.layout')

@section('profil_content')
<div class="animate-slide-in">
    <div class="mb-10">
        <h2 class="text-3xl font-black text-blue-900 uppercase tracking-tighter">
            Tugas Pokok & <span class="text-orange-500">Fungsi</span>
        </h2>
        <p class="text-gray-500 mt-2 font-medium">Landasan operasional dan tanggung jawab konstitusional BPAD Provinsi NTT.</p>
        <div class="w-20 h-1.5 bg-blue-900 mt-4 rounded-full"></div>
    </div>

    <div class="flex flex-wrap gap-2 p-1 bg-gray-100 rounded-2xl mb-8">
        <button onclick="switchTab('tugas')" id="btn-tugas" class="flex-1 py-4 px-6 rounded-xl font-bold text-sm uppercase tracking-wider transition-all shadow-sm bg-blue-900 text-white">
            <i class="fas fa-thumbtack mr-2"></i> Tugas Pokok
        </button>
        <button onclick="switchTab('fungsi')" id="btn-fungsi" class="flex-1 py-4 px-6 rounded-xl font-bold text-sm uppercase tracking-wider transition-all text-gray-500 hover:text-blue-900">
            <i class="fas fa-cogs mr-2"></i> Fungsi Strategis
        </button>
    </div>

    <div id="content-tugas" class="tab-content block">
        <div class="bg-white border border-gray-100 rounded-3xl p-8 shadow-sm">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 bg-blue-50 text-blue-900 rounded-xl flex items-center justify-center text-xl shadow-inner">
                    <i class="fas fa-briefcase"></i>
                </div>
                <h3 class="text-xl font-black text-blue-900 uppercase">Tugas Pokok</h3>
            </div>
            
            <div class="prose max-w-none text-gray-600 leading-relaxed">
                <p class="mb-6 font-medium bg-blue-50 p-4 rounded-xl border-l-4 border-blue-900">
                    Badan Pendapatan dan Aset Daerah mempunyai tugas pokok membantu Gubernur dalam melaksanakan fungsi penunjang urusan pemerintahan yang menjadi kewenangan daerah di bidang **Keuangan** khususnya sektor **Pendapatan** dan **Pengelolaan Barang Milik Daerah**.
                </p>
                
                <h4 class="text-blue-900 font-bold mb-4 flex items-center">
                    <span class="w-2 h-2 bg-orange-500 rounded-full mr-3"></span> Cakupan Operasional:
                </h4>
                <ul class="grid grid-cols-1 md:grid-cols-2 gap-4 list-none p-0 text-sm">
                    <li class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-white hover:shadow-md transition-all border border-transparent hover:border-blue-100">
                        <i class="fas fa-check-circle text-blue-900 mr-3"></i> Penyusunan Kebijakan Teknis Pajak
                    </li>
                    <li class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-white hover:shadow-md transition-all border border-transparent hover:border-blue-100">
                        <i class="fas fa-check-circle text-blue-900 mr-3"></i> Koordinasi Pemungutan PAD
                    </li>
                    <li class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-white hover:shadow-md transition-all border border-transparent hover:border-blue-100">
                        <i class="fas fa-check-circle text-blue-900 mr-3"></i> Penatausahaan Aset Daerah
                    </li>
                    <li class="flex items-center p-4 bg-gray-50 rounded-xl hover:bg-white hover:shadow-md transition-all border border-transparent hover:border-blue-100">
                        <i class="fas fa-check-circle text-blue-900 mr-3"></i> Pengawasan & Evaluasi Aset
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div id="content-fungsi" class="tab-content hidden">
        <div class="space-y-4">
            <div class="flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:border-orange-500 transition-all">
                <span class="text-4xl font-black text-gray-100 group-hover:text-orange-500">01</span>
                <div>
                    <h4 class="text-blue-900 font-black text-sm uppercase mb-2">Fungsi Perencanaan</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Penyusunan rencana kerja dan program di bidang pendapatan daerah serta perencanaan kebutuhan pengadaan aset daerah secara terpadu.</p>
                </div>
            </div>

            <div class="flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:border-orange-500 transition-all">
                <span class="text-4xl font-black text-gray-100 group-hover:text-orange-500">02</span>
                <div>
                    <h4 class="text-blue-900 font-black text-sm uppercase mb-2">Fungsi Pelaksanaan Pajak</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">Penyelenggaraan pemungutan pajak kendaraan bermotor, bea balik nama, pajak bahan bakar, serta pajak air permukaan secara efektif.</p>
                </div>
            </div>

            <div class="flex gap-6 p-6 bg-white border border-gray-100 rounded-2xl shadow-sm hover:border-orange-500 transition-all">
                <span class="text-4xl font-black text-gray-100 group-hover:text-orange-500">03</span>
                <div>
                    <h4 class="text-blue-900 font-black text-sm uppercase mb-2">Fungsi Legalitas Aset</h4>
                    <p class="text-gray-500 text-sm leading-relaxed">Pengamanan aset baik secara administratif, fisik, maupun hukum (sertifikasi) guna melindungi kekayaan milik Pemerintah Provinsi NTT.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection