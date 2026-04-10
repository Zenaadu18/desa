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
    Schema::create('pemerintah', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('position'); // Jabatan (Kades, Sekdes, Ketua BPD, dll)
        $table->enum('category', ['pemdes', 'bpd']); // Kategori besar
        $table->string('photo')->nullable();
        $table->text('task_function')->nullable(); // Tugas & Fungsi
        $table->integer('order')->default(0); // Untuk urutan tampilan di struktur
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officials');
    }
};
