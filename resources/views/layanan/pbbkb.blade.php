@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen pb-20">
    <div class="bg-gradient-to-r from-blue-900 to-indigo-800 pt-16 pb-24 px-4">
        <div class="max-w-5xl mx-auto text-center">
            <h1 class="text-3xl md:text-4xl font-black text-white mb-4 uppercase tracking-tight">Pajak Bahan Bakar Kendaraan Bermotor (PBB-KB)</h1>
            <p class="text-blue-100 text-lg max-w-2xl mx-auto font-light">Kontribusi Pajak atas Penggunaan Bahan Bakar untuk Pembangunan Daerah NTT.</p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 -mt-12">
        <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-gray-100">
            
            <div class="p-8 md:p-12">
                <div class="grid md:grid-cols-2 gap-8 mb-12">
                    <div class="bg-blue-50 p-8 rounded-3xl border border-blue-100">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="bg-blue-900 text-white p-3 rounded-2xl shadow-lg">
                                <i class="fas fa-gas-pump text-xl"></i>
                            </div>
                            <h2 class="text-xl font-bold text-gray-800">Apa itu PBB-KB?</h2>
                        </div>
                        <p class="text-gray-600 leading-relaxed text-sm">
                            <strong>PBB-KB</strong> adalah pajak atas penggunaan bahan bakar kendaraan bermotor. Bahan bakar yang dimaksud meliputi semua jenis bahan bakar cair atau gas yang digunakan untuk kendaraan bermotor.
                        </p>
                    </div>

                    <div class="bg-indigo-50 p-8 rounded-3xl border border-indigo-100 text-indigo-900">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="bg-indigo-600 text-white p-3 rounded-2xl shadow-lg">
                                <i class="fas fa-truck-pickup text-xl"></i>
                            </div>
                            <h2 class="text-xl font-bold text-gray-800">Objek Pajak</h2>
                        </div>
                        <p class="text-gray-600 leading-relaxed text-sm">
                            Objek PBB-KB adalah penyerahan Bahan Bakar Kendaraan Bermotor (BBKB) oleh produsen atau importir kepada penyalur dan/atau konsumen langsung.
                        </p>
                    </div>
                </div>

                <section class="mb-12 border-2 border-gray-50 p-8 rounded-3xl">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-3">
                        <span class="w-2 h-8 bg-orange-500 rounded-full"></span>
                        Subjek & Wajib Pajak
                    </h3>
                    <div class="grid md:grid-cols-2 gap-8">
                        <div>
                            <h4 class="font-bold text-blue-900 mb-2">Subjek Pajak</h4>
                            <p class="text-sm text-gray-600">Konsumen atau pengguna bahan bakar kendaraan bermotor.</p>
                        </div>
                        <div>
                            <h4 class="font-bold text-blue-900 mb-2">Wajib Pajak</h4>
                            <p class="text-sm text-gray-600">Produsen dan/atau Importir bahan bakar kendaraan bermotor yang menyerahkan BBKB kepada konsumen.</p>
                        </div>
                    </div>
                </section>

                <section class="mb-12">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-3">
                        <span class="w-2 h-8 bg-green-500 rounded-full"></span>
                        Besaran Tarif PBB-KB
                    </h3>
                    <div class="overflow-hidden rounded-2xl border border-gray-100 shadow-sm">
                        <table class="w-full text-left">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase">Jenis Penggunaan</th>
                                    <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase text-center">Tarif</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-700 font-semibold">Bahan Bakar Kendaraan Bermotor (Umum)</td>
                                    <td class="px-6 py-4 text-sm text-center font-bold text-blue-900">10%</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-700 font-semibold">Bahan Bakar Kendaraan Bermotor (Industri)</td>
                                    <td class="px-6 py-4 text-sm text-center font-bold text-blue-900">5%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-4 text-xs text-gray-400 italic font-medium">* Tarif dapat berubah sesuai dengan peraturan daerah yang berlaku.</p>
                </section>

                <section class="bg-gray-900 text-white p-8 md:p-12 rounded-[2.5rem] shadow-2xl">
                    <div class="flex flex-col md:flex-row gap-10 items-center">
                        <div class="flex-1">
                            <h3 class="text-2xl font-bold mb-6">Mekanisme Penyetoran</h3>
                            <div class="space-y-6">
                                <div class="flex gap-4">
                                    <div class="w-10 h-10 shrink-0 bg-blue-600 rounded-full flex items-center justify-center font-bold">1</div>
                                    <p class="text-sm text-gray-300">Wajib Pajak (Produsen/Importir) memungut pajak saat melakukan transaksi penyerahan BBKB.</p>
                                </div>
                                <div class="flex gap-4">
                                    <div class="w-10 h-10 shrink-0 bg-blue-600 rounded-full flex items-center justify-center font-bold">2</div>
                                    <p class="text-sm text-gray-300">Penyetoran dilakukan setiap bulan ke Kas Daerah Provinsi Nusa Tenggara Timur.</p>
                                </div>
                                <div class="flex gap-4">
                                    <div class="w-10 h-10 shrink-0 bg-blue-600 rounded-full flex items-center justify-center font-bold">3</div>
                                    <p class="text-sm text-gray-300">Pelaporan data volume bahan bakar dilakukan secara berkala melalui aplikasi SI-PBBKB.</p>
                                </div>
                            </div>
                        </div>
                        <div class="w-full md:w-1/3 text-center">
                            <i class="fas fa-file-signature text-8xl text-blue-500 opacity-20 mb-4 block"></i>
                            <p class="text-[10px] uppercase tracking-widest font-bold text-blue-400">Transparansi Pajak</p>
                            <p class="text-xs text-gray-400 mt-2">Pajak Anda untuk Pembangunan NTT</p>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
</div>
@endsection