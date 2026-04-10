@extends('layouts.app')

@section('no-hero')
@endsection

@section('content')
<div class="bg-slate-50 min-h-screen pb-24">
    {{-- Header Section --}}
    <div class="bg-blue-900 pt-20 pb-40 px-6 text-center text-white relative overflow-hidden">
        <div class="absolute top-0 left-0 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
        
        <div class="relative z-10">
            <h1 class="text-4xl md:text-5xl font-[900] uppercase italic tracking-tighter text-white">Alur & Prosedur</h1>
            <p class="text-blue-300 mt-4 text-xs font-bold uppercase tracking-[0.4em]">Standar Pelayanan Publik Desa Camplong II</p>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 -mt-24 relative z-10">
        {{-- Container Utama --}}
        <div class="bg-white rounded-[3.5rem] p-8 md:p-16 shadow-2xl shadow-blue-900/5 border border-slate-50">
            
            <div class="mb-12 border-l-4 border-orange-500 pl-6">
                <h2 class="text-2xl font-black text-blue-900 uppercase italic">Prosedur Administrasi</h2>
                <p class="text-slate-500 text-sm mt-2">Ikuti langkah-langkah berikut untuk mengurus surat menyurat di Kantor Desa.</p>
            </div>

            {{-- Timeline Alur --}}
            <div class="space-y-12">
                
                {{-- Step 1 --}}
                <div class="flex gap-6 md:gap-10 relative">
                    <div class="absolute left-[27px] top-16 bottom-[-48px] w-0.5 bg-slate-100 hidden md:block"></div>
                    
                    <div class="shrink-0 w-14 h-14 rounded-2xl bg-blue-900 flex items-center justify-center text-white font-black italic shadow-lg shadow-blue-900/20 z-10">
                        01
                    </div>
                    <div class="pt-2">
                        <h4 class="text-lg font-black text-blue-900 uppercase italic mb-2">Persiapan Berkas</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Siapkan dokumen persyaratan dari rumah seperti **KK, KTP, dan Surat Pengantar RT/RW** (jika diperlukan) untuk mempercepat proses verifikasi data.
                        </p>
                    </div>
                </div>

                {{-- Step 2 --}}
                <div class="flex gap-6 md:gap-10 relative">
                    <div class="absolute left-[27px] top-16 bottom-[-48px] w-0.5 bg-slate-100 hidden md:block"></div>
                    
                    <div class="shrink-0 w-14 h-14 rounded-2xl bg-orange-500 flex items-center justify-center text-white font-black italic shadow-lg shadow-orange-500/20 z-10">
                        02
                    </div>
                    <div class="pt-2">
                        <h4 class="text-lg font-black text-blue-900 uppercase italic mb-2">Pendaftaran & Verifikasi</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Datang ke Kantor Desa pada jam kerja. Serahkan berkas ke petugas loket pelayanan untuk diperiksa kelengkapannya sesuai standar operasional.
                        </p>
                    </div>
                </div>

                {{-- Step 3 --}}
                <div class="flex gap-6 md:gap-10 relative">
                    <div class="absolute left-[27px] top-16 bottom-[-48px] w-0.5 bg-slate-100 hidden md:block"></div>
                    
                    <div class="shrink-0 w-14 h-14 rounded-2xl bg-blue-900 flex items-center justify-center text-white font-black italic shadow-lg shadow-blue-900/20 z-10">
                        03
                    </div>
                    <div class="pt-2">
                        <h4 class="text-lg font-black text-blue-900 uppercase italic mb-2">Pemrosesan Dokumen</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Petugas akan menginput data ke sistem dan mencetak draf surat. Dokumen kemudian akan ditandatangani oleh Kepala Desa atau pejabat yang berwenang.
                        </p>
                    </div>
                </div>

                {{-- Step 4 --}}
                <div class="flex gap-6 md:gap-10">
                    <div class="shrink-0 w-14 h-14 rounded-2xl bg-green-500 flex items-center justify-center text-white font-black italic shadow-lg shadow-green-500/20 z-10">
                        04
                    </div>
                    <div class="pt-2">
                        <h4 class="text-lg font-black text-blue-900 uppercase italic mb-2">Pengambilan Surat</h4>
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Pemohon menerima dokumen yang sudah dilegalisir. Harap periksa kembali kesesuaian data sebelum meninggalkan loket pelayanan.
                        </p>
                    </div>
                </div>

            </div>

            {{-- Informasi Tambahan --}}
            <div class="mt-20 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-8 bg-slate-50 rounded-[2.5rem] border border-slate-100">
                    <i class="fas fa-clock text-orange-500 mb-4 block text-xl"></i>
                    <h5 class="font-black text-blue-900 uppercase text-xs mb-3 italic">Jam Pelayanan</h5>
                    <ul class="text-[11px] text-slate-500 space-y-2 font-bold uppercase tracking-wider">
                        <li>Senin - Kamis: 08.00 - 14.30 WITA</li>
                        <li>Jumat: 08.00 - 11.30 WITA</li>
                    </ul>
                </div>
                <div class="p-8 bg-blue-900 rounded-[2.5rem] text-white">
                    <i class="fas fa-info-circle text-blue-400 mb-4 block text-xl"></i>
                    <h5 class="font-black uppercase text-xs mb-3 italic">Catatan Penting</h5>
                    <p class="text-[11px] text-blue-200 leading-relaxed font-medium">
                        Seluruh pelayanan administrasi di Kantor Desa Camplong II **TIDAK DIPUNGUT BIAYA (GRATIS)**. Laporkan jika ada pungutan liar.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection