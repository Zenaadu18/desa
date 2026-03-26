@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4 md:px-8 text-black">
    <div class="max-w-7xl mx-auto">
        
        {{-- HEADER SECTION --}}
        <div class="mb-10">
           
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                        Bea Balik <span class="text-orange-500 italic">Nama (BBN)</span>
                    </h1>
                    <div class="flex items-center gap-3 mt-4">
                        <div class="h-2 w-24 bg-blue-900 rounded-full"></div>
                        <div class="h-2 w-8 bg-orange-500 rounded-full"></div>
                        <span class="ml-4 text-slate-400 text-[10px] font-bold uppercase tracking-[0.4em]">Pengalihan Kepemilikan</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- GRID UTAMA: ALUR & DOKUMEN (DIUBAH MENJADI 2 KOLOM SEJAJAR / 50:50) --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch mb-8">
            
            {{-- CARD KIRI: GAMBAR ALUR --}}
            <div class="flex flex-col h-full">
                <div class="relative group bg-white p-6 md:p-8 rounded-[3rem] shadow-2xl border border-white h-full flex flex-col justify-center overflow-hidden">
                    <div class="absolute top-8 right-8 z-10">
                        <span class="bg-blue-900 text-white text-[9px] font-black px-4 py-2 rounded-xl shadow-lg uppercase tracking-widest flex items-center gap-2">
                            <i class="fas fa-id-card text-orange-400"></i> BBN-KB II
                        </span>
                    </div>

                    <div class="bg-slate-50 rounded-[2.5rem] p-6 border border-slate-100 flex items-center justify-center h-full">
                        <img src="{{ asset('img/prosedur/bbn.png') }}" 
                             alt="Alur Bea Balik Nama" 
                             class="max-w-full h-auto object-contain transform group-hover:scale-[1.03] transition-transform duration-700">
                    </div>
                </div>
            </div>

            {{-- CARD KANAN: DOKUMEN TAMBAHAN --}}
            <div class="flex flex-col h-full">
                <div class="bg-white border border-slate-100 rounded-[3rem] p-8 md:p-10 shadow-2xl flex flex-col h-full relative overflow-hidden">
                    <div class="flex items-center gap-4 mb-10 relative z-10">
                        <div class="w-12 h-12 bg-orange-500 text-white rounded-2xl flex items-center justify-center shadow-lg shadow-orange-200 rotate-3">
                            <i class="fas fa-file-invoice-dollar text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-[12px] font-black text-blue-900 uppercase tracking-widest">Dokumen Tambahan</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter">Kelengkapan Khusus BBN</p>
                        </div>
                    </div>
                    
                    <div class="space-y-4 flex-grow relative z-10">
                        @php
                            $bbnDocs = [
                                ['icon' => 'fa-pen-nib', 'title' => 'Kwitansi Jual Beli', 'desc' => 'Wajib menggunakan materai 10.000'],
                                ['icon' => 'fa-building', 'title' => 'Surat Pelepasan', 'desc' => 'Khusus jika kendaraan atas nama PT'],
                                ['icon' => 'fa-users', 'title' => 'Fotokopi KK', 'desc' => 'Wajib untuk kendaraan roda 4'],
                                ['icon' => 'fa-clipboard-check', 'title' => 'Pengecekan Fisik', 'desc' => 'Verifikasi nomor rangka & mesin'],
                            ];
                        @endphp
                        
                        @foreach($bbnDocs as $doc)
                        <div class="p-5 bg-slate-50 hover:bg-blue-900 rounded-2xl border border-slate-100 transition-all duration-300 group">
                            <div class="flex items-center gap-5">
                                <div class="w-10 h-10 bg-white text-blue-900 rounded-xl flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                                    <i class="fas {{ $doc['icon'] }} text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-black text-slate-800 text-xs uppercase tracking-wide group-hover:text-white transition-colors">{{ $doc['title'] }}</h4>
                                    <p class="text-[10px] font-bold text-slate-400 group-hover:text-blue-200 transition-colors uppercase tracking-tighter">{{ $doc['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- GRID BAWAH: INFO & WARNING --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-stretch">
            <div class="bg-blue-900 rounded-[2.5rem] p-8 text-white shadow-xl flex flex-col justify-center">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></div>
                    <h4 class="text-orange-400 text-[10px] font-black uppercase tracking-widest">Informasi Pajak</h4>
                </div>
                <p class="text-sm font-medium italic opacity-90 leading-relaxed">
                    "Bea Balik Nama (BBN-KB) dihitung berdasarkan Nilai Jual Kendaraan Bermotor (NJKB). Pastikan STNK dan BPKB asli telah melalui proses cek fisik sebelum menuju loket pendaftaran."
                </p>
            </div>

            <div class="bg-orange-100 border-2 border-dashed border-orange-200 p-8 rounded-[2.5rem] flex items-center gap-6">
                <div class="w-14 h-14 bg-orange-500 text-white rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg rotate-3">
                    <i class="fas fa-info-circle text-xl"></i>
                </div>
                <p class="text-orange-950 text-[11px] font-black uppercase tracking-widest leading-tight">
                    Lakukan pendaftaran di Samsat asal kendaraan sebelum mengajukan proses balik nama di wilayah baru.
                </p>
            </div>
        </div>

    </div>
</div>
@endsection