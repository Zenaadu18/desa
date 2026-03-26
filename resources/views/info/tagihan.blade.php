@extends('layouts.app')

@section('content')
<div class="bg-gray-100 min-h-screen py-12 px-4">
    <div class="max-w-3xl mx-auto">
        
        <div class="bg-blue-900 rounded-t-3xl p-8 text-white shadow-lg">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-black tracking-tight">{{ $data['nopol'] }}</h1>
                    <p class="opacity-80 font-medium">{{ $data['merk_kend'] }} - {{ $data['tipe_kend'] }}</p>
                </div>
                <div class="text-right">
                    <span class="bg-white/20 px-4 py-1 rounded-full text-xs font-bold uppercase border border-white/30">
                        {{ $data['warna_plat'] }} PLATE
                    </span>
                </div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8 pt-6 border-t border-white/10">
                <div>
                    <p class="text-[10px] uppercase opacity-60 font-bold">Nama Pemilik</p>
                    <p class="text-sm font-bold">{{ $data['nama_wp'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase opacity-60 font-bold">Tahun Buat</p>
                    <p class="text-sm font-bold">{{ $data['tahun_buat'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase opacity-60 font-bold">Jenis</p>
                    <p class="text-sm font-bold">{{ $data['jenis_kend'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase opacity-60 font-bold">Masa Pajak</p>
                    <p class="text-sm font-bold">{{ \Carbon\Carbon::parse($data['tgl_pajak_berikut'])->format('d/m/Y') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 shadow-xl border-x-2 border-gray-200">
            <h2 class="text-lg font-black text-gray-800 mb-6 uppercase tracking-wider flex items-center gap-2">
                <i class="fas fa-file-invoice-dollar text-blue-600"></i>
                Rincian Tagihan (Samsat)
            </h2>

            <div class="space-y-4 text-gray-700">
                <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                    <span class="font-medium">Pokok PKB</span>
                    <span class="font-bold">Rp {{ number_format($data['pkb'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                    <span class="font-medium">Opsen PKB</span>
                    <span class="font-bold">Rp {{ number_format($data['opsen_pkb'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                    <span class="font-medium">SWDKLLJ</span>
                    <span class="font-bold">Rp {{ number_format($data['swdkllj'], 0, ',', '.') }}</span>
                </div>
                
                @if($data['tpkb'] > 0 || $data['tswdkllj'] > 0)
                <div class="flex justify-between items-center text-red-600 pb-2 border-b border-gray-50">
                    <span class="font-medium">Denda (Terlambat)</span>
                    <span class="font-bold">Rp {{ number_format($data['tpkb'] + $data['tswdkllj'], 0, ',', '.') }}</span>
                </div>
                @endif

                <div class="flex justify-between items-center pt-4 text-xl">
                    <span class="font-black text-black">TOTAL TAGIHAN</span>
                    <span class="font-black text-blue-700 underline decoration-double">
                        Rp {{ number_format($data['total_bayar'], 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-blue-700 to-indigo-800 rounded-b-3xl p-6 shadow-2xl relative overflow-hidden group">
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-4 text-white">
                <div class="text-center md:text-left">
                    <p class="text-blue-200 text-xs font-black uppercase tracking-widest">Penawaran Spesial</p>
                    <p class="text-sm font-medium mt-1">
                        Dapatkan potongan harga jika membayar melalui aplikasi <span class="font-black text-yellow-400">PRO NTT</span>
                    </p>
                </div>
                <div class="bg-white/10 backdrop-blur-md px-6 py-4 rounded-2xl border border-white/20 text-center">
                    <p class="text-[10px] font-bold opacity-70 uppercase mb-1">Total via PRO NTT</p>
                    <p class="text-2xl font-black text-yellow-300">
                        Rp {{ number_format($dataDiskon['total_bayar'], 0, ',', '.') }}
                    </p>
                    <p class="text-[10px] font-bold mt-1 text-green-400 italic">Hemat Rp {{ number_format($data['total_bayar'] - $dataDiskon['total_bayar'], 0, ',', '.') }}!</p>
                </div>
            </div>
            <div class="absolute -right-10 -top-10 w-32 h-32 bg-white/5 rounded-full blur-2xl group-hover:scale-150 transition-transform duration-700"></div>
        </div>

        <div class="mt-8 flex flex-col md:flex-row gap-4">
            <a href="{{ route('info.pkb') }}" class="flex-1 bg-white border-2 border-gray-300 text-center py-4 rounded-2xl font-black text-gray-700 hover:bg-gray-50 transition-all">
                Cek Kendaraan Lain
            </a>
            <a href="#" class="flex-1 bg-blue-700 text-white text-center py-4 rounded-2xl font-black shadow-lg shadow-blue-200 hover:bg-blue-800 transition-all">
                Download PRO NTT
            </a>
        </div>

    </div>
</div>
@endsection