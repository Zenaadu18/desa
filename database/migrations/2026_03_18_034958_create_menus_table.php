<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama menu (Contoh: Layanan, Info PKB)
            $table->string('url')->nullable(); // Link tujuan (route name atau external link)
            $table->string('icon')->nullable(); // Class Font Awesome (Contoh: fas fa-car)
            
            // Relasi untuk Dropdown (Self-referencing)
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('menus')
                  ->onDelete('cascade'); 
            
            $table->integer('order')->default(0); // Urutan tampil (1, 2, 3...)
            $table->boolean('is_active')->default(true); // Status Aktif/Nonaktif
            $table->string('target')->default('_self'); // '_self' atau '_blank' (tab baru)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};