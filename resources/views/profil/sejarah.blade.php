@extends('profil.layout')

@section('profil_title', 'Sejarah Desa Camplong II')
@section('profil_subtitle', 'Asal-usul penamaan Sanaplog, perkembangan administratif, dan daftar kepemimpinan desa sejak 1937.')

@section('profil_content')
<div class="space-y-8">
    {{-- Narasi + Ringkasan Tonggak Sejarah --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 space-y-4 text-sm text-slate-600 leading-relaxed" data-reveal="up">
            <div>
                <p class="civic-eyebrow mb-1">Asal-Usul &amp; Administrasi</p>
                <h2 class="text-xl sm:text-2xl font-bold text-slate-900">Jejak Sejarah Desa Camplong II</h2>
            </div>

            <p>
                Nama <strong class="text-slate-900">Desa Camplong II</strong> berasal dari nama pohon yang dalam bahasa daerah disebut <strong class="text-slate-900">"Sanaplog"</strong>. Pada zaman dahulu, para tokoh adat memiliki tradisi lisan saat menyapa sesama melalui acara adat dengan panggilan <em>"Sanaploba muhe o"</em>, yang seiring perkembangan zaman dikenal masyarakat luas menjadi <strong class="text-slate-900">Camplong</strong>.
            </p>
            <p>
                Secara administratif, pada tahun 1947 wilayah ini berada di bawah pimpinan <strong class="text-slate-900">Kefetoran Manbait</strong>, yang juga memprakarsai pemekaran awal Desa Camplong II sebelum berlanjut ke era Orde Baru.
            </p>
            <p>
                Terbentuknya Desa Camplong II berkaitan erat dengan pembentukan <strong class="text-slate-900">Kecamatan Fatuleu</strong> berdasarkan SK Gubernur Kepala Daerah Tingkat I NTT tanggal 22 Februari 1962 Nomor Pem. 66/1/2 tentang Pembentukan 64 Kecamatan di Provinsi NTT.
            </p>
            <p>
                Desa Camplong II kemudian resmi ditetapkan melalui Keputusan Gubernur KDH Swatantra Tingkat I NTT Nomor Und.2/1/27 tanggal 4 November 1967 tentang Pembentukan Desa Gaya Baru, dan kini berkembang menjadi wilayah strategis dengan <strong class="text-slate-900">6 Dusun, 11 RW, dan 22 RT</strong>.
            </p>
        </div>

        <aside class="lg:col-span-4 space-y-3" data-reveal="left" style="--reveal-delay: 80ms">
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900">Tonggak Penting</h3>
                <ol class="space-y-2.5 text-xs">
                    <li class="flex gap-3">
                        <span class="font-mono font-bold text-desa-700 shrink-0 tabular-nums">1947</span>
                        <span class="text-desa-body">Masa Kefetoran Manbait &amp; pemekaran awal wilayah.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="font-mono font-bold text-desa-700 shrink-0 tabular-nums">1962</span>
                        <span class="text-desa-body">Pembentukan Kecamatan Fatuleu (SK Gub. NTT Pem. 66/1/2).</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="font-mono font-bold text-desa-700 shrink-0 tabular-nums">1967</span>
                        <span class="text-desa-body">Penetapan resmi sebagai Desa Gaya Baru (4 Nov 1967).</span>
                    </li>
                </ol>
            </div>

            <div class="rounded-xl bg-desa-900 text-white p-4">
                <p class="text-[11px] text-desa-200">Struktur Wilayah Saat Ini</p>
                <div class="mt-2 grid grid-cols-3 gap-2 text-center">
                    <div class="rounded-lg bg-white/10 py-2">
                        <p class="text-base font-bold text-desa-200 tabular-nums">6</p>
                        <p class="text-[10px] text-white/80">Dusun</p>
                    </div>
                    <div class="rounded-lg bg-white/10 py-2">
                        <p class="text-base font-bold text-white tabular-nums">11</p>
                        <p class="text-[10px] text-white/80">RW</p>
                    </div>
                    <div class="rounded-lg bg-white/10 py-2">
                        <p class="text-base font-bold text-white tabular-nums">22</p>
                        <p class="text-[10px] text-white/80">RT</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    {{-- Tabel Sejarah Kepemimpinan --}}
    <div class="pt-6 border-t border-slate-200" data-reveal="up">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <h3 class="text-base sm:text-lg font-bold text-slate-900">Sejarah Kepemimpinan Desa</h3>
                <p class="text-xs text-slate-500">Daftar pemimpin Desa Camplong II dari masa ke masa.</p>
            </div>
            <span class="text-[11px] font-medium text-slate-500">Sumber: Profil Desa Camplong II (Tabel 1.2)</span>
        </div>

        <div class="rounded-xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-desa-900 text-white text-xs font-semibold">
                            <th class="px-4 py-3 text-center w-12">No</th>
                            <th class="px-4 py-3">Nama Kepala Desa</th>
                            <th class="px-4 py-3 w-32">Periode</th>
                            <th class="px-4 py-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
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
                            <tr class="hover:bg-desa-50 transition-colors {{ $loop->last ? 'bg-desa-100/70' : '' }}">
                                <td class="px-4 py-2.5 text-center font-mono text-xs font-semibold text-desa-muted tabular-nums">{{ $leader[0] }}</td>
                                <td class="px-4 py-2.5 font-semibold text-desa-950">{{ $leader[1] }}</td>
                                <td class="px-4 py-2.5 font-mono text-xs font-semibold text-desa-700 tabular-nums">{{ $leader[2] }}</td>
                                <td class="px-4 py-2.5 text-xs text-slate-600">
                                    {{ $leader[3] }}
                                    @if($loop->last)
                                        <span class="ml-1.5 inline-block rounded bg-amber-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
