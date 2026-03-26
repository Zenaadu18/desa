@extends('layouts.app')

@section('content')
<div class="bg-gray-100 min-h-screen py-16 px-4">
    <div class="max-w-4xl mx-auto">
        
        <div class="mb-8">
            <h1 class="text-4xl font-black text-black">Info Nilai Jual Kendaraan Bermotor</h1>
            <p class="text-gray-700 mt-2 font-medium">Cari informasi nilai jual kendaraan bermotor (NJKB) dengan memilih jenis, model, merk, type dan tahun kendaraan</p>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border-2 border-gray-200 p-8 md:p-12 mb-8">
            <form action="#" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-sm font-black text-black mb-2">Jenis Kendaraan</label>
                    <select class="w-full bg-white border-2 border-gray-300 rounded-2xl px-6 py-4 text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all appearance-none cursor-pointer">
                        <option value="">- Jenis Kendaraan -</option>
                        <option value="sedan">Sedan</option>
                        <option value="minibus">Minibus</option>
                        <option value="sepeda-motor">Sepeda Motor</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-black text-black mb-2">Model Kendaraan</label>
                    <select class="w-full bg-white border-2 border-gray-300 rounded-2xl px-6 py-4 text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all appearance-none cursor-pointer">
                        <option value="">- Pilih Jenis dulu -</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-black text-black mb-2">Merk Kendaraan</label>
                    <select class="w-full bg-white border-2 border-gray-300 rounded-2xl px-6 py-4 text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all appearance-none cursor-pointer">
                        <option value="">- Pilih Model dulu -</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-black text-black mb-2">Type Kendaraan</label>
                    <select class="w-full bg-white border-2 border-gray-300 rounded-2xl px-6 py-4 text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all appearance-none cursor-pointer">
                        <option value="">- Pilih Merk dulu -</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-black text-black mb-2">Tahun Buat</label>
                    <select class="w-full bg-white border-2 border-gray-300 rounded-2xl px-6 py-4 text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all appearance-none cursor-pointer">
                        <option value="">- Pilih Type dulu -</option>
                    </select>
                </div>

                <div class="pt-4">
                    <label class="block text-sm font-black text-black mb-3">Verifikasi Keamanan</label>
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="bg-gray-50 border-2 border-gray-300 rounded-2xl px-6 py-3 flex items-center justify-center min-w-[160px] shadow-inner">
                            <span class="text-3xl font-black tracking-[0.5em] italic select-none">
                                <span class="text-black">V</span>
                                <span class="text-red-800">S</span>
                                <span class="text-green-800">X</span>
                                <span class="text-emerald-900">Y</span>
                            </span>
                        </div>
                        <button type="button" class="p-4 rounded-2xl bg-gray-200 text-black hover:bg-gray-300 border-2 border-gray-300 transition-all shadow-sm">
                            <i class="fas fa-sync-alt font-bold"></i>
                        </button>
                    </div>
                    <div class="mt-4">
                        <input type="text" 
                            placeholder="KODE CAPTCHA" 
                            class="w-full md:w-64 bg-white border-2 border-gray-300 rounded-2xl px-6 py-4 text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all placeholder:text-gray-400 uppercase">
                        <p class="text-xs text-gray-500 mt-2 italic flex items-center gap-1">
                            <i class="fas fa-info-circle"></i> Masukkan karakter yang terlihat pada gambar
                        </p>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-14 py-4 rounded-2xl font-black text-lg shadow-lg shadow-blue-200 transition-all active:scale-95">
                        Cari
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-blue-50 border-2 border-blue-100 rounded-3xl p-8 shadow-sm">
            <h5 class="flex items-center gap-3 text-blue-900 font-black mb-4 uppercase tracking-wider text-sm">
                <i class="fas fa-info-circle text-lg"></i> Informasi:
            </h5>
            <ul class="space-y-3 text-sm font-semibold text-blue-800 leading-relaxed">
                <li class="flex items-start gap-2">
                    <span class="mt-1.5 w-1.5 h-1.5 bg-blue-400 rounded-full shrink-0"></span>
                    Pilih jenis kendaraan terlebih dahulu untuk menampilkan opsi selanjutnya.
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1.5 w-1.5 h-1.5 bg-blue-400 rounded-full shrink-0"></span>
                    Model, merk, dan type kendaraan akan muncul sesuai jenis yang dipilih.
                </li>
                <li class="flex items-start gap-2">
                    <span class="mt-1.5 w-1.5 h-1.5 bg-blue-400 rounded-full shrink-0"></span>
                    Pastikan semua field sudah terisi sebelum melakukan pencarian.
                </li>
            </ul>
        </div>

    </div>
</div>
@endsection