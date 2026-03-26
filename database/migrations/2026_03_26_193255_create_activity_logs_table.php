<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            // Menghubungkan log ke tabel users
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('activity'); // Jenis aksi: TAMBAH_ADMIN, UPDATE_ADMIN, dll
            $table->text('description'); // Penjelasan detail apa yang dilakukan
            $table->string('ip_address')->nullable(); // IP Address pengakses
            $table->timestamps(); // create_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};