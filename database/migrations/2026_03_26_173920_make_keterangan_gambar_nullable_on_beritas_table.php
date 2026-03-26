<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('beritas', function (Blueprint $table) {
        $table->string('keterangan_gambar')->nullable()->change();
        $table->string('kategori')->nullable()->change(); // Sekalian buat kategori nullable
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
