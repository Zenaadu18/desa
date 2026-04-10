@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-24">
    {{-- Header Section --}}
    <div class="bg-blue-900 pt-32 pb-48 px-6 text-center text-white relative overflow-hidden">
        <div class="absolute top-0 left-0 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl"></div>
        
        <div class="relative z-10">
            <span class="text-orange-400 font-black text-[10px] uppercase tracking-[0.4em] mb-4 block">Layanan Mandiri Warga</span>
            <h1 class="text-4xl md:text-5xl font-[900] uppercase italic tracking-tighter text-white">Tracking Permohonan</h1>
            <p class="text-blue-300 mt-4 text-[11px] font-bold uppercase tracking-[0.2em] opacity-80">Pantau Status Berkas Anda secara Real-Time</p>
        </div>
    </div>

    {{-- Main Content --}}
    <div class="max-w-4xl mx-auto px-6 -mt-32 relative z-30">
        {{-- Search Card --}}
        <div class="bg-white rounded-[3rem] p-8 md:p-12 shadow-2xl shadow-blue-900/10 border border-white mb-10 text-center">
            <h3 class="text-blue-900 font-black uppercase text-sm mb-6 italic italic">Masukkan Nomor Registrasi / NIK</h3>
            <div class="max-w-md mx-auto relative">
                <input type="text" class="w-full px-8 py-5 rounded-[2rem] bg-slate-100 border-2 border-transparent focus:border-blue-900 focus:bg-white focus:ring-0 transition-all text-sm font-bold text-blue-900 text-center uppercase tracking-widest" placeholder="Contoh: REG-2026-XXXX">
                <button class="mt-6 w-full md:w-auto md:absolute md:right-2 md:top-2 md:mt-0 bg-orange-500 text-white font-black uppercase italic px-8 py-3 rounded-full hover:bg-blue-900 transition-all shadow-lg shadow-orange-500/20 text-xs">
                    Cek Status
                </button>
            </div>
        </div>

        {{-- Result Card (Contoh jika data ditemukan) --}}
        <div class="bg-white rounded-[3.5rem] p-10 md:p-16 shadow-2xl shadow-blue-900/5 border border-slate-50">
            {{-- Info Singkat --}}
            <div class="flex flex-col md:flex-row justify-between items-center gap-6 border-b border-slate-100 pb-10 mb-12">
                <div class="text-center md:text-left">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Jenis Layanan</p>
                    <h4 class="text-xl font-black text-blue-900 uppercase italic">Pengantar SKCK</h4>
                </div>
                <div class="px-6 py-2 bg-blue-50 rounded-full border border-blue-100">
                    <span class="text-[10px] font-black text-blue-900 uppercase tracking-widest">Status: <span class="text-orange-500 italic">Sedang Diproses</span></span>
                </div>
            </div>

            {{-- Visual Stepper --}}
            <div class="space-y-12">
                {{-- Step Selesai --}}
                <div class="flex gap-6 relative">
                    <div class="absolute left-[19px] top-12 bottom-[-48px] w-0.5 bg-blue-900"></div>
                    <div class="shrink-0 w-10 h-10 rounded-full bg-blue-900 flex items-center justify-center text-white z-10 shadow-lg shadow-blue-900/30">
                        <i class="fas fa-check text-xs"></i>
                    </div>
                    <div>
                        <h5 class="text-sm font-black text-blue-900 uppercase italic">Permohonan Diterima</h5>
                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-1">03 April 2026 - 10:15 WITA</p>
                        <p class="text-xs text-slate-500 mt-2">Data berhasil dikirim melalui sistem PRO NTT dan sedang menunggu verifikasi awal oleh admin desa.</p>
                    </div>
                </div>

                {{-- Step Aktif --}}
                <div class="flex gap-6 relative">
                    <div class="absolute left-[19px] top-12 bottom-[-48px] w-0.5 bg-slate-200"></div>
                    <div class="shrink-0 w-10 h-10 rounded-full bg-orange-500 flex items-center justify-center text-white z-10 animate-pulse shadow-lg shadow-orange-500/30">
                        <i class="fas fa-clock text-xs"></i>
                    </div>
                    <div>
                        <h5 class="text-sm font-black text-blue-900 uppercase italic">Verifikasi Berkas</h5>
                        <p class="text-[10px] text-slate-400 font-bold uppercase mt-1">Status: Berjalan</p>
                        <p class="text-xs text-slate-500 mt-2">Petugas sedang memeriksa kelengkapan dokumen fisik. Harap pastikan Anda sudah menyerahkan syarat ke kantor desa.</p>
                    </div>
                </div>

                {{-- Step Belum --}}
                <div class="flex gap-6">
                    <div class="shrink-0 w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center text-slate-400 z-10">
                        <i class="fas fa-signature text-xs"></i>
                    </div>
                    <div>
                        <h5 class="text-sm font-[900] text-slate-300 uppercase italic">Tanda Tangan Kepala Desa</h5>
                        <p class="text-xs text-slate-300 mt-2">Dokumen akan segera ditandatangani setelah verifikasi dinyatakan lengkap.</p>
                    </div>
                </div>
            </div>

            {{-- Catatan Petugas --}}
            <div class="mt-20 p-8 bg-blue-50 rounded-[2.5rem] border border-blue-100 flex items-start gap-5">
                <i class="fas fa-info-circle text-blue-900 text-xl mt-1"></i>
                <div>
                    <h5 class="text-xs font-black text-blue-900 uppercase italic mb-2">Pesan Petugas:</h5>
                    <p class="text-xs text-blue-800 leading-relaxed font-medium">
                        "Berkas Anda hampir selesai. Mohon membawa fotokopi KK tambahan karena data yang lama sulit terbaca. Terima kasih."
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection