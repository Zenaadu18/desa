<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('penduduks', function (Blueprint $table) {
        $table->id();
        $table->string('nik', 16)->unique();
        $table->string('nama');
        $table->enum('jenis_kelamin', ['L', 'P']);
        $table->string('agama'); // Untuk Tabel 1.4
        $table->string('pendidikan'); // Untuk Tabel 1.5
        $table->string('etnis'); // Untuk Tabel 1.6
        $table->string('pekerjaan'); // Untuk Tabel 1.7
        $table->boolean('is_miskin')->default(false); // Untuk Tabel 1.3 (KK Miskin)
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('penduduks');
    }
};

