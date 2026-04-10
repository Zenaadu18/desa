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
    Schema::create('apbdesas', function (Blueprint $table) {
        $table->id();
        $table->year('tahun'); // Contoh: 2026
        
        // Jenis: 'pendapatan' atau 'belanja'
        $table->enum('jenis', ['pendapatan', 'belanja']); 
        
        // Kategori: 'Dana Desa', 'PAdesa', 'Bidang Pemerintahan', dll
        $table->string('kategori'); 
        
        // Nilai Uang
        $table->decimal('anggaran', 15, 2)->default(0);  // Target
        $table->decimal('realisasi', 15, 2)->default(0); // Terpakai
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apbdesas');
    }
};
