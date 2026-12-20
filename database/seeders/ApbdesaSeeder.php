<?php

namespace Database\Seeders;

use App\Models\Apbdesa;
use Illuminate\Database\Seeder;

class ApbdesaSeeder extends Seeder
{
    public function run()
    {
        $tahun = 2026;

        $data = [
            // 1. PENDAPATAN DESA
            [
                'tahun' => $tahun,
                'jenis' => 'pendapatan',
                'kategori' => 'Dana Desa (DD)',
                'anggaran' => 1200000000, // 1.2 Milyar
                'realisasi' => 1200000000,
            ],
            [
                'tahun' => $tahun,
                'jenis' => 'pendapatan',
                'kategori' => 'Alokasi Dana Desa (ADD)',
                'anggaran' => 600000000,
                'realisasi' => 450000000,
            ],
            [
                'tahun' => $tahun,
                'jenis' => 'pendapatan',
                'kategori' => 'Pendapatan Asli Desa (PAdesa)',
                'anggaran' => 150000000,
                'realisasi' => 75000000,
            ],

            // 2. BELANJA DESA
            [
                'tahun' => $tahun,
                'jenis' => 'belanja',
                'kategori' => 'Bidang Penyelenggaraan Pemerintahan',
                'anggaran' => 500000000,
                'realisasi' => 480000000,
            ],
            [
                'tahun' => $tahun,
                'jenis' => 'belanja',
                'kategori' => 'Bidang Pelaksanaan Pembangunan',
                'anggaran' => 800000000,
                'realisasi' => 300000000,
            ],
            [
                'tahun' => $tahun,
                'jenis' => 'belanja',
                'kategori' => 'Bidang Pembinaan Kemasyarakatan',
                'anggaran' => 250000000,
                'realisasi' => 150000000,
            ],
            [
                'tahun' => $tahun,
                'jenis' => 'belanja',
                'kategori' => 'Bidang Pemberdayaan Masyarakat',
                'anggaran' => 300000000,
                'realisasi' => 100000000,
            ],
            [
                'tahun' => $tahun,                
                'jenis' => 'belanja',
                'kategori' => 'Bidang Penanggulangan Bencana/Darurat',
                'anggaran' => 100000000,
                'realisasi' => 20000000,
            ],
        ];

        foreach ($data as $item) {
            Apbdesa::updateOrCreate(
                [
                    'tahun' => $item['tahun'],
                    'jenis' => $item['jenis'],
                    'kategori' => $item['kategori'],
                ],
                $item
            );
        }
    }
}