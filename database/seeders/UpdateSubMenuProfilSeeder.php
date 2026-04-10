<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UpdateSubMenuProfilSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();
        $ppidId = 34; // ID menu PPID sesuai database Anda

        // --- LEVEL 2: ANAK DARI PPID (parent_id = 34) ---
        
        $l2_menus = [
            ['name' => 'Profil & Struktur PPID', 'url' => '/ppid/profil', 'icon' => 'fas fa-address-card', 'parent_id' => $ppidId, 'order' => 1],
            ['name' => 'Regulasi Keterbukaan Informasi', 'url' => '/ppid/regulasi', 'icon' => 'fas fa-scale-balanced', 'parent_id' => $ppidId, 'order' => 2],
            ['name' => 'Kategori Informasi Publik', 'url' => '#', 'icon' => 'fas fa-rectangle-list', 'parent_id' => $ppidId, 'order' => 3],
            ['name' => 'Permohonan Informasi Online', 'url' => '#', 'icon' => 'fas fa-file-circle-question', 'parent_id' => $ppidId, 'order' => 4],
        ];

        foreach ($l2_menus as $menu) {
            $l2_id = DB::table('menus')->insertGetId(array_merge($menu, [
                'is_active' => true,
                'target'    => '_self',
                'created_at' => $now,
                'updated_at' => $now
            ]));

            // --- LEVEL 3: ANAK DARI L2 (Kategori Informasi) ---
            if ($menu['name'] == 'Kategori Informasi Publik') {
                DB::table('menus')->insert([
                    ['name' => 'Informasi Berkala', 'url' => '/ppid/info-berkala', 'icon' => 'fas fa-calendar-check', 'parent_id' => $l2_id, 'order' => 1, 'is_active' => 1, 'target' => '_self', 'created_at' => $now],
                    ['name' => 'Informasi Serta Merta', 'url' => '/ppid/info-sertamerta', 'icon' => 'fas fa-bolt-lightning', 'parent_id' => $l2_id, 'order' => 2, 'is_active' => 1, 'target' => '_self', 'created_at' => $now],
                    ['name' => 'Informasi Tersedia Setiap Saat', 'url' => '/ppid/info-setiapsaat', 'icon' => 'fas fa-clock-rotate-left', 'parent_id' => $l2_id, 'order' => 3, 'is_active' => 1, 'target' => '_self', 'created_at' => $now],
                    ['name' => 'Informasi Dikecualikan', 'url' => '/ppid/info-dikecualikan', 'icon' => 'fas fa-file-shield', 'parent_id' => $l2_id, 'order' => 4, 'is_active' => 1, 'target' => '_self', 'created_at' => $now],
                ]);
            }

            // --- LEVEL 3: ANAK DARI L2 (Permohonan Informasi) ---
            if ($menu['name'] == 'Permohonan Informasi Online') {
                DB::table('menus')->insert([
                    ['name' => 'Prosedur Permohonan', 'url' => '/ppid/prosedur-mohon', 'icon' => 'fas fa-list-ol', 'parent_id' => $l2_id, 'order' => 1, 'is_active' => 1, 'target' => '_self', 'created_at' => $now],
                    ['name' => 'Formulir Online', 'url' => '/ppid/form-mohon', 'icon' => 'fas fa-file-import', 'parent_id' => $l2_id, 'order' => 2, 'is_active' => 1, 'target' => '_self', 'created_at' => $now],
                    ['name' => 'Prosedur Keberatan', 'url' => '/ppid/prosedur-keberatan', 'icon' => 'fas fa-circle-exclamation', 'parent_id' => $l2_id, 'order' => 3, 'is_active' => 1, 'target' => '_self', 'created_at' => $now],
                ]);
            }
        }
    }
}