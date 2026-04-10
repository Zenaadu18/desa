@extends('profil.layout')

@section('profil_content')
<div class="animate-slide-in max-w-4xl mx-auto pb-20">
    {{-- HEADER --}}
    <div class="mb-12" data-aos="fade-up">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-12 h-1.5 bg-blue-900 rounded-full"></div>
            <div class="w-4 h-1.5 bg-orange-500 rounded-full"></div>
        </div>
        <h2 class="text-3xl md:text-4xl font-black text-blue-900 uppercase tracking-tighter">
            Sejarah <span class="text-orange-500">Desa Camplong II</span>
        </h2>
    </div>

    {{-- NARASI LENGKAP BAGIAN 1: ASAL USUL --}}
    <div class="prose max-w-none mb-12 text-gray-600 leading-relaxed text-justify" data-aos="fade-up">
        <p class="mb-4">
            Nama <strong>Desa Camplong II</strong> berasal dari nama pohon yang dalam bahasa daerah disebut <strong>“Sanaplog”</strong>. Pada zaman dahulu, para tua-tua (tokoh adat) memiliki tradisi lisan yang khas dalam menyapa sesama mereka melalui acara adat, yaitu dengan panggilan <em>“Sanaploba muhe o”</em>. Seiring berjalannya waktu dan perkembangan zaman, istilah tersebut diterjemahkan dan lebih dikenal masyarakat luas menjadi <strong>Camplong</strong>.
        </p>
        <p class="mb-4">
            Secara administratif, sejarah mencatat bahwa pada tahun 1947, di masa Pemerintahan Orde Lama, wilayah ini berada di bawah pimpinan <strong>Kefetoran Manbait</strong>. Proses pemekaran Desa Camplong II pun pertama kali dilakukan oleh Manbait. Seiring pergantian zaman, tongkat estafet kepemimpinan dari era Pemerintahan Orde Lama (ORLA) pun beralih ke era Pemerintahan Orde Baru (ORBA).
        </p>
    </div>

    {{-- NARASI LENGKAP BAGIAN 2: ADMINISTRASI --}}
    <div class="prose max-w-none mb-12 text-gray-600 leading-relaxed text-justify" data-aos="fade-up">
        <p class="mb-4">
            Sejarah terbentuknya Desa Camplong II tidak dapat terpisahkan dari sejarah terbentuknya <strong>Kecamatan Fatuleu</strong> dan kecamatan-kecamatan lain di Kabupaten Kupang. Hal ini didasarkan pada Surat Keputusan Gubernur Kepala Daerah Tingkat I Nusa Tenggara Timur tanggal 22 Februari 1962 Nomor: Pem. 66/1/2 tentang Pembentukan 64 Kecamatan dalam Provinsi Nusa Tenggara Timur. 
        </p>
        <p class="mb-4">
            Desa Camplong II kemudian resmi dibentuk melalui Keputusan Gubernur KDH Swatantra Tingkat I NTT Nomor: Und.2/1/27 tanggal 4 November 1967 tentang Pembentukan Desa Gaya Baru. Saat ini, Desa Camplong II tumbuh menjadi salah satu desa strategis di Kecamatan Fatuleu dengan jumlah penduduk mencapai <strong>850 KK</strong> yang tersebar di <strong>6 (Enam) Dusun, 11 (Sebelas) RW, dan 22 (Dua Puluh Dua) RT</strong>.
        </p>
    </div>

    {{-- TABEL SEJARAH KEPEMIMPINAN (LENGKAP 17 ENTRI) --}}
    <div class="mt-16" data-aos="fade-up">
        <div class="flex items-center gap-2 mb-6">
            <i class="fas fa-list-ol text-orange-500"></i>
            <h4 class="text-blue-900 font-black uppercase text-sm tracking-widest">Sejarah Kepemimpinan</h4>
        </div>

        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs md:text-sm">
                    <thead>
                        <tr class="bg-blue-900 text-white">
                            <th class="px-4 py-4 font-bold uppercase tracking-wider text-center">No</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider">Nama Kepala Desa</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider">Tahun</th>
                            <th class="px-6 py-4 font-bold uppercase tracking-wider">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php
                            $leaders = [
                                ['1', 'Bai Tapatap', '1937-1942', 'Desa Tamukung Sanaplo Oenaek (5 Thn)'],
                                ['2', 'Faku Bait', '1942-1945', 'Desa Tamukung Sanaplo Oenaek (3 Thn)'],
                                ['3', 'Funan Tanu', '1945-1947', 'Desa Tamukung Sanaplo Oenaek (2 Thn)'],
                                ['4', 'Frans A. Bait', '1947-1960', 'Desa Tamukung Oenaek (13 Thn)'],
                                ['5', 'Frans A. Bait', '1960-1968', 'Desa Gaya Baru / Definitif'],
                                ['6', 'Frans A. Bait', '1968-1984', 'Kepala Desa Definitif (8 Thn)'],
                                ['7', 'Onisimus Mona', '1984-1985', 'Karteker (1 Thn)'],
                                ['8', 'Cornelis O. Bones', '1985-1993', 'Kepala Desa Definitif (8 Thn)'],
                                ['9', 'Tertius Bait', '1993-1995', 'Karteker (2 Thn)'],
                                ['10', 'Melkianus Bait', '1995-2003', 'Kepala Desa Definitif (8 Thn)'],
                                ['11', 'Felipus Tamelan', '2003', 'PLT Kepala Desa (6 Bulan)'],
                                ['12', 'Melkianus Bait', '2003-2009', 'Kepala Desa Definitif (6 Thn)'],
                                ['13', 'Jermias Tafui', '2009-2010', 'Karteker (1 Thn)'],
                                ['14', 'Jermias Tafui', '2010-2016', 'Kepala Desa Definitif (6 Thn)'],
                                ['15', 'Marthinus Mano, SM', '2016', 'Penjabat Kepala Desa (9 Bulan)'],
                                ['16', 'Melianus I. Faot', '2016-2022', 'Kepala Desa Definitif (6 Thn)'],
                                ['17', 'Elvyrs Banamtuan', '2022', 'PLH Kepala Desa (3 Bulan)'],
                                ['18', 'Melianus I. Faot', '2023-2028', 'Kepala Desa Definitif (Petahana)'],
                            ];
                        @endphp

                        @foreach($leaders as $leader)
                        <tr class="hover:bg-slate-50 transition-colors {{ $loop->last ? 'bg-orange-50/50' : '' }}">
                            <td class="px-4 py-3 text-center font-bold text-blue-900">{{ $leader[0] }}</td>
                            <td class="px-6 py-3 font-semibold text-gray-800">{{ $leader[1] }}</td>
                            <td class="px-6 py-3 text-orange-600 font-medium">{{ $leader[2] }}</td>
                            <td class="px-6 py-3 text-gray-500 italic text-[11px]">{{ $leader[3] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <p class="mt-4 text-[10px] text-gray-400 text-center italic">Sumber: Profil Desa Camplong II - Tabel 1.2 Sejarah Kepemimpinan</p>
    </div>
</div>
@endsection