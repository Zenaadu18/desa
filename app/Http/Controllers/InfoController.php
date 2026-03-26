<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class InfoController extends Controller
{
    public function lokasiSamsat()
    {
        // Data 22 Titik Samsat se-NTT 
        $titik_samsat = [
            ['nama' => 'Samsat Kota Kupang', 'lat' => -10.173067506520157, 'lng' => 123.60851892096188, 'jenis' => 'Samsat Induk', 'wilayah' => 'Kota Kupang'],
            ['nama' => 'Samsat Corner ', 'lat' => -10.1746163, 'lng' => 123.6164612, 'jenis' => 'Samsat Corner', 'wilayah' => 'Kota Kupang'],
            ['nama' => 'Samsat Keliling', 'lat' => -10.163545, 'lng' => 123.577966, 'jenis' => 'Samsat Keliling', 'wilayah' => 'Kota Kupang'],
            ['nama' => 'Samsat Keliling', 'lat' => -10.159392986778137, 'lng' => 123.61523205031781, 'jenis' => 'Samsat Keliling', 'wilayah' => 'Kota Kupang'],
             ['nama' => 'Mall Pelayanan Publik', 'lat' => -10.149419578146292, 'lng' => 123.60734924619786, 'jenis' => 'Mall Pelayanan Publik', 'wilayah' => 'Kota Kupang'],
            
            
            
            ['nama' => 'Samsat Kab. Kupang', 'lat' => -10.0415, 'lng' => 123.8560, 'jenis' => 'Samsat Induk', 'wilayah' => 'Kabupaten Kupang'],
            ['nama' => 'Samsat Timor Tengah Selatan', 'lat' => -9.8600, 'lng' => 124.2821, 'jenis' => 'Samsat Induk', 'wilayah' => 'TTS'],
            ['nama' => 'Samsat Timor Tengah Utara', 'lat' => -9.4447, 'lng' => 124.4777, 'jenis' => 'Samsat Induk', 'wilayah' => 'TTU'],
            ['nama' => 'Samsat Belu', 'lat' => -9.1070, 'lng' => 124.8925, 'jenis' => 'Samsat Induk', 'wilayah' => 'Belu'],
            ['nama' => 'Samsat Malaka', 'lat' => -9.5667, 'lng' => 124.8944, 'jenis' => 'Samsat Induk', 'wilayah' => 'Malaka'],
            ['nama' => 'Samsat Rote Ndao', 'lat' => -10.7300, 'lng' => 123.1200, 'jenis' => 'Samsat Induk', 'wilayah' => 'Rote Ndao'],
            ['nama' => 'Samsat Sabu Raijua', 'lat' => -10.4900, 'lng' => 121.8400, 'jenis' => 'Samsat Induk', 'wilayah' => 'Sabu Raijua'],
            ['nama' => 'Samsat Alor', 'lat' => -8.2190, 'lng' => 124.5123, 'jenis' => 'Samsat Induk', 'wilayah' => 'Alor'],
            ['nama' => 'Samsat Lembata', 'lat' => -8.3840, 'lng' => 123.4180, 'jenis' => 'Samsat Induk', 'wilayah' => 'Lembata'],
            ['nama' => 'Samsat Flores Timur', 'lat' => -8.3444, 'lng' => 122.9844, 'jenis' => 'Samsat Induk', 'wilayah' => 'Flores Timur'],
            ['nama' => 'Samsat Sikka', 'lat' => -8.6200, 'lng' => 122.2200, 'jenis' => 'Samsat Induk', 'wilayah' => 'Sikka'],
            ['nama' => 'Samsat Ende', 'lat' => -8.8430, 'lng' => 121.6620, 'jenis' => 'Samsat Induk', 'wilayah' => 'Ende'],
            ['nama' => 'Samsat Nagekeo', 'lat' => -8.5600, 'lng' => 121.2800, 'jenis' => 'Samsat Induk', 'wilayah' => 'Nagekeo'],
            ['nama' => 'Samsat Ngada', 'lat' => -8.8500, 'lng' => 120.9800, 'jenis' => 'Samsat Induk', 'wilayah' => 'Ngada'],
            ['nama' => 'Samsat Manggarai Timur', 'lat' => -8.7900, 'lng' => 120.6300, 'jenis' => 'Samsat Induk', 'wilayah' => 'Manggarai Timur'],
            ['nama' => 'Samsat Manggarai', 'lat' => -8.6100, 'lng' => 120.4700, 'jenis' => 'Samsat Induk', 'wilayah' => 'Manggarai'],
            ['nama' => 'Samsat Manggarai Barat', 'lat' => -8.4900, 'lng' => 119.8800, 'jenis' => 'Samsat Induk', 'wilayah' => 'Manggarai Barat'],
            ['nama' => 'Samsat Sumba Timur', 'lat' => -9.6500, 'lng' => 120.2600, 'jenis' => 'Samsat Induk', 'wilayah' => 'Sumba Timur'],
            ['nama' => 'Samsat Sumba Tengah', 'lat' => -9.5800, 'lng' => 119.6000, 'jenis' => 'Samsat Induk', 'wilayah' => 'Sumba Tengah'],
            ['nama' => 'Samsat Sumba Barat', 'lat' => -9.6300, 'lng' => 119.4100, 'jenis' => 'Samsat Induk', 'wilayah' => 'Sumba Barat'],
            ['nama' => 'Samsat Sumba Barat Daya', 'lat' => -9.4100, 'lng' => 119.2400, 'jenis' => 'Samsat Induk', 'wilayah' => 'Sumba Barat Daya'],
        ];

        // Daftar wilayah unik untuk filter dropdown
        $daftar_wilayah = collect($titik_samsat)->pluck('wilayah')->unique()->sort();

        return view('info.lokasi-samsat', compact('titik_samsat', 'daftar_wilayah'));
    }

    public function bayarOnline()
{
    return view('layanan.bayar-online');
}

public function pajakAirPermukaan()
{
    return view('layanan.pap');
}

public function pajakBahanBakar()
{
    return view('layanan.pbbkb');
}

public function pajakAlatBerat()
{
    return view('layanan.pab');
}

public function infoPKB()
{
    return view('info.pkb');
}

public function infoNJKB()
{
    return view('info.njkb');
}

public function infoPAD()
{
    // Data Dummy Berdasarkan Jenis Penerimaan Sebelumnya
    $data_pad = [
        [
            'jenis' => 'Pajak Kendaraan Bermotor (PKB)',
            'target' => 500000000000,
            'realisasi' => 375000000000,
        ],
        [
            'jenis' => 'Pajak Air Permukaan (PAP)',
            'target' => 50000000000,
            'realisasi' => 42000000000,
        ],
        [
            'jenis' => 'Pajak Bahan Bakar Kendaraan Bermotor (PBB-KB)',
            'target' => 300000000000,
            'realisasi' => 210000000000,
        ],
        [
            'jenis' => 'Pajak Alat Berat (PAB)',
            'target' => 25000000000,
            'realisasi' => 12500000000,
        ],
        [
            'jenis' => 'Retribusi Daerah',
            'target' => 15000000000,
            'realisasi' => 9000000000,
        ]
    ];

    return view('info.pad', compact('data_pad'));
}

public function infoAset()
{
    // Data dummy kategori aset daerah
    $kategori_aset = [
        ['nama' => 'Tanah', 'ikon' => 'fa-map-marked-alt', 'jumlah' => '1.240 Titik'],
        ['nama' => 'Peralatan & Mesin', 'ikon' => 'fa-tools', 'jumlah' => '8.450 Unit'],
        ['nama' => 'Gedung & Bangunan', 'ikon' => 'fa-building', 'jumlah' => '2.100 Unit'],
        ['nama' => 'Jalan, Irigasi & Jaringan', 'ikon' => 'fa-road', 'jumlah' => '540 Ruas'],
        ['nama' => 'Aset Tetap Lainnya', 'ikon' => 'fa-box-open', 'jumlah' => '3.120 Unit'],
        ['nama' => 'Konstruksi Dalam Pengerjaan', 'ikon' => 'fa-hard-hat', 'jumlah' => '45 Titik'],
    ];

    return view('info.aset', compact('kategori_aset'));
}

}