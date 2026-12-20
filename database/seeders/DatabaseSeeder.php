<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database (idempotent & aman untuk cPanel).
     */
    public function run(): void
    {
        $this->call([
            // 1. Akun Pengelola & Warga
            AccountSeeder::class,

            // 2. Navigasi & Informasi Publik
            MenuSeeder::class,
            AnnouncementSeeder::class,
            HeroBannerSeeder::class,

            // 3. Layanan Surat & Keuangan Desa
            LayananSeeder::class,
            ApbdesaSeeder::class,

            // 4. Data Awal Kependudukan (hanya diisi jika tabel masih kosong)
            PenduduksSeeder::class,
        ]);
    }
}
