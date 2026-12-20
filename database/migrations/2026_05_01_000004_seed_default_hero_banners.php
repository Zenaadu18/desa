<?php

use Database\Seeders\HeroBannerSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hero_banners')) {
            (new HeroBannerSeeder())->run();
        }
    }

    public function down(): void
    {
        // Tidak menghapus data hero_banners yang mungkin sudah diubah admin
    }
};

