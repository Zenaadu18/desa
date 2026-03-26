@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen pb-20">
    {{-- Header Section --}}
    <div class="bg-gradient-to-r from-blue-900 to-blue-700 pt-12 pb-20 md:pt-16 md:pb-24 px-4">
        <div class="max-w-5xl mx-auto text-center">
            {{-- Ukuran text disesuaikan untuk mobile --}}
            <h1 class="text-2xl md:text-4xl font-black text-white mb-4 uppercase tracking-tight leading-tight">
                Pajak Air Permukaan (PAP)
            </h1>
            <p class="text-blue-100 text-sm md:text-lg max-w-2xl mx-auto font-light">
                Informasi Lengkap Mengenai Pengertian, Objek, dan Mekanisme Pembayaran Pajak Air Permukaan.
            </p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 -mt-10 md:-mt-12">
        <div class="bg-white rounded-[1.5rem] md:rounded-[2rem] shadow-xl overflow-hidden border border-gray-100">
            
            {{-- Sticky Tabs for Mobile --}}
            <div class="flex overflow-x-auto bg-gray-50 border-b border-gray-100 no-scrollbar sticky top-0 z-10">
                <a href="#definisi" class="px-5 py-4 text-[10px] md:text-xs font-bold text-blue-900 uppercase whitespace-nowrap border-b-2 border-blue-900">Definisi</a>
                <a href="#objek" class="px-5 py-4 text-[10px] md:text-xs font-bold text-gray-500 uppercase whitespace-nowrap border-b-2 border-transparent hover:text-blue-900">Objek & Subjek</a>
                <a href="#pengecualian" class="px-5 py-4 text-[10px] md:text-xs font-bold text-gray-500 uppercase whitespace-nowrap border-b-2 border-transparent hover:text-blue-900">Pengecualian</a>
                <a href="#mekanisme" class="px-5 py-4 text-[10px] md:text-xs font-bold text-gray-500 uppercase whitespace-nowrap border-b-2 border-transparent hover:text-blue-900">Mekanisme</a>
            </div>

            <div class="p-6 md:p-12">
                {{-- Bagian Definisi --}}
                <section id="definisi" class="mb-10 md:mb-12">
                    <div class="flex items-center gap-3 md:gap-4 mb-6">
                        <span class="bg-blue-900 text-white w-7 h-7 md:w-8 md:h-8 rounded-lg flex items-center justify-center font-bold text-sm">A</span>
                        <h2 class="text-xl md:text-2xl font-bold text-gray-800">Apa itu PAP?</h2>
                    </div>
                    {{-- Padding kiri disesuaikan di mobile agar text tidak terlalu menjorok --}}
                    <div class="pl-2 md:pl-12">
                        <p class="text-gray-600 leading-relaxed text-sm md:text-base">
                            <strong>Pajak Air Permukaan (PAP)</strong> adalah Pajak atas pengambilan dan/atau pemanfaatan air permukaan. 
                        </p>
                        <span class="block mt-4 p-4 bg-blue-50 border-l-4 border-blue-900 text-blue-900 italic rounded-r-xl text-xs md:text-sm">
                            "Air permukaan adalah semua air yang terdapat pada permukaan tanah."
                        </span>
                    </div>
                </section>

                <hr class="mb-10 border-gray-100">

                {{-- Objek & Subjek --}}
                <section id="objek" class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 mb-12">
                    <div>
                        <div class="flex items-center gap-3 md:gap-4 mb-4 md:mb-6">
                            <span class="bg-blue-900 text-white w-7 h-7 md:w-8 md:h-8 rounded-lg flex items-center justify-center font-bold text-sm">B</span>
                            <h2 class="text-lg md:text-xl font-bold text-gray-800">Objek PAP</h2>
                        </div>
                        <p class="text-gray-600 pl-2 md:pl-12 text-sm">Pengambilan dan/atau pemanfaatan air permukaan oleh individu maupun badan hukum.</p>
                    </div>
                    <div>
                        <div class="flex items-center gap-3 md:gap-4 mb-4 md:mb-6">
                            <span class="bg-blue-900 text-white w-7 h-7 md:w-8 md:h-8 rounded-lg flex items-center justify-center font-bold text-sm">C</span>
                            <h2 class="text-lg md:text-xl font-bold text-gray-800">Subjek & Wajib Pajak</h2>
                        </div>
                        <p class="text-gray-600 pl-2 md:pl-12 text-sm leading-relaxed">Orang pribadi atau Badan yang melakukan kegiatan pengambilan dan/atau pemanfaatan air permukaan di wilayah terkait.</p>
                    </div>
                </section>

                {{-- Pengecualian --}}
                <section id="pengecualian" class="mb-12 bg-gray-50 p-6 md:p-8 rounded-2xl md:rounded-3xl border border-gray-100">
                    <div class="flex items-center gap-3 md:gap-4 mb-6 md:mb-8">
                        <span class="bg-blue-900 text-white w-7 h-7 md:w-8 md:h-8 rounded-lg flex items-center justify-center font-bold text-sm">D</span>
                        <h2 class="text-xl md:text-2xl font-bold text-gray-800">Pengecualian</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pl-0 md:pl-12">
                        @php
                            $pengecualian = [
                                'Keperluan dasar rumah tangga', 'Pengairan pertanian rakyat', 'Perikanan rakyat', 
                                'Keperluan keagamaan', 'Pengambilan air laut (air payau)', 'Kegiatan lain yang ditetapkan Perda'
                            ];
                        @endphp
                        @foreach($pengecualian as $item)
                        <div class="flex items-center gap-3 bg-white p-3 rounded-xl shadow-sm border border-gray-50">
                            <i class="fas fa-check-circle text-green-500 text-sm"></i>
                            <span class="text-[11px] md:text-sm font-medium text-gray-700">{{ $item }}</span>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- Mekanisme Pembayaran --}}
                <section id="mekanisme" class="mb-10">
                    <div class="flex items-center gap-3 md:gap-4 mb-6 md:mb-8">
                        <span class="bg-blue-900 text-white w-7 h-7 md:w-8 md:h-8 rounded-lg flex items-center justify-center font-bold text-sm">E</span>
                        <h2 class="text-xl md:text-2xl font-bold text-gray-800">Mekanisme Bayar</h2>
                    </div>
                    
                    <div class="pl-0 md:pl-12">
                        <div class="bg-blue-50 border-2 border-dashed border-blue-200 p-5 rounded-2xl mb-8 flex items-start gap-4">
                            <i class="fas fa-file-invoice text-blue-900 text-xl md:text-2xl mt-1"></i>
                            <p class="text-xs md:text-sm text-blue-900 leading-relaxed">
                                Wajib PAP menerima <strong>Surat Ketetapan Pajak Daerah (SKPD)</strong> yang berisi jumlah pajak dan nomor <strong>Virtual Account (VA)</strong> Pembayaran.
                            </p>
                        </div>

                        {{-- Image Responsive Container --}}
                        <div class="my-8 rounded-xl overflow-hidden shadow-lg border-2 border-gray-50">
                            <img src="https://bapenda.jatimprov.go.id/storage/pages/July2022/Alur%20Pembayaran%20PAP%20Jatim.jpeg" alt="Alur Pembayaran PAP" class="w-full h-auto object-cover">
                            <div class="bg-gray-100 py-3 text-center text-[10px] text-gray-500 font-medium italic">Infografis: Alur Pembayaran Pajak Air Permukaan</div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-8 mt-8">
                            <div class="bg-white border-2 border-gray-50 p-5 rounded-2xl shadow-sm">
                                <h4 class="font-bold text-gray-800 mb-3 flex items-center gap-2 text-sm md:text-base">
                                    <i class="fas fa-user-tie text-blue-600"></i> Tunai
                                </h4>
                                <ul class="text-[11px] md:text-sm text-gray-600 space-y-2">
                                    <li class="flex gap-2"><span>1.</span> Teller Bank Jatim / Bank lain dengan nomor VA.</li>
                                    <li class="flex gap-2"><span>2.</span> Loket PAP Kantor UPT PPD terdekat.</li>
                                </ul>
                            </div>
                            <div class="bg-white border-2 border-gray-50 p-5 rounded-2xl shadow-sm">
                                <h4 class="font-bold text-gray-800 mb-3 flex items-center gap-2 text-sm md:text-base">
                                    <i class="fas fa-mobile-alt text-blue-600"></i> Non-Tunai
                                </h4>
                                <ul class="text-[11px] md:text-sm text-gray-600 space-y-2">
                                    <li class="flex gap-2"><span>1.</span> Mobile Banking / ATM Bank Jatim (Menu VA).</li>
                                    <li class="flex gap-2"><span>2.</span> Transfer Antar Bank (Kode 114) ke nomor VA.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Tata Cara Section --}}
                <section id="tata-cara">
                    <div class="flex items-center gap-3 md:gap-4 mb-6 md:mb-8">
                        <span class="bg-blue-900 text-white w-7 h-7 md:w-8 md:h-8 rounded-lg flex items-center justify-center font-bold text-sm">F</span>
                        <h2 class="text-xl md:text-2xl font-bold text-gray-800">Tata Cara Non-Tunai</h2>
                    </div>
                    
                    <div class="pl-0 md:pl-12 space-y-6">
                        <div class="relative pl-6 md:pl-8 border-l-2 border-blue-100">
                            <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-blue-900 border-4 border-white"></div>
                            <h4 class="font-bold text-blue-900 text-sm md:text-base mb-4">Mobile Banking / ATM Bank Jatim</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                @php
                                    $stepJatim = ['Menu Pembayaran', 'Virtual Account', 'Masukkan nomor VA', 'Konfirmasi Nominal', 'Transaksi Selesai', 'Simpan Bukti'];
                                @endphp
                                @foreach($stepJatim as $index => $step)
                                    <div class="bg-gray-50 px-3 py-2 rounded-lg text-[10px] md:text-xs font-medium text-gray-700 flex items-center gap-2 border border-gray-100">
                                        <span class="text-blue-900 font-bold opacity-30">{{ $index + 1 }}</span> {{ $step }}
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="relative pl-6 md:pl-8 border-l-2 border-blue-100">
                            <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-blue-900 border-4 border-white"></div>
                            <h4 class="font-bold text-blue-900 text-sm md:text-base mb-2">Transfer Antar Bank</h4>
                            <div class="bg-blue-900 px-4 py-4 rounded-xl shadow-lg">
                                <p class="text-[10px] md:text-xs text-blue-50 leading-relaxed font-medium">
                                    Transfer Antar Bank > Bank Jatim (114) > Nomor Virtual Account > Masukkan Nominal Persis.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
</div>

<style>
    /* Menyembunyikan scrollbar pada tab mobile */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    
    /* Smooth Scroll */
    html { scroll-behavior: smooth; }
</style>
@endsection