@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen pb-20">
    <div class="bg-gradient-to-r from-blue-900 to-blue-700 pt-16 pb-24 px-4">
        <div class="max-w-5xl mx-auto text-center">
            <h1 class="text-3xl md:text-4xl font-black text-white mb-4 uppercase tracking-tight">Pajak Air Permukaan (PAP)</h1>
            <p class="text-blue-100 text-lg max-w-2xl mx-auto font-light">Informasi Lengkap Mengenai Pengertian, Objek, dan Mekanisme Pembayaran Pajak Air Permukaan.</p>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-4 -mt-12">
        <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-gray-100">
            
            <div class="flex overflow-x-auto bg-gray-50 border-b border-gray-100 no-scrollbar">
                <a href="#definisi" class="px-6 py-4 text-xs font-bold text-blue-900 uppercase whitespace-nowrap border-b-2 border-blue-900">Definisi</a>
                <a href="#objek" class="px-6 py-4 text-xs font-bold text-gray-500 uppercase whitespace-nowrap border-b-2 border-transparent hover:text-blue-900">Objek & Subjek</a>
                <a href="#pengecualian" class="px-6 py-4 text-xs font-bold text-gray-500 uppercase whitespace-nowrap border-b-2 border-transparent hover:text-blue-900">Pengecualian</a>
                <a href="#mekanisme" class="px-6 py-4 text-xs font-bold text-gray-500 uppercase whitespace-nowrap border-b-2 border-transparent hover:text-blue-900">Mekanisme Bayar</a>
            </div>

            <div class="p-8 md:p-12">
                <section id="definisi" class="mb-12">
                    <div class="flex items-center gap-4 mb-6">
                        <span class="bg-blue-900 text-white w-8 h-8 rounded-lg flex items-center justify-center font-bold">A</span>
                        <h2 class="text-2xl font-bold text-gray-800">Apa itu PAP?</h2>
                    </div>
                    <p class="text-gray-600 leading-relaxed pl-12">
                        <strong>Pajak Air Permukaan (PAP)</strong> adalah Pajak atas pengambilan dan/atau pemanfaatan air permukaan. 
                        <span class="block mt-2 p-4 bg-blue-50 border-l-4 border-blue-900 text-blue-900 italic rounded-r-xl">
                            "Air permukaan adalah semua air yang terdapat pada permukaan tanah."
                        </span>
                    </p>
                </section>

                <hr class="mb-12 border-gray-100">

                <section id="objek" class="grid md:grid-cols-2 gap-12 mb-12">
                    <div>
                        <div class="flex items-center gap-4 mb-6">
                            <span class="bg-blue-900 text-white w-8 h-8 rounded-lg flex items-center justify-center font-bold">B</span>
                            <h2 class="text-xl font-bold text-gray-800">Objek PAP</h2>
                        </div>
                        <p class="text-gray-600 pl-12">Pengambilan dan/atau pemanfaatan air permukaan oleh individu maupun badan hukum.</p>
                    </div>
                    <div>
                        <div class="flex items-center gap-4 mb-6">
                            <span class="bg-blue-900 text-white w-8 h-8 rounded-lg flex items-center justify-center font-bold">C</span>
                            <h2 class="text-xl font-bold text-gray-800">Subjek & Wajib Pajak</h2>
                        </div>
                        <p class="text-gray-600 pl-12 text-sm leading-relaxed">Orang pribadi atau Badan yang melakukan kegiatan pengambilan dan/atau pemanfaatan air permukaan di wilayah terkait.</p>
                    </div>
                </section>

                <section id="pengecualian" class="mb-16 bg-gray-50 p-8 rounded-3xl border border-gray-100">
                    <div class="flex items-center gap-4 mb-8">
                        <span class="bg-blue-900 text-white w-8 h-8 rounded-lg flex items-center justify-center font-bold">D</span>
                        <h2 class="text-2xl font-bold text-gray-800">Pengecualian Objek Pajak</h2>
                    </div>
                    <div class="grid md:grid-cols-2 gap-4 pl-0 md:pl-12">
                        @php
                            $pengecualian = [
                                'Keperluan dasar rumah tangga', 'Pengairan pertanian rakyat', 'Perikanan rakyat', 
                                'Keperluan keagamaan', 'Pengambilan air laut (air payau)', 'Kegiatan lain yang ditetapkan Perda'
                            ];
                        @endphp
                        @foreach($pengecualian as $item)
                        <div class="flex items-center gap-3 bg-white p-4 rounded-xl shadow-sm">
                            <i class="fas fa-check-circle text-green-500"></i>
                            <span class="text-sm font-medium text-gray-700">{{ $item }}</span>
                        </div>
                        @endforeach
                    </div>
                </section>

                <section id="mekanisme" class="mb-16">
                    <div class="flex items-center gap-4 mb-8">
                        <span class="bg-blue-900 text-white w-8 h-8 rounded-lg flex items-center justify-center font-bold">E</span>
                        <h2 class="text-2xl font-bold text-gray-800">Mekanisme Pembayaran PAP</h2>
                    </div>
                    
                    <div class="pl-0 md:pl-12">
                        <div class="bg-blue-50 border-2 border-dashed border-blue-200 p-6 rounded-2xl mb-8 flex items-start gap-4">
                            <i class="fas fa-file-invoice text-blue-900 text-2xl mt-1"></i>
                            <p class="text-sm text-blue-900 leading-relaxed">
                                Wajib PAP menerima <strong>Surat Ketetapan Pajak Daerah (SKPD)</strong> yang berisi jumlah pajak dan nomor <strong>Virtual Account (VA)</strong> Pembayaran.
                            </p>
                        </div>

                        <div class="my-10 rounded-2xl overflow-hidden shadow-2xl border-4 border-white">
                            <img src="https://bapenda.jatimprov.go.id/storage/pages/July2022/Alur%20Pembayaran%20PAP%20Jatim.jpeg" alt="Alur Pembayaran PAP" class="w-full">
                            <div class="bg-gray-100 py-3 text-center text-xs text-gray-500 font-medium italic">Infografis: Alur Pembayaran Pajak Air Permukaan</div>
                        </div>

                        <div class="grid md:grid-cols-2 gap-8 mt-12">
                            <div class="bg-white border-2 border-gray-100 p-6 rounded-2xl shadow-sm">
                                <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                                    <i class="fas fa-user-tie text-blue-600"></i> Pembayaran Tunai
                                </h4>
                                <ul class="text-sm text-gray-600 space-y-3">
                                    <li class="flex gap-2"><span>1.</span> Teller Bank Jatim / Bank lain dengan menunjukkan nomor VA.</li>
                                    <li class="flex gap-2"><span>2.</span> Loket pembayaran PAP pada Kantor UPT PPD terdekat.</li>
                                </ul>
                            </div>
                            <div class="bg-white border-2 border-gray-100 p-6 rounded-2xl shadow-sm">
                                <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                                    <i class="fas fa-mobile-alt text-blue-600"></i> Pembayaran Non-Tunai
                                </h4>
                                <ul class="text-sm text-gray-600 space-y-3">
                                    <li class="flex gap-2"><span>1.</span> Mobile Banking / ATM Bank Jatim melalui menu Virtual Account.</li>
                                    <li class="flex gap-2"><span>2.</span> Transfer Antar Bank (Kode 114) ke nomor VA yang tertera.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="tata-cara">
                    <div class="flex items-center gap-4 mb-8">
                        <span class="bg-blue-900 text-white w-8 h-8 rounded-lg flex items-center justify-center font-bold">F</span>
                        <h2 class="text-2xl font-bold text-gray-800">Tata Cara Non-Tunai</h2>
                    </div>
                    
                    <div class="pl-0 md:pl-12 space-y-8">
                        <div class="relative pl-8 border-l-2 border-blue-100">
                            <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-blue-900 border-4 border-white"></div>
                            <h4 class="font-bold text-blue-900 mb-4">Melalui Mobile Banking / ATM Bank Jatim</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @php
                                    $stepJatim = ['Pilih menu Pembayaran', 'Pilih Virtual Account', 'Masukkan nomor VA dari SKPD/STPD', 'Konfirmasi Nama & Nominal', 'Transaksi Selesai', 'Simpan Bukti Struk/Capture'];
                                @endphp
                                @foreach($stepJatim as $index => $step)
                                    <div class="bg-gray-50 px-4 py-2 rounded-lg text-xs font-medium text-gray-700 flex items-center gap-2">
                                        <span class="text-blue-900 font-bold opacity-30">{{ $index + 1 }}</span> {{ $step }}
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="relative pl-8 border-l-2 border-blue-100">
                            <div class="absolute -left-[9px] top-0 w-4 h-4 rounded-full bg-blue-900 border-4 border-white"></div>
                            <h4 class="font-bold text-blue-900 mb-4">Melalui Bank Lain (Transfer Antar Bank)</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                                <div class="bg-gray-50 px-4 py-3 rounded-xl border border-gray-100 italic text-gray-500 leading-relaxed col-span-full mb-2 uppercase tracking-tighter font-bold">
                                    Pilih Transfer Antar Bank > Pilih Bank Jatim (114) > Masukkan Nomor Virtual Account > Masukkan Nominal Persis sesuai SKPD.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
</div>
@endsection