@extends('profil.layout')

@section('profil_content')
<div class="animate-slide-in">
    <div class="mb-10 text-center md:text-left">
        <h2 class="text-3xl font-black text-blue-900 uppercase tracking-tighter">
            Daftar <span class="text-orange-500">UPTD Pendapatan Daerah</span>
        </h2>
        <p class="text-gray-500 mt-2 font-medium italic">Unit Pelaksana Teknis Daerah (Samsat) di 22 Kabupaten/Kota se-NTT</p>
        <div class="w-20 h-1.5 bg-blue-900 mt-4 mx-auto md:mx-0 rounded-full"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @php
    $uptds = [
        ['nama' => 'Kota Kupang', 'lokasi' => 'Kota Kupang'],
        ['nama' => 'Kabupaten Kupang', 'lokasi' => 'Oelamasi'],
        ['nama' => 'Timor Tengah Selatan', 'lokasi' => 'So\'e'],
        ['nama' => 'Timor Tengah Utara', 'lokasi' => 'Kefamenanu'],
        ['nama' => 'Belu', 'lokasi' => 'Atambua'],
        ['nama' => 'Malaka', 'lokasi' => 'Betun'],
        ['nama' => 'Rote Ndao', 'lokasi' => 'Ba\'a'],
        ['nama' => 'Sabu Raijua', 'lokasi' => 'Sabu'],
        ['nama' => 'Alor', 'lokasi' => 'Kalabahi'],
        ['nama' => 'Lembata', 'lokasi' => 'Lewoleba'],
        ['nama' => 'Flores Timur', 'lokasi' => 'Larantuka'],
        ['nama' => 'Sikka', 'lokasi' => 'Maumere'],
        ['nama' => 'Ende', 'lokasi' => 'Ende'],
        ['nama' => 'Nagekeo', 'lokasi' => 'Mbay'],
        ['nama' => 'Ngada', 'lokasi' => 'Bajawa'],
        ['nama' => 'Manggarai Timur', 'lokasi' => 'Borong'],
        ['nama' => 'Manggarai', 'lokasi' => 'Ruteng'],
        ['nama' => 'Manggarai Barat', 'lokasi' => 'Labuan Bajo'], // Sudah diperbaiki dari 'lokaya' ke 'lokasi'
        ['nama' => 'Sumba Timur', 'lokasi' => 'Waingapu'],
        ['nama' => 'Sumba Tengah', 'lokasi' => 'Waibakul'],
        ['nama' => 'Sumba Barat', 'lokasi' => 'Waikabubak'],
        ['nama' => 'Sumba Barat Daya', 'lokasi' => 'Tambolaka'],
    ];
@endphp

        @foreach($uptds as $index => $uptd)
        <div class="flex items-center p-5 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-900 transition-all group">
            <div class="w-12 h-12 bg-blue-50 text-blue-900 rounded-xl flex items-center justify-center font-black text-sm group-hover:bg-blue-900 group-hover:text-white transition-all shrink-0 uppercase tracking-tighter">
                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
            </div>
            <div class="ml-5">
                <h4 class="text-blue-900 font-bold text-sm uppercase leading-tight group-hover:translate-x-1 transition-transform">
                    UPTD Pendapatan Wilayah {{ $uptd['nama'] }}
                </h4>
                <div class="flex items-center text-gray-400 text-[10px] mt-1 font-bold uppercase tracking-widest">
                    <i class="fas fa-map-marker-alt text-orange-500 mr-1.5"></i>
                    Pusat Pelayanan: {{ $uptd['lokasi'] }}
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-12 p-6 bg-blue-50 rounded-2xl border border-blue-100 flex items-start gap-4">
        <i class="fas fa-info-circle text-blue-900 mt-1"></i>
        <p class="text-sm text-blue-900/80 leading-relaxed italic">
            Seluruh UPTD Pendapatan Daerah di atas melayani administrasi Pajak Kendaraan Bermotor (PKB), Bea Balik Nama Kendaraan Bermotor (BBNKB), dan koordinasi aset daerah di wilayah masing-masing.
        </p>
    </div>
</div>
@endsection