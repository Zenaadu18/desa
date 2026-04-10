<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('penduduks', function (Blueprint $table) {
        // Kolom Statistik Kesehatan
        $table->boolean('is_stunting')->default(false)->after('is_miskin');
        $table->boolean('is_gizi_buruk')->default(false)->after('is_stunting');
        $table->boolean('punya_bpjs')->default(false)->after('is_gizi_buruk');

        // Kolom Data Bantuan Sosial
        $table->boolean('penerima_pkh')->default(false)->after('punya_bpjs');
        $table->boolean('penerima_bpnt')->default(false)->after('penerima_pkh');
        $table->boolean('penerima_blt_dd')->default(false)->after('penerima_bpnt');
    });
}

public function down(): void
{
    Schema::table('penduduks', function (Blueprint $table) {
        $table->dropColumn([
            'is_stunting', 'is_gizi_buruk', 'punya_bpjs', 
            'penerima_pkh', 'penerima_bpnt', 'penerima_blt_dd'
        ]);
    });
}
};
