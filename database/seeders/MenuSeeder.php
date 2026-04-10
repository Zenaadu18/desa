<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Menu::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. BERANDA (L1: Tanpa Icon)
        Menu::create(['name' => 'Beranda', 'url' => '/', 'icon' => null, 'order' => 1]);

        // 2. PROFIL (L1: Tanpa Icon)
        $profil = Menu::create(['name' => 'Profil', 'url' => '#', 'icon' => null, 'order' => 2]);
            // L2: Pakai Icon
            $sejarah = Menu::create(['name' => 'Selayang Pandang', 'url' => '#', 'parent_id' => $profil->id, 'icon' => 'fas fa-history', 'order' => 1]);
                // L3: Pakai Icon
                Menu::create(['name' => 'Sejarah Desa', 'url' => '/profil/sejarah', 'parent_id' => $sejarah->id, 'icon' => 'fas fa-book-open', 'order' => 1]);
            $wilayah = Menu::create(['name' => 'Wilayah Desa', 'url' => '#', 'parent_id' => $profil->id, 'icon' => 'fas fa-map-marked-alt', 'order' => 2]);
                Menu::create(['name' => 'Geografis', 'url' => '/profil/geografis', 'parent_id' => $wilayah->id, 'icon' => 'fas fa-mountain', 'order' => 1]);

        // 3. PEMERINTAH
        $pemerintah = Menu::create(['name' => 'Pemerintah', 'url' => '#', 'icon' => null, 'order' => 3]);
            $pemdes = Menu::create(['name' => 'Pemerintah Desa', 'url' => '#', 'parent_id' => $pemerintah->id, 'icon' => 'fas fa-university', 'order' => 1]);
                $kaur = Menu::create(['name' => 'Urusan (Kaur)', 'url' => '#', 'parent_id' => $pemdes->id, 'icon' => 'fas fa-briefcase', 'order' => 2]);
                    // L4: Pakai Icon
                    Menu::create(['name' => 'Kaur Keuangan', 'url' => '/pemerintah/kaur-keuangan', 'parent_id' => $kaur->id, 'icon' => 'fas fa-wallet', 'order' => 1]);

        // 4. LEMBAGA
        $lembaga = Menu::create(['name' => 'Lembaga', 'url' => '#', 'icon' => null, 'order' => 4]);
            Menu::create(['name' => 'LPM', 'url' => '/lembaga/lpm', 'parent_id' => $lembaga->id, 'icon' => 'fas fa-users-cog', 'order' => 1]);
            Menu::create(['name' => 'PKK', 'url' => '/lembaga/pkk', 'parent_id' => $lembaga->id, 'icon' => 'fas fa-female', 'order' => 2]);
            $bumdes = Menu::create(['name' => 'BUMDes', 'url' => '#', 'parent_id' => $lembaga->id, 'icon' => 'fas fa-store', 'order' => 3]);
                Menu::create(['name' => 'Unit Usaha', 'url' => '/lembaga/bumdes-usaha', 'parent_id' => $bumdes->id, 'icon' => 'fas fa-box-open', 'order' => 1]);

        // 5. LAYANAN
        $layanan = Menu::create(['name' => 'Layanan', 'url' => '#', 'icon' => null, 'order' => 5]);
            $online = Menu::create(['name' => 'Layanan Online', 'url' => '#', 'parent_id' => $layanan->id, 'icon' => 'fas fa-laptop-house', 'order' => 1]);
                $persuratan = Menu::create(['name' => 'Persuratan', 'url' => '#', 'parent_id' => $online->id, 'icon' => 'fas fa-envelope-open-text', 'order' => 1]);
                    Menu::create(['name' => 'Surat Keterangan Usaha', 'url' => '/layanan/sku', 'parent_id' => $persuratan->id, 'icon' => 'fas fa-file-signature', 'order' => 1]);

        // 6. STATISTIK
        $statistik = Menu::create(['name' => 'Statistik', 'url' => '#', 'icon' => null, 'order' => 6]);
            $penduduk = Menu::create(['name' => 'Kependudukan', 'url' => '#', 'parent_id' => $statistik->id, 'icon' => 'fas fa-user-friends', 'order' => 1]);
                Menu::create(['name' => 'Berdasarkan Usia', 'url' => '/statistik/usia', 'parent_id' => $penduduk->id, 'icon' => 'fas fa-id-card', 'order' => 1]);

        // 7. APBDESA
        $apbdes = Menu::create(['name' => 'APBDesa', 'url' => '#', 'icon' => null, 'order' => 7]);
            Menu::create(['name' => 'Infografis APBDesa', 'url' => '/apbdes/infografis', 'parent_id' => $apbdes->id, 'icon' => 'fas fa-chart-bar', 'order' => 1]);
            $belanja = Menu::create(['name' => 'Belanja Desa', 'url' => '#', 'parent_id' => $apbdes->id, 'icon' => 'fas fa-shopping-cart', 'order' => 2]);
                Menu::create(['name' => 'Bidang Pembangunan', 'url' => '/apbdes/belanja-bangun', 'parent_id' => $belanja->id, 'icon' => 'fas fa-tools', 'order' => 1]);

        // 8. LAPORAN
        $laporan = Menu::create(['name' => 'Laporan', 'url' => '#', 'icon' => null, 'order' => 8]);
            Menu::create(['name' => 'LPPD (Tahunan)', 'url' => '/laporan/lppd', 'parent_id' => $laporan->id, 'icon' => 'fas fa-clipboard-list', 'order' => 1]);
            $fisik = Menu::create(['name' => 'Realisasi Fisik', 'url' => '#', 'parent_id' => $laporan->id, 'icon' => 'fas fa-hard-hat', 'order' => 2]);
                Menu::create(['name' => 'Proyek Jalan', 'url' => '/laporan/fisik-jalan', 'parent_id' => $fisik->id, 'icon' => 'fas fa-road', 'order' => 1]);

        // 9. ORGANISASI
        $organisasi = Menu::create(['name' => 'Organisasi', 'url' => '#', 'icon' => null, 'order' => 9]);
            Menu::create(['name' => 'Struktur Organisasi (SOTK)', 'url' => '/organisasi/sotk', 'parent_id' => $organisasi->id, 'icon' => 'fas fa-sitemap', 'order' => 1]);
            Menu::create(['name' => 'Tupoksi Jabatan', 'url' => '/organisasi/tupoksi', 'parent_id' => $organisasi->id, 'icon' => 'fas fa-user-tag', 'order' => 2]);

        // 10. PPID
        $ppid = Menu::create(['name' => 'PPID', 'url' => '#', 'icon' => null, 'order' => 10]);
            $info = Menu::create(['name' => 'Informasi Publik', 'url' => '#', 'parent_id' => $ppid->id, 'icon' => 'fas fa-info-circle', 'order' => 1]);
                Menu::create(['name' => 'Informasi Berkala', 'url' => '/ppid/berkala', 'parent_id' => $info->id, 'icon' => 'fas fa-clock', 'order' => 1]);
            Menu::create(['name' => 'Formulir Permohonan', 'url' => '/ppid/permohonan', 'parent_id' => $ppid->id, 'icon' => 'fas fa-file-medical', 'order' => 2]);
    }
}