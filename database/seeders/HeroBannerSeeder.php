<?php

namespace Database\Seeders;

use App\Models\HeroBanner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class HeroBannerSeeder extends Seeder
{
    public function run(): void
    {
        if (HeroBanner::count() > 0) {
            return;
        }

        $defaults = [
            [
                'title' => 'Lanskap Perbukitan Desa Camplong II',
                'image' => 'img/cover/gunung.webp',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Panorama Wilayah Desa Camplong II',
                'image' => 'img/cover/desa 2.jpeg',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Suasana Alam Kecamatan Fatuleu',
                'image' => 'img/cover/fat.JPG',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($defaults as $item) {
            HeroBanner::create($item);
        }

        Cache::forget('beranda_data');
    }
}

