@extends('layouts.app')

@section('content')
@php
    $isPajakAktif = ($data['result'] ?? '') == "0";
    $statusBg = $isPajakAktif ? 'bg-green-500/10' : 'bg-red-500/10';
    $statusText = $isPajakAktif ? 'text-green-700' : 'text-red-700';
    $statusBorder = $isPajakAktif ? 'border-green-200' : 'border-red-200';
    $statusIcon = $isPajakAktif ? 'fa-check-circle' : 'fa-exclamation-triangle';
@endphp

<div class="bg-gray-100 min-h-screen py-8 md:py-12 px-4">
    <div class="max-w-3xl mx-auto">

        <div class="{{ $statusBg }} {{ $statusText }} {{ $statusBorder }} border-2 rounded-[2rem] p-5 md:p-6 mb-6 flex items-center gap-4 animate-fade-in-up">
            <i class="fas {{ $statusIcon }} text-2xl md:text-3xl"></i>
            <div>
                <h3 class="font-black uppercase tracking-tight text-sm md:text-lg">
                    {{ $isPajakAktif ? 'Pajak Kendaraan Aktif' : 'Pajak Kendaraan Jatuh Tempo' }}
                </h3>
                <p class="text-[11px] md:text-sm font-medium opacity-90 leading-tight">
                    {{ $data['pesan'] ?? 'Informasi status pajak tidak tersedia.' }}
                </p>
            </div>
        </div>

        <div class="bg-blue-900 rounded-t-[2rem] p-6 md:p-8 text-white shadow-lg">
            <div class="flex flex-col md:flex-row justify-between items-start gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-black tracking-tight">{{ $data['nopol'] ?? '-' }}</h1>
                    <p class="opacity-80 text-sm md:text-base font-medium">{{ $data['merk_kend'] ?? 'Merk Tidak Diketahui' }} - {{ $data['tipe_kend'] ?? '-' }}</p>
                </div>
                <div class="w-full md:w-auto text-left md:text-right">
                    <span class="bg-white/20 px-4 py-1 rounded-full text-[10px] md:text-xs font-bold uppercase border border-white/30 inline-block">
                        Plat {{ $data['warna_plat'] ?? 'PUTIH' }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-y-6 gap-x-4 mt-8 pt-6 border-t border-white/10">
                <div class="col-span-1">
                    <p class="text-[10px] uppercase opacity-60 font-bold mb-1">Nama Pemilik</p>
                    <p class="text-xs font-bold truncate">{{ $data['nama_wp'] ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase opacity-60 font-bold mb-1">Tahun Buat</p>
                    <p class="text-xs font-bold">{{ $data['tahun_buat'] ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase opacity-60 font-bold mb-1">Jenis</p>
                    <p class="text-xs font-bold">{{ $data['jenis_kend'] ?? '-' }}</p>
                </div>
                <div class="col-span-1">
                    <p class="text-[10px] uppercase opacity-60 font-bold mb-1">Masa Pajak</p>
                    <p class="text-[10px] md:text-[11px] font-bold leading-tight">
                        @if(isset($data['tgl_pajak_lama']) && isset($data['tgl_pajak_berikut']))
                            {{ \Carbon\Carbon::parse($data['tgl_pajak_lama'])->format('d/m/y') }}
                            <span class="text-blue-300">s/d</span>
                            {{ \Carbon\Carbon::parse($data['tgl_pajak_berikut'])->format('d/m/y') }}
                        @else
                            {{ \Carbon\Carbon::parse($data['tgl_pajak_berikut'] ?? now())->format('d/m/y') }}
                        @endif
                    </p>
                </div>
                <div class="col-span-2 md:col-span-1 border-t border-white/5 pt-4 md:border-none md:pt-0">
                    <p class="text-[10px] uppercase opacity-60 font-bold mb-1">Masa STNK</p>
                    <p class="text-xs font-bold text-yellow-400">
                        {{ isset($data['tgl_jt_stnk']) ? \Carbon\Carbon::parse($data['tgl_jt_stnk'])->format('d/m/Y') : '-' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 md:p-8 shadow-xl border-x-2 border-gray-200">
            <h2 class="text-sm md:text-lg font-black text-gray-800 mb-6 uppercase tracking-wider flex items-center gap-2">
                <i class="fas fa-file-invoice-dollar text-blue-600"></i>
                Rincian Tagihan (Samsat)
            </h2>

            <div class="space-y-4 text-xs md:text-sm text-gray-700">
                <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                    <span class="font-medium">Pokok PKB</span>
                    <span class="font-bold">Rp {{ number_format($data['pkb'] ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                    <span class="font-medium">Opsen PKB</span>
                    <span class="font-bold">Rp {{ number_format($data['opsen_pkb'] ?? 0, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-gray-50">
                    <span class="font-medium">SWDKLLJ</span>
                    <span class="font-bold">Rp {{ number_format($data['swdkllj'] ?? 0, 0, ',', '.') }}</span>
                </div>

                @if(($data['tpkb'] ?? 0) > 0 || ($data['tswdkllj'] ?? 0) > 0)
                <div class="flex justify-between items-center text-red-600 pb-2 border-b border-gray-50">
                    <span class="font-medium">Denda (Terlambat)</span>
                    <span class="font-bold">Rp {{ number_format(($data['tpkb'] ?? 0) + ($data['tswdkllj'] ?? 0), 0, ',', '.') }}</span>
                </div>
                @endif

                <div class="flex justify-between items-center pt-4">
                    <span class="font-black text-black md:text-xl">TOTAL TAGIHAN</span>
                    <span class="font-black text-blue-700 text-lg md:text-2xl underline decoration-double">
                        Rp {{ number_format($data['total_bayar'] ?? 0, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-blue-700 to-indigo-800 rounded-b-[2rem] p-6 shadow-2xl relative overflow-hidden group">
            <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-6 text-white">
                <div class="text-center lg:text-left">
                    <p class="text-blue-200 text-[10px] font-black uppercase tracking-widest">Penawaran Spesial</p>
                    <p class="text-xs md:text-sm font-medium mt-1">
                        Bayar lebih hemat melalui aplikasi <span class="font-black text-yellow-400">PRO NTT</span>
                    </p>
                </div>
                <div class="w-full lg:w-auto bg-white/10 backdrop-blur-md px-6 py-4 rounded-2xl border border-white/20 text-center">
                    <p class="text-[9px] font-bold opacity-70 uppercase mb-1">Total via PRO NTT</p>
                    <p class="text-xl md:text-2xl font-black text-yellow-300">
                        Rp {{ number_format($dataDiskon['total_bayar'] ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="text-[10px] font-bold mt-1 text-green-400 italic">
                        Hemat Rp {{ number_format(($data['total_bayar'] ?? 0) - ($dataDiskon['total_bayar'] ?? 0), 0, ',', '.') }}!
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-col md:flex-row gap-4">
            <a href="{{ route('info.pkb') }}"
                class="order-2 md:order-1 flex-1 bg-white border-2 border-gray-200 text-center py-4 rounded-2xl font-black text-gray-700 hover:bg-gray-50 transition-all text-sm md:text-base">
                Cek Kendaraan Lain
            </a>
            <a href="https://play.google.com/store/apps/details?id=com.iwana.betantt"
                class="order-1 md:order-2 flex-1 bg-blue-700 text-white text-center py-4 rounded-2xl font-black shadow-lg shadow-blue-200 hover:bg-blue-800 transition-all text-sm md:text-base">
                Download PRO NTT
            </a>
        </div>

    </div>
</div>
@endsection