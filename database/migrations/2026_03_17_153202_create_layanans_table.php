<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
    $table->id();
    $table->string('nama_layanan'); 
    $table->string('slug')->unique();
    $table->enum('kategori', ['PKB', 'PAP', 'PBB-KB', 'PAB', 'LAINNYA']);
    $table->text('deskripsi')->nullable();
    $table->longText('persyaratan')->nullable(); 
    $table->longText('alur_proses')->nullable(); 
    $table->string('icon')->nullable(); 
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanans');
    }
};
