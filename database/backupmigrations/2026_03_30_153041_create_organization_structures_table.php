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
    Schema::create('organization_structures', function (Blueprint $table) {
        $table->id();
        $table->string('image'); // Tempat menyimpan path gambar
        $table->string('title')->nullable(); // Contoh: "Periode 2024-2029"
        $table->boolean('is_active')->default(true); // Untuk kontrol mana yang tampil
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_structures');
    }
};
