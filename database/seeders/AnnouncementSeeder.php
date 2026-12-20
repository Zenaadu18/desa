<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'content' => 'Selamat Datang di Website Resmi Pemerintah Desa Camplong II',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'content' => 'Jam Operasional Pelayanan Kantor Desa : Senin - Jumat (08.00 - 16.00 WITA)',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'content' => 'Pastikan Membawa Dokumen Lengkap (KTP/KK) Saat Mengurus Administrasi di Kantor Desa',
                'is_active' => true,
                'order' => 3,
            ],
            [
                'content' => 'Mari Bersama Membangun Desa Camplong II yang Lebih Maju dan Transparan',
                'is_active' => true,
                'order' => 4,
            ],
        ];

        foreach ($data as $item) {
            Announcement::updateOrCreate(
                ['order' => $item['order']],
                $item
            );
        }
    }
}