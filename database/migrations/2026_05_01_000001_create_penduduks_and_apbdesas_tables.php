<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('penduduks')) {
            Schema::create('penduduks', function (Blueprint $table) {
                $table->id();
                $table->string('nik', 16)->unique();
                $table->string('no_kk', 16)->nullable()->index();
                $table->string('nama');
                $table->string('tempat_lahir')->nullable();
                $table->date('tanggal_lahir')->nullable();
                $table->enum('jenis_kelamin', ['L', 'P']);
                $table->string('dusun', 50)->nullable()->index();
                $table->string('rw', 10)->nullable();
                $table->string('rt', 10)->nullable();
                $table->string('agama');
                $table->string('pendidikan');
                $table->string('etnis');
                $table->string('pekerjaan');
                $table->boolean('is_miskin')->default(false);
                $table->boolean('is_stunting')->default(false);
                $table->boolean('is_gizi_buruk')->default(false);
                $table->boolean('punya_bpjs')->default(false);
                $table->boolean('penerima_pkh')->default(false);
                $table->boolean('penerima_bpnt')->default(false);
                $table->boolean('penerima_blt_dd')->default(false);
                $table->string('status_dasar', 20)->default('hidup')->index();
                $table->date('tanggal_peristiwa')->nullable();
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('apbdesas')) {
            Schema::create('apbdesas', function (Blueprint $table) {
                $table->id();
                $table->year('tahun');
                $table->enum('jenis', ['pendapatan', 'belanja']);
                $table->string('kategori');
                $table->decimal('anggaran', 15, 2)->default(0);
                $table->decimal('realisasi', 15, 2)->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('apbdesas');
        Schema::dropIfExists('penduduks');
    }
};

