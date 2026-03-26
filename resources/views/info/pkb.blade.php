@extends('layouts.app')

@section('content')

<style>
    .animate-fade-in-up {
        animation: fadeInUp 0.5s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
<div class="bg-gray-100 min-h-screen py-16 px-4">
    <div class="max-w-4xl mx-auto">

        <div class="mb-8">
            <h1 class="text-4xl font-black text-black">Info Pajak Kendaraan Bermotor</h1>
            <p class="text-gray-700 mt-2 font-medium">Cek status pajak kendaraan Anda (PKB) secara online</p>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border-2 border-gray-200 p-8 md:p-12">
            <form action="{{ route('pkb.cek') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                    <div>
                        <label class="block text-sm font-black text-black uppercase tracking-wider mb-3">Nomor
                            Polisi</label>
                        {{-- Tambahkan name="nopol" --}}
                        <input type="text" name="nopol" required placeholder="Contoh: DH 1234 AA"
                            class="w-full bg-white border-2 border-gray-300 rounded-2xl px-6 py-4 text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all placeholder:text-gray-400 uppercase">
                    </div>

                    <div>
                        <label class="block text-sm font-black text-black uppercase tracking-wider mb-3">No Rangka (5
                            Digit Terakhir)</label>
                        {{-- Tambahkan name="rangka" --}}
                        <input type="text" name="rangka" required maxlength="5" placeholder="12345"
                            class="w-full bg-white border-2 border-gray-300 rounded-2xl px-6 py-4 text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all placeholder:text-gray-400">
                    </div>
                </div>

                <div class="mb-10">
                    <label class="block text-sm font-black text-black uppercase tracking-wider mb-3">Verifikasi
                        Keamanan</label>
                    <div class="flex flex-col md:flex-row items-center gap-4">
                        <div class="flex items-center gap-3 w-full md:w-auto">
                            <div
                                class="bg-gray-50 rounded-2xl px-6 py-3 border-2 border-gray-300 flex items-center justify-center min-w-[150px] shadow-inner">
                                <span class="text-2xl font-black tracking-widest italic select-none">
                                    <span class="text-green-800">B</span>
                                    <span class="text-red-800">7</span>
                                    <span class="text-blue-900 ml-2">C</span>
                                    <span class="text-black">L</span>
                                </span>
                            </div>
                            <button type="button"
                                class="p-4 rounded-2xl bg-gray-200 text-black hover:bg-gray-300 border-2 border-gray-300 transition-all">
                                <i class="fas fa-sync-alt font-bold"></i>
                            </button>
                        </div>

                        <input type="text" placeholder="MASUKKAN KODE"
                            class="w-full md:flex-1 bg-white border-2 border-gray-300 rounded-2xl px-6 py-4 text-black font-bold focus:ring-4 focus:ring-blue-100 focus:border-blue-600 transition-all placeholder:text-gray-400 uppercase">
                    </div>
                </div>

                <div class="flex justify-start">
                    <button type="submit"
                        class="w-full md:w-auto bg-blue-700 hover:bg-blue-800 text-white px-12 py-4 rounded-2xl font-black text-lg flex items-center justify-center gap-3 shadow-lg shadow-blue-200 transition-all active:scale-95">
                        <i class="fas fa-search"></i>
                        Cari Data Kendaraan
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-8 px-2">
            <div class="flex items-start gap-3 text-black font-semibold text-sm">
                <i class="fas fa-info-circle mt-1 text-blue-700"></i>
                <p>Data yang ditampilkan adalah data real-time dari database Samsat NTT. Pastikan data input sudah
                    benar.</p>
            </div>
        </div>

    </div>
</div>
@if(isset($sudahCek) && $sudahCek)
<div class="mt-12 animate-fade-in-up">
    <h2 class="text-2xl font-black mb-6">Hasil Penelusuran</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Kartu Bayar di Kantor (DTD) --}}
        <div class="bg-white rounded-3xl p-8 border-2 border-gray-200 shadow-sm">
            <p class="text-sm font-bold text-gray-500 uppercase">Estimasi Bayar di Samsat (DTD)</p>
            <h3 class="text-3xl font-black text-black mt-2">
                Rp {{ number_format($data['total_bayar'] ?? 0, 0, ',', '.') }}
            </h3>
            <hr class="my-4 border-dashed border-gray-300">
            <div class="space-y-2 text-sm font-medium">
                <div class="flex justify-between"><span>PKB:</span> <span>Rp {{ number_format($data['pkb'] ?? 0, 0, ',',
                        '.') }}</span></div>
                <div class="flex justify-between"><span>SWDKLLJ:</span> <span>Rp {{ number_format($data['swdkllj'] ?? 0,
                        0, ',', '.') }}</span></div>
            </div>
        </div>

        {{-- Kartu Bayar via PRO NTT (Diskon 5%) --}}
        <div
            class="bg-blue-700 rounded-3xl p-8 shadow-xl shadow-blue-200 relative overflow-hidden text-white border-4 border-blue-500">
            <div class="relative z-10">
                <p class="text-sm font-bold opacity-80 uppercase">Bayar via Aplikasi PRO NTT</p>
                <h3 class="text-3xl font-black mt-2">
                    Rp {{ number_format($dataDiskon['total_bayar'] ?? 0, 0, ',', '.') }}
                </h3>
                <div
                    class="mt-4 bg-yellow-400 text-blue-900 text-[10px] font-black px-3 py-1 rounded-full inline-block uppercase">
                    Diskon 5% Khusus Online
                </div>
            </div>
            {{-- Aksen Lingkaran Glassmorphism --}}
            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
        </div>
    </div>
</div>
@endif
@endsection