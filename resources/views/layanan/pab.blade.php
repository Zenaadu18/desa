@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen pb-20">
    <div class="bg-gradient-to-br from-slate-900 to-slate-700 pt-16 pb-24 px-4 text-center">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl md:text-5xl font-black text-white mb-4 tracking-tight uppercase">Pajak Alat Berat (PAB)</h1>
            <p class="text-slate-300 text-lg font-light leading-relaxed">Optimalisasi Pendapatan Daerah melalui Sektor Konstruksi dan Pertambangan demi Infrastruktur NTT yang Berkualitas.</p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 -mt-12">
        <div class="bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-gray-100">
            
            <div class="p-8 md:p-14">
                <div class="flex flex-col md:flex-row gap-12 items-start mb-20">
                    <div class="flex-1">
                        <div class="inline-flex items-center gap-2 bg-amber-100 text-amber-700 px-4 py-1.5 rounded-full text-xs font-bold uppercase mb-6">
                            <i class="fas fa-exclamation-circle"></i> Regulasi Terbaru
                        </div>
                        <h2 class="text-3xl font-bold text-slate-800 mb-6">Apa itu Pajak Alat Berat?</h2>
                        <div class="space-y-4 text-gray-600 leading-relaxed text-justify">
                            <p>
                                Berdasarkan regulasi perpajakan terbaru, <strong>Pajak Alat Berat (PAB)</strong> merupakan pajak yang dikenakan atas kepemilikan dan/atau penguasaan alat berat. Sebelumnya, alat berat dikategorikan dalam Pajak Kendaraan Bermotor (PKB), namun kini berdiri sendiri sebagai bentuk simplifikasi dan optimalisasi pemungutan pajak daerah.
                            </p>
                            <p>
                                Alat berat yang dimaksud mencakup perangkat mekanis yang digunakan untuk memindahkan material, konstruksi, pertambangan, hingga kegiatan industri lainnya yang tidak secara umum digunakan di jalan raya publik.
                            </p>
                        </div>
                    </div>
                    <div class="w-full md:w-72 bg-slate-50 p-6 rounded-3xl border border-slate-100 shadow-inner">
                        <div class="text-center">
                            <i class="fas fa-hard-hat text-5xl text-amber-500 mb-4 block"></i>
                            <h4 class="font-bold text-slate-800 text-sm">Target Sektor</h4>
                            <div class="mt-4 space-y-2">
                                <span class="block px-3 py-1 bg-white rounded-lg text-xs font-semibold text-slate-600 shadow-sm italic">Konstruksi</span>
                                <span class="block px-3 py-1 bg-white rounded-lg text-xs font-semibold text-slate-600 shadow-sm italic">Pertambangan</span>
                                <span class="block px-3 py-1 bg-white rounded-lg text-xs font-semibold text-slate-600 shadow-sm italic">Perkebunan</span>
                                <span class="block px-3 py-1 bg-white rounded-lg text-xs font-semibold text-slate-600 shadow-sm italic">Kehutanan</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-8 mb-20">
                    <div class="p-6 border-2 border-gray-50 rounded-3xl hover:border-amber-200 transition-colors group">
                        <div class="w-12 h-12 bg-slate-100 text-slate-800 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-amber-500 group-hover:text-white transition-all">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h4 class="font-bold text-slate-800 mb-2">Objek Pajak</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Kepemilikan dan/atau penguasaan alat berat seperti Excavator, Bulldozer, Crane, dan sejenisnya.</p>
                    </div>

                    <div class="p-6 border-2 border-gray-50 rounded-3xl hover:border-amber-200 transition-colors group">
                        <div class="w-12 h-12 bg-slate-100 text-slate-800 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-amber-500 group-hover:text-white transition-all">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h4 class="font-bold text-slate-800 mb-2">Subjek Pajak</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Orang pribadi atau Badan yang memiliki dan/atau menguasai alat berat tersebut secara hukum.</p>
                    </div>

                    <div class="p-6 border-2 border-gray-50 rounded-3xl hover:border-amber-200 transition-colors group">
                        <div class="w-12 h-12 bg-slate-100 text-slate-800 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-amber-500 group-hover:text-white transition-all">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <h4 class="font-bold text-slate-800 mb-2">Tarif Pajak</h4>
                        <p class="text-xs text-gray-500 leading-relaxed">Ditetapkan sebesar <strong>0,2%</strong> (nol koma dua persen) dari nilai jual alat berat sesuai peraturan yang berlaku.</p>
                    </div>
                </div>

                <div class="bg-slate-900 rounded-[2rem] p-8 md:p-12 text-white">
                    <h3 class="text-2xl font-bold mb-10 flex items-center gap-3">
                        <span class="w-1.5 h-8 bg-amber-500 rounded-full"></span>
                        Prosedur Pendaftaran & Pembayaran
                    </h3>
                    
                    <div class="grid md:grid-cols-2 gap-12">
                        <div class="space-y-8">
                            <div class="flex gap-6">
                                <span class="text-4xl font-black text-slate-700">01</span>
                                <div>
                                    <h5 class="font-bold mb-2">Pendataan Lokasi</h5>
                                    <p class="text-sm text-slate-400">Petugas melakukan verifikasi lapangan terhadap unit alat berat yang beroperasi di wilayah NTT.</p>
                                </div>
                            </div>
                            <div class="flex gap-6">
                                <span class="text-4xl font-black text-slate-700">02</span>
                                <div>
                                    <h5 class="font-bold mb-2">Penerbitan SKPD</h5>
                                    <p class="text-sm text-slate-400">Penerbitan Surat Ketetapan Pajak Daerah berdasarkan hasil pendataan dan nilai jual alat berat.</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-slate-800/50 p-8 rounded-3xl border border-slate-700">
                            <h5 class="font-bold mb-4 flex items-center gap-2 text-amber-400 uppercase text-xs tracking-widest">
                                <i class="fas fa-file-alt"></i> Persyaratan Dokumen
                            </h5>
                            <ul class="text-sm text-slate-300 space-y-3">
                                <li class="flex items-center gap-2"><i class="fas fa-check text-xs text-amber-500"></i> Faktur Pembelian / Bukti Kepemilikan</li>
                                <li class="flex items-center gap-2"><i class="fas fa-check text-xs text-amber-500"></i> Identitas Pemilik (KTP/NIB Perusahaan)</li>
                                <li class="flex items-center gap-2"><i class="fas fa-check text-xs text-amber-500"></i> Foto Unit & Spesifikasi Teknis</li>
                                <li class="flex items-center gap-2"><i class="fas fa-check text-xs text-amber-500"></i> Surat Domisili Operasional</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="mt-12 text-center">
                    <p class="text-sm text-gray-400 italic">"Pajak Anda mendanai pemeliharaan jalan dan jembatan yang dilalui oleh armada industri kita."</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection