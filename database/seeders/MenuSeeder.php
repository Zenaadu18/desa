<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel sebelum isi (Opsional, hati-hati jika sudah ada data penting)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Menu::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. BERANDA
        Menu::create(['name' => 'Beranda', 'url' => '/', 'order' => 1, 'is_active' => true]);

        // 2. PROFIL
        $profil = Menu::create(['name' => 'Profil', 'url' => '#', 'order' => 2, 'is_active' => true]);
        
        $subProfil = [
            ['name' => 'Perjalanan Sejarah BPAD NTT', 'url' => '/profil/sejarah', 'icon' => 'fas fa-history'],
            ['name' => 'Visi Misi Pemprov NTT', 'url' => '/profil/visi-misi', 'icon' => 'fas fa-bullseye'],
            ['name' => 'Tujuan dan Sasaran BPAD', 'url' => '/profil/tujuan', 'icon' => 'fas fa-flag'],
            ['name' => 'Tugas Pokok dan Fungsi', 'url' => '/profil/tugas-fungsi', 'icon' => 'fas fa-briefcase'],
            ['name' => 'Susunan Organisasi', 'url' => '/profil/struktur', 'icon' => 'fas fa-sitemap'],
            ['name' => 'Susunan Organisasi UPTD', 'url' => '/profil/struktur-uptd', 'icon' => 'fas fa-network-wired'],
            ['name' => 'Daftar UPTD', 'url' => '/profil/uptd', 'icon' => 'fas fa-map-marked-alt'],
            ['name' => 'Jenis-Jenis Penerimaan', 'url' => '/profil/penerimaan', 'icon' => 'fas fa-hand-holding-usd'],
        ];

        foreach ($subProfil as $index => $sub) {
            Menu::create([
                'name' => $sub['name'],
                'parent_id' => $profil->id,
                'url' => $sub['url'],
                'icon' => $sub['icon'],
                'order' => $index + 1,
                'is_active' => true
            ]);
        }

        // 3. LAYANAN
        // 1. Menu Induk Utama
$layanan = Menu::create([
    'name' => 'Layanan',
    'url' => '#',
    'order' => 3,
    'is_active' => true
]);

// 2. Sub Menu Level 2: Pembayaran PKB (Anak dari Layanan)
$pkb = Menu::create([
    'name' => 'Pembayaran PKB dan BBN',
    'parent_id' => $layanan->id,
    'url' => '#',
    'icon' => 'fas fa-credit-card',
    'order' => 1,
    'is_active' => true
]);

// 3. Sub Menu Level 3: Prosedur Layanan (Anak dari Pembayaran PKB)
$prosedur = Menu::create([
    'name' => 'Prosedur layanan',
    'parent_id' => $pkb->id,
    'url' => '#',
    'icon' => 'fas fa-clipboard-list',
    'order' => 1,
    'is_active' => true
]);

// 4. Sub Menu Level 4: Isi dari Prosedur (Anak dari Prosedur Layanan)
$isiProsedur = [
    ['name' => 'Alur Proses Bayar Pajak 1 Tahun', 'url' => '/layanan/pkb/bayar-pajak-1-tahun'],
    ['name' => 'Alur Proses Bayar Pajak 5 Tahun', 'url' => '/layanan/pkb/bayar-pajak-5-tahun'],
    ['name' => 'Alur Proses Kendaraan Baru', 'url' => '/layanan/pkb/kendaraan-baru'],
    ['name' => 'Alur Proses STNK Duplikat', 'url' => '/layanan/pkb/stnk-duplikat'],
    ['name' => 'Alur Proses Mutasi Keluar', 'url' => '/layanan/pkb/mutasi-keluar'],
    ['name' => 'Alur Proses BBN', 'url' => '/layanan/pkb/bea-balik-nama'],
    ['name' => 'Alur Proses Pindah Alamat', 'url' => '/layanan/pkb/pindah-alamat'],
];

foreach ($isiProsedur as $index => $item) {
    Menu::create([
        'name' => $item['name'],
        'parent_id' => $prosedur->id,
        'url' => $item['url'],
        'order' => $index + 1,
        'is_active' => true
    ]);
}


        // Sub Lainnya di Layanan
        Menu::create(['name' => 'Titik layanan', 'parent_id' => $pkb->id, 'url' => '/info/lokasi-samsat', 'icon' => 'fas fa-map-marked-alt', 'order' => 2, 'is_active' => true]);
        Menu::create(['name' => 'Bayar Pajak Online', 'parent_id' => $pkb->id, 'url' => '/layanan/bayar-online', 'icon' => 'fas fa-mobile-alt', 'order' => 3, 'is_active' => true]);
        Menu::create(['name' => 'Pajak Air Permukaan (PAP)', 'parent_id' => $layanan->id, 'url' => '/layanan/pap', 'icon' => 'fas fa-tint', 'order' => 2, 'is_active' => true]);
        Menu::create(['name' => 'Pajak Bahan Bakar (PBB-KB)', 'parent_id' => $layanan->id, 'url' => '/layanan/pbbkb', 'icon' => 'fas fa-gas-pump', 'order' => 3, 'is_active' => true]);
        Menu::create(['name' => 'Pajak Alat Berat (PAB)', 'parent_id' => $layanan->id, 'url' => '/layanan/pab', 'icon' => 'fas fa-truck-pickup', 'order' => 4, 'is_active' => true]);

        // 4. BERITA & GALERI
        Menu::create(['name' => 'Berita', 'url' => '/berita', 'order' => 4, 'is_active' => true]);
        Menu::create(['name' => 'Galeri', 'url' => '/galeri', 'order' => 5, 'is_active' => true]);

        // 5. INFO
        $info = Menu::create(['name' => 'Info', 'url' => '#', 'order' => 6, 'is_active' => true]);
        $subInfo = [
            ['name' => 'Info PKB', 'url' => '/info/pkb', 'icon' => 'fas fa-info-circle'],
            ['name' => 'Info NJKB', 'url' => '/info/njkb', 'icon' => 'fas fa-calculator'],
            ['name' => 'Info PAD', 'url' => '/info/pad', 'icon' => 'fas fa-chart-line'],
            ['name' => 'Info Aset Daerah', 'url' => '/info/aset', 'icon' => 'fas fa-boxes'],
            ['name' => 'Lokasi Samsat', 'url' => '/info/lokasi-samsat', 'icon' => 'fas fa-map-marker-alt'],
        ];

        foreach ($subInfo as $index => $si) {
            Menu::create([
                'name' => $si['name'],
                'parent_id' => $info->id,
                'url' => $si['url'],
                'icon' => $si['icon'],
                'order' => $index + 1,
                'is_active' => true
            ]);
        }

        // 6. PERATURAN
        Menu::create(['name' => 'Peraturan', 'url' => '/peraturan', 'order' => 7, 'is_active' => true]);
    }
}